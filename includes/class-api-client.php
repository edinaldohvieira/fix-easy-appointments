<?php
namespace Fixonweb\EasyAppointments;
defined('ABSPATH') || exit;
final class API_Client {
    public static function config(): array {
        $map = defined('FIX_EA_SITES') && is_array(FIX_EA_SITES) ? FIX_EA_SITES : [];
        if (is_multisite()) return $map[get_current_blog_id()] ?? [];
        return ['url'=>defined('FIX_EA_API_URL') ? FIX_EA_API_URL : getenv('FIX_EA_API_URL'), 'token'=>defined('FIX_EA_API_TOKEN') ? FIX_EA_API_TOKEN : getenv('FIX_EA_API_TOKEN')];
    }
    public function get(string $endpoint, array $query = [], bool $fresh = false): array|\WP_Error {
        if (!in_array($endpoint, ['services','providers','availabilities'], true)) return new \WP_Error('fix_ea_endpoint','Endpoint não permitido.');
        $c = self::config();
        $base = $c['url'] ?? ''; $token = $c['token'] ?? '';
        if (!is_string($base) || !is_string($token) || !$token || preg_match('/[\r\n]/', $token) || wp_parse_url($base, PHP_URL_SCHEME) !== 'https' || !wp_http_validate_url($base) || wp_parse_url($base, PHP_URL_QUERY) || wp_parse_url($base, PHP_URL_FRAGMENT)) return new \WP_Error('fix_ea_config','Configure URL HTTPS pública e token no servidor.');
        $ttl = $endpoint === 'availabilities' ? 0 : min(900,max(0,(int)get_option('fix_ea_cache_ttl',300)));
        $key = 'fix_ea_'.hash('sha256', $base.'|'.$token.'|'.$endpoint.'|'.wp_json_encode($query));
        if ($ttl && !$fresh && is_array($cached = get_transient($key))) return $cached;
        $url = add_query_arg($query, trailingslashit($base).$endpoint);
        $r = wp_safe_remote_get($url, ['timeout'=>12,'redirection'=>0,'limit_response_size'=>2097152,'headers'=>['Authorization'=>'Bearer '.$token,'Accept'=>'application/json']]);
        if (is_wp_error($r)) return new \WP_Error('fix_ea_transport','Falha de comunicação com a agenda.');
        $status = wp_remote_retrieve_response_code($r);
        if ($status !== 200) return new \WP_Error('fix_ea_http','API retornou HTTP '.(int)$status.'.');
        $data = json_decode(wp_remote_retrieve_body($r),true);
        if (!is_array($data) || !array_is_list($data)) return new \WP_Error('fix_ea_json','Formato inesperado da API.');
        $out=[];
        foreach ($data as $item) {
            if ($endpoint === 'availabilities') {
                if (!is_string($item) || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D',$item)) return new \WP_Error('fix_ea_schema','Formato de horário inesperado.');
                $out[]=$item; continue;
            }
            if (!is_array($item) || !isset($item['id']) || !is_numeric($item['id'])) return new \WP_Error('fix_ea_schema','Formato de registro inesperado.');
            if ($endpoint === 'services') {
                $out[]=['id'=>(int)$item['id'],'name'=>sanitize_text_field((string)($item['name']??'')),'duration'=>(int)($item['duration']??0),'price'=>(float)($item['price']??0),'currency'=>sanitize_text_field((string)($item['currency']??''))];
            } else {
                $ids=[]; foreach ((array)($item['services']??[]) as $id) if (is_numeric($id)) $ids[]=(int)$id;
                $out[]=['id'=>(int)$item['id'],'name'=>sanitize_text_field(trim(($item['firstName']??'').' '.($item['lastName']??''))),'services'=>$ids];
            }
        }
        if ($ttl) set_transient($key,$out,$ttl);
        return $out;
    }
}

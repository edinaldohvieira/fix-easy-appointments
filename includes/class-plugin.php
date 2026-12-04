<?php
namespace Fixonweb\EasyAppointments;
defined('ABSPATH') || exit;
final class Plugin {
    public static function init(): void {
        $p=new self();
        add_action('admin_menu',[$p,'menu']);
        add_action('admin_init',[$p,'settings']);
        add_action('init',[$p,'shortcodes']);
    }
    public function menu(): void { add_options_page('Fix Easy!Appointments','Fix Easy!Appointments','manage_options','fix-ea',[$this,'admin']); }
    public function settings(): void { register_setting('fix_ea','fix_ea_cache_ttl',['type'=>'integer','default'=>300,'sanitize_callback'=>static fn($v)=>min(900,max(0,(int)$v))]); }
    public function admin(): void {
        if (!current_user_can('manage_options')) return;
        echo '<div class="wrap"><h1>Fix Easy!Appointments 0.2.0</h1><p>Credenciais: configuração exclusiva no servidor. Nenhum token é exibido.</p><form method="post" action="options.php">';
        settings_fields('fix_ea');
        echo '<label for="fix_ea_cache_ttl">Cache de catálogo (segundos)</label> <input id="fix_ea_cache_ttl" name="fix_ea_cache_ttl" type="number" min="0" max="900" value="'.esc_attr((string)get_option('fix_ea_cache_ttl',300)).'">'; submit_button(); echo '</form><h2>Diagnóstico</h2><form method="post">';
        wp_nonce_field('fix_ea_diagnostic');
        echo '<p><label>Serviço <input type="number" min="1" name="service_id"></label> <label>Profissional <input type="number" min="1" name="provider_id"></label> <label>Data <input type="date" name="date"></label></p><button class="button" name="fix_ea_test" value="1">Testar API</button></form>';
        if (isset($_POST['fix_ea_test'])) {
            check_admin_referer('fix_ea_diagnostic'); $api=new API_Client();
            $tests=['services'=>[], 'providers'=>[]];
            $q=self::availability_query($_POST);
            if (!is_wp_error($q)) $tests['availabilities']=$q;
            foreach ($tests as $endpoint=>$params) { $r=$api->get($endpoint,$params,true); echo '<p>'.esc_html($endpoint.': '.(is_wp_error($r)?$r->get_error_message():'OK — '.count($r).' registros')).'</p>'; }
            if (is_wp_error($q)) echo '<p>Disponibilidade não testada: informe IDs e data válidos.</p>';
        }
        echo '</div>';
    }
    private static function availability_query(array $a): array|\WP_Error {
        $s=filter_var($a['service_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $p=filter_var($a['provider_id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $d=$a['date']??'';
        if (!$s || !$p || !is_string($d) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$d,$m) || !checkdate((int)$m[2],(int)$m[3],(int)$m[1])) return new \WP_Error('fix_ea_input','Informe serviço, profissional e data válidos.');
        return ['serviceId'=>$s,'providerId'=>$p,'date'=>$d];
    }
    public function shortcodes(): void {
        add_shortcode('fix_ea_services',fn()=> $this->render('services',[]));
        add_shortcode('fix_ea_providers',fn($a)=>$this->render('providers',(array)$a));
        add_shortcode('fix_ea_availability',fn($a)=>$this->render('availabilities',(array)$a));
        add_shortcode('fix_ea_booking',static fn()=>'<p>Formulário de agendamento previsto para a versão 0.3.0.</p>');
    }
    private function render(string $endpoint,array $a): string {
        $q=$endpoint==='availabilities'?self::availability_query($a):[];
        if (is_wp_error($q)) return '<p>'.esc_html($q->get_error_message()).'</p>';
        $r=(new API_Client())->get($endpoint,$q);
        if (is_wp_error($r)) return '<p>Agenda temporariamente indisponível.</p>';
        $html='<ul class="fix-ea-list">'; $count=0;
        foreach ($r as $item) {
            if ($endpoint==='providers' && isset($a['service_id']) && !in_array((int)$a['service_id'],$item['services'],true)) continue;
            $label=is_string($item)?$item:$item['name'];
            if ($endpoint==='services') $label.=' — '.$item['duration'].' min — '.$item['currency'].' '.number_format_i18n($item['price'],2);
            $html.='<li>'.esc_html($label).'</li>'; $count++;
        }
        return $count?$html.'</ul>':'<p>Nenhum resultado encontrado.</p>';
    }
}

# Fix Easy!Appointments 0.2.0
Versão de desenvolvimento para homologação. PHP 8.1+. Instale o ZIP pelo painel WordPress. Configure antes de testar. Não contém checkout nem criação de agendamentos.

## Configuração single-site (wp-config.php)
```php
define('FIX_EA_API_URL', 'https://agenda.example.com/index.php/api/v1/');
define('FIX_EA_API_TOKEN', getenv('FIX_EA_API_TOKEN'));
```
## Multisite (wp-config.php)
```php
define('FIX_EA_SITES', [
  2 => ['url'=>'https://agenda.example.com/index.php/api/v1/', 'token'=>getenv('FIX_EA_TOKEN_SITE_2')],
]);
```
Use IDs reais; cada site precisa de entrada própria. Não há fallback global no Multisite. URL HTTPS pública, sem redirecionamento. Instalações privadas não são suportadas nesta versão. Não versionar tokens.

Em Configurações > Fix Easy!Appointments, ajuste o cache e execute diagnóstico com IDs e data reais. O cache de disponibilidade é desativado no plugin; exclua páginas de disponibilidade do cache de página/CDN. Shortcodes:
- `[fix_ea_services]`
- `[fix_ea_providers service_id="2"]`
- `[fix_ea_availability service_id="2" provider_id="5" date="2026-12-10"]`
- `[fix_ea_booking]` (aviso de funcionalidade futura)

Os IDs e data são exemplos. Nomes de profissionais são publicados pelos shortcodes: confirme autorização. Use ambiente de homologação. Não publique respostas brutas. Desative os shortcodes temporários conflitantes.

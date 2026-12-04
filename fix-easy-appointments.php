<?php
/**
 * Plugin Name: Fix Easy!Appointments
 * Plugin URI: https://fixonweb.com.br/
 * Description: Integração WordPress com Easy!Appointments.
 * Version: 0.2.0
 * Author: Fixonweb
 * Author URI: https://fixonweb.com.br/
 * Requires PHP: 8.1
 * Text Domain: fix-easy-appointments
 * Domain Path: /languages
 * License: GPL-2.0-or-later
 */

defined('ABSPATH') || exit;

define('FIX_EA_VERSION', '0.2.0');
define('FIX_EA_FILE', __FILE__);
define('FIX_EA_PATH', plugin_dir_path(__FILE__));
define('FIX_EA_URL', plugin_dir_url(__FILE__));

require_once FIX_EA_PATH . 'includes/class-api-client.php';
require_once FIX_EA_PATH . 'includes/class-plugin.php';

add_action('plugins_loaded', static function () {
    \Fixonweb\EasyAppointments\Plugin::init();
});


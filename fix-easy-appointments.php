<?php
/**
 * Plugin Name: Fix Easy!Appointments
 * Description: Integração de consultas com Easy!Appointments.
 * Version: 0.2.0
 * Requires PHP: 8.1
 * Author: Fixonweb
 * License: GPL-2.0-or-later
 * Text Domain: fix-easy-appointments
 */
defined('ABSPATH') || exit;

require_once __DIR__.'/includes/class-api-client.php';
require_once __DIR__.'/includes/class-plugin.php';
require_once __DIR__.'/includes/shortcodes-temporarios.php';
add_action('plugins_loaded', [\Fixonweb\EasyAppointments\Plugin::class, 'init']);

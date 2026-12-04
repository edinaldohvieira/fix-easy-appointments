<?php
namespace Fixonweb\EasyAppointments;
defined('ABSPATH') || exit;
final class Plugin {
    private static ?self $instance = null;

    public static function init(): self{
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    private function __construct(){
        add_action('init', [$this, 'register_shortcodes']);
    }
    public function register_shortcodes(): void {
        add_shortcode(
            'fix_ea_booking',
            [$this, 'render_booking']
        );
    }

    public function render_booking(): string  {
        ob_start();
        require FIX_EA_PATH . 'public/templates/booking-form.php';
        return ob_get_clean();
    }
}
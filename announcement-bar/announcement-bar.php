<?php
/**
 * Plugin Name: Announcement Bar
 * Description: A simple announcement bar for the top of your website.
 * Version: 1.0
 * Author: Jules
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Announcement_Bar
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_body_open', array($this, 'display_announcement_bar'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }

    public function add_admin_menu()
    {
        add_menu_page(
            'Announcement Bar',
            'Announcement Bar',
            'manage_options',
            'announcement-bar',
            array($this, 'create_settings_page'),
            'dashicons-megaphone'
        );
    }

    public function register_settings()
    {
        register_setting('announcement_bar_settings', 'announcement_bar_text');
    }

    public function create_settings_page()
    {
?>
        <div class="wrap">
            <h1>Announcement Bar Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('announcement_bar_settings');
                do_settings_sections('announcement_bar_settings');
                ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">Announcement Text</th>
                        <td><input type="text" name="announcement_bar_text" value="<?php echo esc_attr(get_option('announcement_bar_text')); ?>" style="width: 100%;" /></td>
                    </tr>
                </table>
                <emoji-picker></emoji-picker>
                <?php submit_button(); ?>
            </form>
        </div>
<?php
    }

    public function display_announcement_bar()
    {
        $text = get_option('announcement_bar_text');
        if (!empty($text)) {
            echo '<div class="announcement-bar">' . wp_kses_post($text) . '</div>';
        }
    }

    public function enqueue_admin_scripts($hook)
    {
        if ('toplevel_page_announcement-bar' != $hook) {
            return;
        }
        wp_enqueue_script('emoji-picker', 'https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.js', array(), null, true);
        wp_enqueue_script('announcement-bar-admin', plugin_dir_url(__FILE__) . 'assets/js/admin.js', array('emoji-picker'), '1.0', true);
    }

    public function enqueue_styles()
    {
        wp_enqueue_style('announcement-bar-style', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '1.0');
    }
}

new Announcement_Bar();

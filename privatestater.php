<?php
/**
 * Plugin Name:       PrivateStater
 * Plugin URI:        https://github.com/gpdir16/privatestater-for-wordpress
 * Description:       Privacy-friendly analytics, Captcha, and feedback widget for WordPress. Enter a website name and PrivateStater works on public-facing pages.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            PrivateStater
 * Author URI:        https://privatestater.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       privatestater
 * Domain Path:       /languages
 */

// 직접 접근 차단
if (!defined('ABSPATH')) {
    exit;
}

// 플러그인 메타 상수
define('PRST_VERSION', '1.0.0');
define('PRST_PLUGIN_FILE', __FILE__);
define('PRST_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PRST_PLUGIN_URL', plugin_dir_url(__FILE__));
define('PRST_API_BASE', 'https://privatestater.com');

// 부트스트랩 클래스 로드
require_once PRST_PLUGIN_DIR . 'includes/class-prst-options.php';
require_once PRST_PLUGIN_DIR . 'includes/class-prst-script.php';
require_once PRST_PLUGIN_DIR . 'includes/class-prst-admin.php';
require_once PRST_PLUGIN_DIR . 'includes/class-prst-captcha.php';
require_once PRST_PLUGIN_DIR . 'includes/integrations/class-prst-cf7.php';
require_once PRST_PLUGIN_DIR . 'includes/integrations/class-prst-comments.php';
require_once PRST_PLUGIN_DIR . 'includes/integrations/class-prst-login.php';
require_once PRST_PLUGIN_DIR . 'includes/class-prst-plugin.php';

// 메인 인스턴스 부팅
add_action('plugins_loaded', function () {
    PRST_Plugin::get_instance()->boot();
});

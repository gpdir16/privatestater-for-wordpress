<?php
// 워드프레스 관리자 설정 페이지(Settings → PrivateStater) 등록
// Settings API 사용 — register_setting + add_settings_field 조합

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Admin
{
    const PAGE_SLUG     = 'privatestater';
    const SETTINGS_NAME = 'prst_settings_group';

    public function register()
    {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);

        // Plugins 화면에서 빠른 링크
        add_filter('plugin_action_links_' . plugin_basename(PRST_PLUGIN_FILE), [$this, 'action_links']);
    }

    public function add_menu()
    {
        add_options_page(
            __('PrivateStater', 'privatestater'),
            __('PrivateStater', 'privatestater'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'render_page']
        );
    }

    public function register_settings()
    {
        register_setting(
            self::SETTINGS_NAME,
            PRST_Options::OPTION_KEY,
            [
                'type'              => 'array',
                'sanitize_callback' => ['PRST_Options', 'sanitize'],
                'default'           => PRST_Options::defaults(),
            ]
        );

        add_settings_section(
            'prst_section_main',
            __('Connection', 'privatestater'),
            function () {
                echo '<p>' . esc_html__('Paste the website name from the PrivateStater dashboard.', 'privatestater') . '</p>';
            },
            self::PAGE_SLUG
        );

        add_settings_field(
            'prst_website_id',
            __('Website name', 'privatestater'),
            [$this, 'field_website_id'],
            self::PAGE_SLUG,
            'prst_section_main'
        );

        add_settings_section(
            'prst_section_analytics',
            __('Analytics', 'privatestater'),
            function () {
                echo '<p>' . esc_html__('Analytics runs automatically once a website name is set. PrivateStater collects page views, sessions, and click events without cookies.', 'privatestater') . '</p>';
                echo '<p>';
                printf(
                    // translators: %s는 PrivateStater 애널리틱스 링크입니다.
                    esc_html__('Open %s.', 'privatestater'),
                    '<a href="https://privatestater.com/dashboard/*/*/analytics-v2/overview" target="_blank" rel="noopener noreferrer">' . esc_html__('Analytics', 'privatestater') . '</a>'
                );
                echo '</p>';
            },
            self::PAGE_SLUG
        );

        add_settings_section(
            'prst_section_captcha',
            __('Captcha', 'privatestater'),
            function () {
                echo '<p>' . esc_html__('Captcha protection is opt-in. Turn on each form you want to protect — every toggle is off by default.', 'privatestater') . '</p>';
                echo '<p>';
                printf(
                    // translators: %s는 PrivateStater 캡차 설정 링크입니다.
                    esc_html__('Open %s settings.', 'privatestater'),
                    '<a href="https://privatestater.com/dashboard/*/*/captcha/settings" target="_blank" rel="noopener noreferrer">' . esc_html__('Captcha', 'privatestater') . '</a>'
                );
                echo '</p>';
            },
            self::PAGE_SLUG
        );

        add_settings_field(
            'prst_captcha_cf7',
            __('Contact Form 7', 'privatestater'),
            [$this, 'field_captcha_cf7'],
            self::PAGE_SLUG,
            'prst_section_captcha'
        );

        add_settings_field(
            'prst_captcha_comments',
            __('WordPress comments', 'privatestater'),
            [$this, 'field_captcha_comments'],
            self::PAGE_SLUG,
            'prst_section_captcha'
        );

        add_settings_field(
            'prst_captcha_login',
            __('Login & registration', 'privatestater'),
            [$this, 'field_captcha_login'],
            self::PAGE_SLUG,
            'prst_section_captcha'
        );

        add_settings_section(
            'prst_section_feedback',
            __('Feedback widget', 'privatestater'),
            function () {
                echo '<p>' . esc_html__('The feedback widget runs automatically once a website name is set. A floating button appears on every page so visitors can send ratings, text, or screenshots. You can turn it off in the dashboard.', 'privatestater') . '</p>';
                echo '<p>';
                printf(
                    // translators: %s는 PrivateStater 피드백 설정 링크입니다.
                    esc_html__('Open %s settings.', 'privatestater'),
                    '<a href="https://privatestater.com/dashboard/*/*/feedback/settings" target="_blank" rel="noopener noreferrer">' . esc_html__('Feedback', 'privatestater') . '</a>'
                );
                echo '</p>';
            },
            self::PAGE_SLUG
        );
    }

    public function field_website_id()
    {
        $value = (string) PRST_Options::get('website_id');
        printf(
            '<input type="text" id="prst_website_id" name="%s[website_id]" value="%s" class="regular-text" autocomplete="off" pattern="[A-Za-z0-9_-]{1,64}" />',
            esc_attr(PRST_Options::OPTION_KEY),
            esc_attr($value)
        );
        echo '<p class="description">';
        printf(
            // translators: %s는 PrivateStater 프로젝트 설정 링크입니다.
            esc_html__('Find this in your %s.', 'privatestater'),
            '<a href="https://privatestater.com/dashboard/*/*/project/settings" target="_blank" rel="noopener noreferrer">' . esc_html__('PrivateStater dashboard', 'privatestater') . '</a>'
        );
        echo '</p>';
    }

    public function field_captcha_cf7()
    {
        $this->render_checkbox('captcha_cf7', __('Add the [privatestater_captcha] form tag to Contact Form 7.', 'privatestater'));
    }

    public function field_captcha_comments()
    {
        $this->render_checkbox('captcha_comments', __('Require Captcha to post a comment.', 'privatestater'));
    }

    public function field_captcha_login()
    {
        $this->render_checkbox('captcha_login', __('Require Captcha on login and registration forms.', 'privatestater'));
    }

    private function render_checkbox($key, $label)
    {
        $value = (int) PRST_Options::get($key);
        printf(
            '<label><input type="checkbox" name="%1$s[%2$s]" value="1" %3$s /> %4$s</label>',
            esc_attr(PRST_Options::OPTION_KEY),
            esc_attr($key),
            checked($value, 1, false),
            esc_html($label)
        );
    }

    public function render_page()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        include PRST_PLUGIN_DIR . 'admin/views/settings-page.php';
    }

    public function enqueue_assets($hook)
    {
        if ($hook !== 'settings_page_' . self::PAGE_SLUG) {
            return;
        }
        wp_enqueue_style('prst-admin', PRST_PLUGIN_URL . 'admin/css/admin.css', [], PRST_VERSION);
    }

    public function action_links($links)
    {
        $url = admin_url('options-general.php?page=' . self::PAGE_SLUG);
        array_unshift(
            $links,
            '<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'privatestater') . '</a>'
        );
        return $links;
    }
}

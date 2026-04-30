<?php
// 프런트엔드와 로그인 화면에 PrivateStater 임베드 스크립트를 등록
// Website ID가 비어 있거나 부적합하면 아무것도 등록하지 않음

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Script
{
    const HANDLE = 'prst-embed';

    public function register()
    {
        // 우선순위 1로 가능한 한 빨리 등록해 분석 정확도 향상
        add_action('wp_enqueue_scripts', [$this, 'enqueue_script'], 1);

        // wp-login.php는 별도 enqueue 훅을 사용
        add_action('login_enqueue_scripts', [$this, 'enqueue_login_script'], 1);
        add_filter('script_loader_tag', [$this, 'add_script_attributes'], 10, 3);
    }

    public function enqueue_script()
    {
        $this->enqueue_embed();
    }

    public function enqueue_login_script()
    {
        // 로그인 화면에는 로그인 캡차가 켜진 경우에만 스크립트를 등록
        if (empty(PRST_Options::get('captcha_login'))) {
            return;
        }
        $this->enqueue_embed();
    }

    private function enqueue_embed()
    {
        $website_id = PRST_Options::get('website_id');
        if (empty($website_id) || !preg_match(PRST_Options::WEBSITE_ID_PATTERN, $website_id)) {
            return;
        }

        wp_enqueue_script(
            self::HANDLE,
            esc_url_raw(PRST_API_BASE . '/privatestater.js'),
            [],
            PRST_VERSION,
            false
        );
        wp_add_inline_script(
            self::HANDLE,
            'window.PrivateStaterConfig = ' . wp_json_encode(['prstSite' => $website_id]) . ';',
            'before'
        );
    }

    public function add_script_attributes($tag, $handle, $src)
    {
        unset($src);

        if ($handle !== self::HANDLE) {
            return $tag;
        }

        return str_replace(' src=', ' data-no-optimize="1" async src=', $tag);
    }
}

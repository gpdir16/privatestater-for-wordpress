<?php
// Contact Form 7 어댑터 — [privatestater_captcha] 폼 태그를 등록하고 제출 시 토큰 검증

if (!defined('ABSPATH')) {
    exit;
}

class PRST_CF7
{
    public function register()
    {
        // CF7 미설치 환경에서는 아무것도 하지 않음
        if (!defined('WPCF7_VERSION')) {
            return;
        }

        add_action('wpcf7_init', [$this, 'add_form_tag']);
        add_filter('wpcf7_validate', [$this, 'validate_submission'], 20, 2);
    }

    public function add_form_tag()
    {
        wpcf7_add_form_tag(
            'privatestater_captcha',
            [$this, 'render_form_tag'],
            ['name-attr' => false]
        );
    }

    // 폼 빌더에서 [privatestater_captcha] 위치에 출력될 마크업
    public function render_form_tag($tag)
    {
        unset($tag);
        return PRST_Captcha::render_widget_html('prst_captcha_token');
    }

    // 폼 제출 시 토큰 검증 — 실패 시 폼 거부
    public function validate_submission($result, $tags)
    {
        unset($tags);

        // 폼에 캡차 태그가 없으면 통과
        $submission = class_exists('WPCF7_Submission') ? WPCF7_Submission::get_instance() : null;
        if (!$submission) {
            return $result;
        }
        $posted = $submission->get_posted_data();
        if (!isset($posted['prst_captcha_token'])) {
            return $result;
        }

        $token = sanitize_text_field((string) $posted['prst_captcha_token']);

        if (!PRST_Captcha::verify_token($token)) {
            $message = __('Captcha verification failed. Please try again.', 'privatestater');
            // 폼 전체 단위 invalidate — 특정 태그 객체가 필요하므로 가짜 태그로 fall back
            if (method_exists($result, 'invalidate')) {
                $fake_tag = (object) ['name' => 'prst_captcha_token'];
                $result->invalidate($fake_tag, $message);
            }
        }

        return $result;
    }
}

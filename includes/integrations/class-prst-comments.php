<?php
// 워드프레스 댓글 폼 보호 — 캡차 위젯 삽입 + 제출 시 검증
// 로그인된 사용자는 봇 위험이 낮으므로 비로그인 제출만 검증

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Comments
{
    public function register()
    {
        add_action('comment_form_after_fields', [$this, 'render_widget']);
        add_action('comment_form_logged_in_after', [$this, 'render_widget']);
        add_filter('preprocess_comment', [$this, 'verify']);
    }

    public function render_widget()
    {
        // 워드프레스가 자동 escaping 하지 않으므로 출력은 신뢰된 헬퍼 결과를 그대로
        echo PRST_Captcha::render_widget_html('prst_captcha_token'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public function verify($commentdata)
    {
        // 트랙백/핑백은 별도 — 사용자 폼 제출만 대상
        $type = isset($commentdata['comment_type']) ? (string) $commentdata['comment_type'] : '';
        if ($type !== '' && $type !== 'comment') {
            return $commentdata;
        }

        // 워드프레스 댓글 폼은 코어 훅에서 처리되며 별도 nonce 필드가 없음
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        $token = isset($_POST['prst_captcha_token']) ? sanitize_text_field((string) wp_unslash($_POST['prst_captcha_token'])) : '';
        if (!PRST_Captcha::verify_token($token)) {
            wp_die(
                esc_html__('Captcha verification failed. Please go back and try again.', 'privatestater'),
                esc_html__('Captcha Required', 'privatestater'),
                ['back_link' => true, 'response' => 403]
            );
        }

        return $commentdata;
    }
}

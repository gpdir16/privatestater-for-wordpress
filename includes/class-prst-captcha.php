<?php
// PrivateStater 캡차 검증 공통 헬퍼
// 모든 폼 어댑터(CF7, 댓글, 로그인)가 이 함수를 호출

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Captcha
{
    // 토큰 검증 — 성공 시 true, 실패/네트워크 오류 시 false (fail-closed)
    public static function verify_token($token)
    {
        $token      = is_string($token) ? trim($token) : '';
        $website_id = (string) PRST_Options::get('website_id');

        if ($token === '' || $website_id === '') {
            return false;
        }

        $response = wp_remote_post(
            PRST_API_BASE . '/api/captcha/validate',
            [
                'timeout' => 5,
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => wp_json_encode([
                    'websiteId'   => $website_id,
                    'verifyToken' => $token,
                ]),
            ]
        );

        if (is_wp_error($response)) {
            return false;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code !== 200) {
            return false;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        return is_array($body) && !empty($body['success']);
    }

    // 캡차 위젯 마크업 + 토큰을 hidden input에 동기화하는 인라인 스크립트 출력
    // 같은 페이지에 여러 폼이 있어도 동작하도록 설계
    public static function render_widget_html($input_name = 'prst_captcha_token')
    {
        $name = sanitize_key($input_name);
        ob_start();
        ?>
<div class="prst-captcha-wrap">
    <div data-captcha="prst" data-prst-input="<?php echo esc_attr($name); ?>"></div>
    <input type="hidden" name="<?php echo esc_attr($name); ?>" value="" />
</div>
<script data-no-optimize="1">
(function () {
    // 콜백이 한 번만 등록되도록 가드
    if (window.__prstCaptchaWired) return;
    window.__prstCaptchaWired = true;
    window.onPrivateStaterCaptchaSuccess = function (token, widget) {
        // widget 인자가 없으면 전체 페이지의 캡차 hidden input에 토큰 적용
        var nodes = document.querySelectorAll('.prst-captcha-wrap');
        for (var i = 0; i < nodes.length; i++) {
            var inputName = nodes[i].querySelector('[data-captcha]').getAttribute('data-prst-input');
            var input = nodes[i].querySelector('input[name="' + inputName + '"]');
            if (input) input.value = token;
        }
    };
})();
</script>
        <?php
        return ob_get_clean();
    }
}

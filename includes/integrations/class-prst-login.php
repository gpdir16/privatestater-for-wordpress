<?php
// 로그인 / 회원가입 폼 캡차 보호
// wp-login.php는 login_head에서 PrivateStater 스크립트를 로드해야 캡차 위젯이 동작

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Login
{
    public function register()
    {
        add_action('login_form', [$this, 'render_widget']);
        add_action('register_form', [$this, 'render_widget']);

        add_filter('authenticate', [$this, 'verify_login'], 30, 3);
        add_filter('registration_errors', [$this, 'verify_register'], 10, 1);
    }

    public function render_widget()
    {
        echo PRST_Captcha::render_widget_html('prst_captcha_token'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    // authenticate 필터 — 사용자/암호 검증 이후, 최종 인증 직전에 호출됨
    // 빈 사용자명은 폼이 그냥 submit된 케이스라 통과시켜 워드프레스 기본 에러를 그대로 사용
    public function verify_login($user, $username, $password)
    {
        unset($password);

        if (empty($username)) {
            return $user;
        }

        // 우선순위 30 — 다른 인증 필터(쿠키, 비밀번호) 다음에 실행
        // 이미 다른 필터에서 에러가 발생했으면 캡차 검증을 굳이 하지 않음
        if (is_wp_error($user)) {
            return $user;
        }

        // 워드프레스 로그인 폼은 코어 훅에서 처리되며 별도 nonce 필드가 없음
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        $token = isset($_POST['prst_captcha_token']) ? sanitize_text_field((string) wp_unslash($_POST['prst_captcha_token'])) : '';
        if (!PRST_Captcha::verify_token($token)) {
            return new WP_Error(
                'prst_captcha_failed',
                __('<strong>Error:</strong> Captcha verification failed.', 'privatestater')
            );
        }

        return $user;
    }

    public function verify_register($errors)
    {
        // 워드프레스 회원가입 폼은 코어 훅에서 처리되며 별도 nonce 필드가 없음
        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        $token = isset($_POST['prst_captcha_token']) ? sanitize_text_field((string) wp_unslash($_POST['prst_captcha_token'])) : '';
        if (!PRST_Captcha::verify_token($token)) {
            $errors->add(
                'prst_captcha_failed',
                __('<strong>Error:</strong> Captcha verification failed.', 'privatestater')
            );
        }
        return $errors;
    }
}

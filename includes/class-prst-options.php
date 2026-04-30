<?php
// 옵션 저장/조회 래퍼 — 단일 옵션 키(prst_settings)에 모든 설정을 배열로 저장
// 입력값 검증과 기본값을 한 곳에서 관리

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Options
{
    const OPTION_KEY = 'prst_settings';

    // 사이트 ID 형식 — 영문/숫자/언더스코어/하이픈, 1~64자
    const WEBSITE_ID_PATTERN = '/^[A-Za-z0-9_-]{1,64}$/';

    public static function defaults()
    {
        return [
            'website_id'       => '',
            'captcha_cf7'      => 0,
            'captcha_comments' => 0,
            'captcha_login'    => 0,
        ];
    }

    public static function all()
    {
        $stored = get_option(self::OPTION_KEY, []);
        if (!is_array($stored)) {
            $stored = [];
        }
        return wp_parse_args($stored, self::defaults());
    }

    public static function get($key)
    {
        $all = self::all();
        return $all[$key] ?? null;
    }

    // 저장 시 호출되는 sanitize 콜백
    public static function sanitize($input)
    {
        $defaults = self::defaults();
        $clean = $defaults;

        if (isset($input['website_id'])) {
            $id = sanitize_text_field((string) $input['website_id']);
            // 형식이 맞지 않으면 빈 값으로 — 부적합 ID가 프런트엔드에 출력되는 것을 방지
            if ($id === '' || preg_match(self::WEBSITE_ID_PATTERN, $id)) {
                $clean['website_id'] = $id;
            } else {
                add_settings_error(
                    self::OPTION_KEY,
                    'invalid_website_id',
                    __('Invalid website name. Use 1-64 characters: letters, numbers, underscore, or hyphen.', 'privatestater')
                );
                $clean['website_id'] = $defaults['website_id'];
            }
        }

        foreach (['captcha_cf7', 'captcha_comments', 'captcha_login'] as $flag) {
            $clean[$flag] = !empty($input[$flag]) ? 1 : 0;
        }

        return $clean;
    }
}

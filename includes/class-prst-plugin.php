<?php
// 메인 부트스트랩 — 모든 모듈을 적절한 워드프레스 훅에 연결
// 싱글턴으로 운영해서 boot()이 두 번 실행되지 않도록 보장

if (!defined('ABSPATH')) {
    exit;
}

class PRST_Plugin
{
    private static $instance = null;

    public static function get_instance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
    }

    public function boot()
    {
        // 관리자 설정 화면
        if (is_admin()) {
            (new PRST_Admin())->register();
        }

        // 프런트엔드 스크립트 삽입
        (new PRST_Script())->register();

        $opts = PRST_Options::all();

        // 캡차 통합 — 사이트 ID가 있고 각 옵션이 켜져 있을 때만 등록
        if (!empty($opts['website_id'])) {
            if (!empty($opts['captcha_cf7'])) {
                (new PRST_CF7())->register();
            }
            if (!empty($opts['captcha_comments'])) {
                (new PRST_Comments())->register();
            }
            if (!empty($opts['captcha_login'])) {
                (new PRST_Login())->register();
            }
        }
    }
}

<?php
// 워드프레스가 플러그인 삭제 시 호출하는 진입점
// 직접 호출은 차단하고, 옵션 정리만 수행

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// 단일 사이트의 플러그인 옵션 삭제
delete_option('prst_settings');

// 멀티사이트 환경에서는 각 사이트별 옵션도 정리
if (is_multisite()) {
    $prst_blog_ids = get_sites(['fields' => 'ids', 'number' => 0]);
    foreach ($prst_blog_ids as $prst_blog_id) {
        switch_to_blog((int) $prst_blog_id);
        delete_option('prst_settings');
        restore_current_blog();
    }
}

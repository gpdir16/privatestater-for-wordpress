<?php
// 관리자 설정 페이지 뷰 — Settings API 표준 폼 구조

if (!defined('ABSPATH')) {
    exit;
}

$prst_has_id = !empty(PRST_Options::get('website_id'));
?>
<div class="wrap prst-admin">
    <h1><?php esc_html_e('PrivateStater', 'privatestater'); ?></h1>

    <?php settings_errors(PRST_Options::OPTION_KEY); ?>

    <p class="prst-lede">
        <?php esc_html_e('PrivateStater provides privacy-friendly analytics, Captcha, and a feedback widget. Once you enter your website name, the script loads on public-facing pages automatically.', 'privatestater'); ?>
    </p>

    <?php if ($prst_has_id) : ?>
        <div class="notice notice-success inline">
            <p><?php esc_html_e('PrivateStater is active on this site.', 'privatestater'); ?></p>
        </div>
    <?php else : ?>
        <div class="notice notice-warning inline">
            <p><?php esc_html_e('Enter a website name below to start collecting analytics and showing the feedback widget.', 'privatestater'); ?></p>
        </div>
    <?php endif; ?>

    <form action="options.php" method="post">
        <?php
        settings_fields(PRST_Admin::SETTINGS_NAME);
        do_settings_sections(PRST_Admin::PAGE_SLUG);
        submit_button();
        ?>
    </form>

    <hr />

    <h2><?php esc_html_e('Resources', 'privatestater'); ?></h2>
    <ul class="prst-feature-list">
        <li><a href="https://privatestater.com/dashboard" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Open dashboard', 'privatestater'); ?></a></li>
        <li><a href="https://privatestater.com/privacy" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Privacy policy', 'privatestater'); ?></a></li>
        <li>
            <?php
            printf(
                // translators: %s는 이메일 주소입니다.
                esc_html__('Questions? Email %s.', 'privatestater'),
                '<a href="mailto:hello@privatestater.com">hello@privatestater.com</a>'
            );
            ?>
        </li>
    </ul>
</div>

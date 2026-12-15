<?php
// Из корня проекта: docker compose exec -T wordpress php < site/wp-content/mu-plugins/water/import.php
if (PHP_SAPI !== 'cli') {
    exit;
}
require 'wp-load.php';
require_once get_template_directory() . '/inc/site-data.php';
$pages = require WPMU_PLUGIN_DIR . '/water/pages.php';
$contacts = kopka_site_data();
$root = array_key_first($pages);
$base = "/$root/";
$parent = 0;
foreach ($pages as $slug => $page) {
    $path = $parent ? $base . $slug . '/' : $base;
    $existing = get_page_by_path(trim($path, '/'));
    if ($existing && !get_post_meta($existing->ID, '_water_page', true)) {
        throw new RuntimeException("Адрес занят: $path");
    }
    ob_start();
    ?>
    <article class="water">
        <header class="water-intro">
            <div>
                <strong><?= esc_html($contacts['area']) ?></strong>
                <h1><?= esc_html($page['heading']) ?></h1>
                <p><?= esc_html($page['intro']) ?></p>
                <a class="water-action" href="<?= esc_url($contacts['max']) ?>">Обсудить в MAX</a>
                <a href="tel:<?= esc_attr($contacts['phone_raw']) ?>">Позвонить</a>
            </div>
            <img fetchpriority="high" src="/wp-content/ekskavator39-assets/img/mini-ekskavator-<?= esc_attr($page['image']) ?>.webp" alt="<?= esc_attr($page['alt']) ?>">
        </header>
        <nav aria-label="Септики и дренаж">
            <?php foreach ($pages as $key => $other) :
                if ($slug === $key) continue;
                $href = $key === $root ? $base : "$base$key/";
                ?>
                <a href="<?= esc_url($href) ?>"><?= esc_html($other['name']) ?></a>
            <?php endforeach; ?>
        </nav>
        <h2><?= $slug === 'stoimost-montazha' ? 'Из чего складывается смета' : 'Что входит в работы под ключ' ?></h2>
        <div class="water-steps">
            <?php foreach ($page['steps'] as $label => $detail) : ?>
                <section><h3><?= esc_html($label) ?></h3><p><?= esc_html($detail) ?></p></section>
            <?php endforeach; ?>
        </div>
        <h2><?= $slug === 'stoimost-montazha' ? 'Пример расчёта за 4 часа работы техники' : 'От чего зависит стоимость' ?></h2>
        <p><?= esc_html($page['price']) ?></p>
        <p>Почасовые <a href="/tseny/">тарифы на технику</a> относятся к земляным работам. Полную стоимость монтажа рассчитываем по смете.</p>
        <?php if (isset($page['related'])) : ?>
            <a href="<?= esc_url($page['related'][0]) ?>"><?= esc_html($page['related'][1]) ?></a>
        <?php endif; ?>
        <h2>Частые вопросы</h2>
        <?php foreach ($page['faq'] as $question => $answer) : ?>
            <details><summary><?= esc_html($question) ?></summary><div class="fse-faq-answer"><p><?= esc_html($answer) ?></p></div></details>
        <?php endforeach; ?>
        <h2>Получить расчёт</h2>
        <p>Пришлите адрес, фото и размеры участка. <?= esc_html($contacts['work_hours']) ?>.</p>
        <a class="water-action" href="<?= esc_url($contacts['max']) ?>">Оставить заявку</a>
        <a href="<?= esc_url($contacts['telegram']) ?>">Telegram</a>
    </article>
    <?php
    $content = trim(ob_get_clean());
    $post = [
        'ID' => $existing ? $existing->ID : 0,
        'post_title' => $page['name'],
        'post_name' => $slug,
        'post_parent' => $parent,
        'post_status' => 'publish',
        'post_type' => 'page',
        'post_content' => '<!-- wp:html -->' . $content . '<!-- /wp:html -->',
        'meta_input' => [
            '_water_page' => 1,
            '_ek39_title' => $page['title'],
            '_ek39_desc' => $page['desc'],
        ],
    ];
    $id = wp_insert_post(wp_slash($post), true);
    if (is_wp_error($id)) {
        throw new RuntimeException($id->get_error_message());
    }
    if (!$parent) $parent = $id;
    echo get_permalink($id) . PHP_EOL;
}

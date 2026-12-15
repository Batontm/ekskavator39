<?php
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    if (is_front_page()) {
        wp_enqueue_style('ek39-water-home', plugins_url('water/home.css', __FILE__), [], filemtime(__DIR__ . '/water/home.css'));
    }
    if (is_page() && get_post_meta(get_queried_object_id(), '_water_page', true)) {
        wp_enqueue_style('ek39-water', plugins_url('water/style.css', __FILE__), [], filemtime(__DIR__ . '/water/style.css'));
    }
}, 110);

add_action('wp_head', function () {
    $id = get_queried_object_id();
    if (!is_page() || !get_post_meta($id, '_water_page', true) || !wp_get_post_parent_id($id)) {
        return;
    }
    $service = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => get_the_title($id),
        'description' => get_post_meta($id, '_ek39_desc', true),
        'url' => get_permalink($id),
        'provider' => ['@type' => 'Organization', 'name' => 'Экскаватор 39', 'url' => home_url('/')],
        'areaServed' => ['Калининград', 'Калининградская область'],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($service, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . '</script>';
});

add_filter('the_content', function ($html) {
    if (!is_page() || !in_the_loop() || !is_main_query()) {
        return $html;
    }
    $targets = [
        'tseny' => 'stoimost-montazha',
        'zemlyanye-raboty' => '',
        'mini-ekskavator/kopka-pod-septik' => 'septik-pod-klyuch',
        'mini-ekskavator/drenazh-uchastka' => 'drenazh-uchastka',
        'drenazhnye-kanavy' => 'drenazh-uchastka',
    ];
    $path = get_page_uri();
    if (!isset($targets[$path])) {
        return $html;
    }
    $page = get_page_by_path('septiki-i-drenazh/' . $targets[$path]);
    if ($page && $page->post_status === 'publish') {
        $html .= '<p class="fse-paragraph" style="text-align:center;padding:24px"><a href="' . esc_url(get_permalink($page)) . '">' . esc_html(get_the_title($page)) . ' под ключ</a></p>';
    }
    return $html;
});

// Оба меню используют один список WordPress. В панели оставляем все разделы.
add_filter('wp_get_nav_menu_items', function ($items, $menu) {
    $locations = get_nav_menu_locations();
    $primary = (int) ($locations['primary'] ?? 0) === $menu->term_id;
    if (is_admin() || (!$primary && (int) ($locations['footer'] ?? 0) !== $menu->term_id)) {
        return $items;
    }
    $root = get_page_by_path('septiki-i-drenazh');
    if (!$root || $root->post_status !== 'publish') {
        return $items;
    }
    $insert = 0;
    foreach ($items as $index => $item) {
        if ($item->object === 'page' && (int) $item->object_id === $root->ID) {
            return $items;
        }
        if (!$item->menu_item_parent && $item->title === 'Услуги') {
            $insert = $index + 1;
        }
    }
    $links = [wp_setup_nav_menu_item(clone $root)];
    if ($primary) {
        $labels = [
            'septik-pod-klyuch' => 'Септики под ключ',
            'drenazh-uchastka' => 'Дренаж участка',
            'drenazh-fundamenta' => 'Дренаж фундамента',
            'livnevaya-kanalizatsiya' => 'Ливневая канализация',
            'stoimost-montazha' => 'Стоимость монтажа',
        ];
        foreach ($labels as $slug => $label) {
            $page = get_page_by_path('septiki-i-drenazh/' . $slug);
            if ($page && $page->post_status === 'publish') {
                $link = wp_setup_nav_menu_item(clone $page);
                $link->title = $label;
                $link->menu_item_parent = $root->ID;
                $links[] = $link;
            }
        }
    }
    foreach ($links as $link) {
        $link->db_id = $link->ID;
        $link->classes = [];
    }
    array_splice($items, $insert, 0, $links);
    foreach ($items as $index => $item) {
        $item->menu_order = $index + 1;
    }
    return $items;
}, 10, 2);

add_filter('wp_nav_menu_objects', function ($items, $args) {
    if ($args->theme_location !== 'primary') {
        return $items;
    }
    return array_filter($items, function ($item) {
        return !in_array($item->title, ['Как заказать', 'Куда выезжаю'], true);
    });
}, 10, 2);

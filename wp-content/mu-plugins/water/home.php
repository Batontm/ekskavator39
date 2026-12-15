<?php
defined('ABSPATH') || exit;
$root = get_page_by_path('septiki-i-drenazh');
if (!$root || $root->post_status !== 'publish') {
    return;
}
?>
<section class="water-home" aria-labelledby="water-heading">
    <div class="water-banner">
        <div>
            <h2 id="water-heading"><a href="/septiki-i-drenazh/">Септики и дренаж <span>под ключ</span></a></h2>
            <p>Подберём систему для вашего участка, проложим трубы и проверим работу перед сдачей.</p>
            <a href="/septiki-i-drenazh/stoimost-montazha/">Как рассчитывается стоимость монтажа</a>
        </div>
        <div class="water-scene" aria-hidden="true">
            <div class="water-soil"></div>
            <div class="water-tank"></div>
            <div class="water-pipe"></div>
            <div class="water-pipe outlet"></div>
        </div>
    </div>
    <div class="water-options">
        <a href="/septiki-i-drenazh/septik-pod-klyuch/">
            <img loading="lazy" src="/wp-content/ekskavator39-assets/img/mini-ekskavator-kotlovan-pod-septik.webp" alt="Подготовка котлована под септик">
            <h3>Септики под ключ</h3>
            <p>Подбор септика или станции для дома и дачи, установка, подключение и запуск.</p>
            <span>Подробнее</span>
        </a>
        <a href="/septiki-i-drenazh/drenazh-uchastka/">
            <img loading="lazy" src="/wp-content/ekskavator39-assets/img/mini-ekskavator-rabota-u-doma.webp" alt="Укладка дренажной трубы вдоль дома">
            <h3>Дренаж под ключ</h3>
            <p>Отвод воды с участка и от фундамента, прокладка дрен и установка колодцев.</p>
            <span>Подробнее</span>
        </a>
    </div>
</section>

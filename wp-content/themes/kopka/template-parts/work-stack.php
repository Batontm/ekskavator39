<?php
$works = [
    ['Траншеи под коммуникации', 'Копаю по размеченной трассе под водопровод, канализацию и кабель.', 'pogruzchik-transheya-s-truboy', 'kopka-transhey'],
    ['Дренаж вокруг дома', 'Мини-экскаватором выбираю грунт вдоль дома и забора по отметкам монтажников.', 'mini-ekskavator-drenazh-vokrug-doma', 'mini-ekskavator/drenazh-uchastka'],
    ['Котлован под септик', 'Готовлю выемку по размерам вашей станции. До начала копки согласуем подъезд и место для грунта.', 'mini-ekskavator-kotlovan-pod-septik', 'mini-ekskavator/kopka-pod-septik'],
    ['Планировка участка', 'Фронтальным ковшом распределяю грунт, убираю бугры и выравниваю площадку.', 'pogruzchik-planirovka-proezda-v-poselke', 'planirovka-uchastka'],
];
?>
<style>
.work-stack{width:min(1160px,92%);margin:clamp(3rem,7vw,7rem) auto;isolation:isolate}
.work-stack article{background:#242629;color:#f6f5f2;border:1px solid #444649;border-radius:22px;display:grid;grid-template-columns:1fr 1fr;overflow:hidden;margin:22px 0}
.work-stack article div{padding:clamp(24px,4vw,60px);align-self:center}
.work-stack h3{font-size:clamp(1.7rem,3vw,3rem);line-height:1.12;margin:0 0 1rem;color:inherit}
.work-stack p{color:#d4d5d7;margin:0 0 1.5rem}
.work-stack img{display:block;width:100%;height:clamp(280px,48vh,480px);object-fit:cover}
@media(min-width:780px) and (min-height:620px) and (prefers-reduced-motion:no-preference){
 .work-stack article{position:sticky;top:calc(94px + var(--step)*9px)}
 .work-stack article:focus-within{z-index:5}
}
@media(max-width:779px){.work-stack article{grid-template-columns:1fr}.work-stack img{grid-row:1;height:auto;aspect-ratio:16/9}}
</style>
<section class="work-stack" id="vidy-rabot" aria-labelledby="work-stack-title">
 <h2 class="fse-heading" id="work-stack-title">Виды работ</h2>
 <div class="work-stack-cards">
 <?php foreach ($works as $index => [$title, $description, $photo, $path]) : ?>
  <article style="--step:<?php echo (int) $index; ?>">
   <div><h3><?php echo esc_html($title); ?></h3>
   <p><?php echo esc_html($description); ?></p>
   <a class="k3-btn k3-btn-ghost" href="<?php echo esc_url(home_url('/' . $path . '/')); ?>" aria-label="<?php echo esc_attr('Подробнее об услуге «' . $title . '»'); ?>">Об услуге →</a></div>
   <img loading="lazy" decoding="async" alt="" src="<?php echo esc_url(content_url('ekskavator39-assets/img/' . $photo . '.webp')); ?>">
  </article>
 <?php endforeach; ?>
 </div>
 <a class="k3-btn k3-btn-primary" href="#services">Все виды работ</a>
</section>

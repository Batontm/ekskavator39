<?php
/**
 * Первый экран главной с псевдо-3D сценой из двух машин:
 * экскаватор-погрузчик (inc/scenes.php → k3_backhoe_layers) и гусеничный
 * мини-экскаватор (слои ниже, в этом файле). При движении мыши слои
 * сдвигаются с разной скоростью, при наведении и прокрутке машины
 * «разбираются» на узлы. Логика — js/k3-scenes.js.
 *
 * Ожидает переменные $tel, $tg, $max из front-page.php.
 *
 * @package kopka
 */

$k3_extra = '<div class="k3-ghost" data-depth="-10">ЭКСКА<br>ВАТОР</div>'
	. '<div class="k3-badge"><strong>Работаю лично</strong><span>Прямой контакт с оператором</span></div>';

// Мини-экскаватор: те же правила, что у погрузчика — один узел на слой,
// data-ex / data-ey / data-rot задают, куда узел уезжает при разборе.
// Рамка viewBox подобрана так, чтобы машина занимала сцену целиком.
ob_start();
?>
<svg class="k3-layer" data-depth="5" viewBox="-47 225 446 290" preserveAspectRatio="xMidYMid meet"><ellipse cx="176" cy="492" rx="170" ry="15" fill="#000" opacity=".45"/></svg>
<div class="k3-float k3-float-mini">
	<svg class="k3-layer k3-machine" data-depth="20" data-ey="34" viewBox="-47 225 446 290" preserveAspectRatio="xMidYMid meet">
		<rect x="126" y="438" width="192" height="52" rx="26" fill="#1b1c1f"/>
		<rect x="131" y="443" width="182" height="42" rx="21" fill="none" stroke="#34363b" stroke-width="7" stroke-dasharray="9 7"/>
		<rect x="158" y="455" width="128" height="18" rx="4" fill="#2b2d31"/>
		<circle cx="152" cy="464" r="15" fill="#3a3d42"/><circle cx="152" cy="464" r="6" fill="#6b7077"/>
		<circle cx="292" cy="464" r="15" fill="#3a3d42"/><circle cx="292" cy="464" r="6" fill="#6b7077"/>
		<circle cx="222" cy="446" r="6" fill="#6b7077"/>
	</svg>
	<svg class="k3-layer k3-machine" data-depth="22" data-ex="-34" data-ey="30" viewBox="-47 225 446 290" preserveAspectRatio="xMidYMid meet">
		<path d="M150 462 L112 470" stroke="#3b3e43" stroke-width="9" stroke-linecap="round"/>
		<path d="M98 440 L112 438 L120 492 L102 494 Z" fill="#3d4147"/>
		<path d="M98 440 L112 438 L113 446 L99 448 Z" fill="#fff" opacity=".12"/>
		<path d="M102 494 L120 492 L120 497 L102 499 Z" fill="#8a8f96"/>
	</svg>
	<svg class="k3-layer k3-machine" data-depth="26" data-ex="14" data-ey="-18" viewBox="-47 225 446 290" preserveAspectRatio="xMidYMid meet">
		<rect x="196" y="424" width="56" height="18" rx="4" fill="#2b2d31"/>
		<path d="M150 432 L150 402 Q150 392 160 392 L312 392 Q322 392 322 402 L322 432 Z" class="k3m-band"/>
		<path d="M150 402 Q150 392 160 392 L312 392 Q322 392 322 402 Z" fill="#fff" opacity=".14"/>
		<path d="M252 392 L252 350 Q252 340 262 340 L312 340 Q322 340 322 350 L322 392 Z" class="k3m-fill"/>
		<path d="M252 350 Q252 340 262 340 L312 340 Q322 340 322 350 Z" fill="#fff" opacity=".18"/>
		<path d="M268 354 V382 M280 354 V382 M292 354 V382 M304 354 V382" stroke="#000" stroke-opacity=".3" stroke-width="5"/>
		<path d="M166 392 L174 268 Q175 258 185 258 L244 258 Q254 258 254 268 L254 392 Z" fill="#23262a"/>
		<path d="M180 376 L186 272 L242 272 L242 376 Z" fill="#17232b"/>
		<path d="M190 278 L212 278 L198 370 L184 370 Z" fill="#fff" opacity=".12"/>
		<rect x="164" y="250" width="96" height="12" rx="4" fill="#2b2d31"/>
	</svg>
	<svg class="k3-layer k3-machine" data-depth="32" data-ex="-30" data-ey="-48" viewBox="-47 225 446 290" preserveAspectRatio="xMidYMid meet">
		<path d="M168 396 L128 318" stroke="#3b3e43" stroke-width="9" stroke-linecap="round"/>
		<path d="M168 396 L148 357" stroke="#d4d8dd" stroke-width="5" stroke-linecap="round"/>
		<path d="M150 398 L172 384 L128 268 Q121 254 107 260 L96 272 Z" class="k3m-fill"/>
		<path d="M172 384 L128 268 Q121 254 107 260 L116 266 L160 388 Z" fill="#fff" opacity=".16"/>
		<path d="M96 262 L118 258 L70 398 L52 392 Z" class="k3m-fill"/>
		<path d="M96 262 L118 258 L70 398 L52 392 Z" fill="#000" opacity=".2"/>
		<path d="M124 252 L84 340" stroke="#3b3e43" stroke-width="8" stroke-linecap="round"/>
		<path d="M124 252 L104 296" stroke="#d4d8dd" stroke-width="4" stroke-linecap="round"/>
		<circle cx="162" cy="390" r="8" fill="#222" stroke="#8a8f96" stroke-width="3"/>
		<circle cx="110" cy="264" r="8" fill="#222" stroke="#8a8f96" stroke-width="3"/>
	</svg>
	<svg class="k3-layer k3-machine" data-depth="38" data-ex="-58" data-ey="22" data-rot="16" style="transform-origin: 8% 78%" viewBox="-47 225 446 290" preserveAspectRatio="xMidYMid meet">
		<circle cx="62" cy="394" r="8" fill="#222" stroke="#8a8f96" stroke-width="3"/>
		<path d="M44 392 L80 396 Q86 428 60 446 L30 438 Q48 418 44 392 Z" fill="#3d4147"/>
		<path d="M44 392 Q38 420 30 438 L37 440 Q50 420 52 393 Z" fill="#fff" opacity=".1"/>
		<path d="M32 438 L34 452 L42 441 Z M46 442 L49 456 L56 445 Z" fill="#2a2c30"/>
	</svg>
</div>
<span class="k3-tag" style="left:4%;top:8%" data-tag="1" data-depth="32" data-ex="-30" data-ey="-48">Стрела и рукоять</span>
<span class="k3-tag" style="left:50%;top:2%" data-tag="1" data-depth="26" data-ex="14" data-ey="-18">Кабина оператора</span>
<span class="k3-tag" style="left:11%;top:62%" data-tag="1" data-depth="38" data-ex="-58" data-ey="22">Ковш</span>
<span class="k3-tag" style="left:13%;top:84%" data-tag="1" data-depth="22" data-ex="-34" data-ey="30">Отвал</span>
<span class="k3-tag" style="left:36%;top:93%" data-tag="1" data-depth="20" data-ey="34">Гусеничный ход</span>
<?php
$k3_mini = ob_get_clean();

// Две сцены одного размера лежат друг на друге, видна одна.
// Переключатель под ними; сам по себе меняет машину каждые 6 секунд,
// пока посетитель не нажал на кнопку и не навёл курсор на сцену.
$k3_duo = '<div class="k3-duo" data-k3-duo>'
	. '<div class="k3-ghost">ЭКСКА<br>ВАТОР</div>'
	. '<div class="k3-duo-slot is-active" data-slot="big">' . k3_scene_backhoe( 'hero' ) . '</div>'
	. '<div class="k3-duo-slot" data-slot="mini"><div class="k3-stage" data-k3-stage data-k3-mode="hero" aria-hidden="true">' . $k3_mini . '</div></div>'
	. '<div class="k3-badge"><strong>Работаю лично</strong><span>Прямой контакт с оператором</span></div>'
	. '</div>'
	. '<div class="k3-duo-switch" role="tablist" aria-label="Техника">'
	. '<button type="button" role="tab" aria-selected="true" data-show="big"><span class="k3-duo-dot k3-duo-dot-big"></span><span class="k3-duo-long">Экскаватор-погрузчик</span><span class="k3-duo-short">Погрузчик</span></button>'
	. '<button type="button" role="tab" aria-selected="false" data-show="mini"><span class="k3-duo-dot k3-duo-dot-mini"></span>Мини-экскаватор</button>'
	. '</div>';
?>
<style>
.k3-duo-col{ position: relative; min-width: 0; display: flex; flex-direction: column; gap: 14px; }
.k3-duo{ position: relative; height: clamp(340px, 44vw, 580px); }
.k3-duo .k3-ghost{ z-index: 0; }
.k3-duo-slot{ position: absolute; inset: 0; z-index: 1; opacity: 0; visibility: hidden; transform: translateY(14px) scale(.97);
  transition: opacity .55s ease, transform .55s ease, visibility 0s linear .55s; }
.k3-duo-slot.is-active{ opacity: 1; visibility: visible; transform: none; transition: opacity .55s ease, transform .55s ease, visibility 0s; }
.k3-duo-slot .k3-stage{ height: 100%; }
.machine-scan{position:absolute;inset:0;pointer-events:none;background:#172327;clip-path:circle(0 at var(--x,50%) var(--y,50%));}
.machine-scan svg *{fill:none!important;stroke:#ffcf79!important;stroke-width:1.6px;vector-effect:non-scaling-stroke;}
.machine-scan .k3-stage{height:100%}
.k3-duo.scanning .machine-scan{clip-path:circle(64px at var(--x) var(--y))}
.k3-duo.scanning::after{content:"";position:absolute;z-index:3;pointer-events:none;width:128px;height:128px;border:2px solid #ffc367;border-radius:50%;box-sizing:border-box;left:var(--x);top:var(--y);transform:translate(-50%,-50%)}
.k3-duo .k3-badge{ z-index: 4; }
.k3-duo-switch{ align-self: center; display: inline-flex; gap: 6px; padding: 5px; border-radius: 999px;
  background: rgba(37,40,44,.92); border: 1px solid var(--line, rgba(255,255,255,.1)); }
.k3-duo-switch button{ display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border: 0; border-radius: 999px;
  background: transparent; color: #AEB3B9; font: inherit; font-size: .9rem; font-weight: 700; cursor: pointer; transition: background .2s, color .2s; }
.k3-duo-switch button:hover{ color: #fff; }
.k3-duo-switch button[aria-selected="true"]{ background: var(--accent, #f28c1b); color: #17181a; }
.k3-duo-switch button:focus-visible{ outline: 2px solid var(--accent, #f28c1b); outline-offset: 2px; }
.k3-duo-dot{ width: 10px; height: 10px; border-radius: 50%; flex: none; }
.k3-duo-dot-big{ background: #f28c1b; box-shadow: 0 0 0 2px rgba(0,0,0,.25); }
.k3-duo-dot-mini{ background: #4fc4b2; box-shadow: 0 0 0 2px rgba(0,0,0,.25); }
.k3-float-mini{ animation-duration: 7s; animation-delay: -2.5s; }
.k3m-fill{ fill: #4fc4b2; }
.k3m-band{ fill: #2f66d0; }
.k3-h1-duo{ font-size: clamp(1.75rem, 3.5vw, 3rem); }
@media (min-width: 993px){
  .k3-home .k3-hero{ padding-top: clamp(24px, 2vw, 32px); }
  .k3-home .k3-hero-text{ align-self: start; }
  .k3-home .k3-duo{ height: clamp(340px, 33vw, 450px); }
}
@media (max-width: 992px){ .k3-duo-col{ order: -1; } .k3-duo{ height: clamp(280px, 70vw, 460px); } }
.k3-duo-switch button{ white-space: nowrap; }
.k3-duo-short{ display: none; }
@media (max-width: 560px){ .k3-duo-switch button{ padding: 8px 14px; font-size: .85rem; } .k3-duo-long{ display: none; } .k3-duo-short{ display: inline; } }
@media (prefers-reduced-motion: reduce){ .k3-duo-slot{ transition: none; transform: none; } }
</style>
<section class="k3-hero" id="top">
  <div class="k3-wrap k3-hero-grid">
    <div class="k3-hero-text">
      <p class="k3-kicker"><span class="k3-dot"></span><?php kopka_e( 'area' ); ?></p>
      <h1 class="k3-h1 k3-h1-duo">Экскаватор <span class="k3-accent">с&nbsp;оператором</span></h1>
      <p class="k3-lead">Копаю траншеи и котлованы, планирую участки. Для больших объёмов использую экскаватор-погрузчик, для узких проездов — <a href="/mini-ekskavator/">мини-экскаватор</a>.</p>
      <div class="k3-hero-actions">
        <a href="<?php echo esc_attr( $tel ); ?>" class="k3-btn k3-btn-primary">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
          Позвонить <?php kopka_e( 'phone' ); ?>
        </a>
        <a href="<?php echo esc_url( $tg ); ?>" class="k3-btn k3-btn-ghost" target="_blank" rel="noopener">Telegram</a>
        <?php echo kopka39_max_button_html( $max, 'k3-btn k3-btn-ghost' ); ?>
      </div>
      <p class="k3-note"><?php kopka_e( 'work_hours' ); ?> · Пришлите фото участка и размеры — подскажу, какая машина нужна, и сориентирую по времени.</p>
    </div>

    <div class="k3-duo-col"><?php echo $k3_duo; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    <script>
    (function () {
      var root = document.querySelector('[data-k3-duo]');
      var sw = document.querySelector('.k3-duo-switch');
      if (!root || !sw) return;
      var btns = sw.querySelectorAll('button'), cur = 'big', timer = 0, stopped = false;
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      function show(name) {
        cur = name;
        root.querySelectorAll('.k3-duo-slot').forEach(function (s) { s.classList.toggle('is-active', s.getAttribute('data-slot') === name); });
        btns.forEach(function (b) { b.setAttribute('aria-selected', b.getAttribute('data-show') === name ? 'true' : 'false'); });
        window.dispatchEvent(new Event('resize'));
      }
      function next() { show(cur === 'big' ? 'mini' : 'big'); }
      function stop() { stopped = true; clearInterval(timer); }
      root.querySelectorAll('.k3-duo-slot').forEach(slot => {
        const stage = slot.querySelector('.k3-stage');
        stage.removeAttribute('data-k3-stage');
        const scan = document.createElement('div');
        scan.className = 'machine-scan';
        scan.setAttribute('aria-hidden','true');
        const drawing = stage.cloneNode(true);
        drawing.querySelectorAll('.k3-tag, [id]').forEach(el => {
          if (el.classList.contains('k3-tag')) el.remove();
          else el.removeAttribute('id');
        });
        scan.append(drawing);
        slot.append(scan);
      });
      function scanAt(event) {
        const box = root.getBoundingClientRect();
        root.style.setProperty('--x', (event.clientX-box.left)+'px');
        root.style.setProperty('--y', (event.clientY-box.top)+'px');
        root.classList.add('scanning');
      }
      root.addEventListener('pointermove', scanAt);
      root.addEventListener('pointerdown', event => { stop(); scanAt(event); });
      root.addEventListener('pointerleave', () => root.classList.remove('scanning'));
      root.addEventListener('pointercancel', () => root.classList.remove('scanning'));
      btns.forEach(function (b) { b.addEventListener('click', function () { stop(); show(b.getAttribute('data-show')); }); });
      root.addEventListener('mouseenter', function () { clearInterval(timer); });
      root.addEventListener('mouseleave', function () { if (!stopped && !reduce) { clearInterval(timer); timer = setInterval(next, 6000); } });
      if (!reduce) timer = setInterval(next, 6000);
    })();
    </script>
  </div>
  <p class="k3-scroll-hint k3-wrap">Наведите на машину или коснитесь её, чтобы увидеть схему узлов</p>
</section>

<section class="k3-strip">
  <div class="k3-wrap k3-strip-grid">
    <div class="k3-plaque"><span class="k3-num">01</span><div><strong><?php kopka_e( 'price_hour' ); ?></strong><span>погрузчик · мини — 2300 ₽/час, минимум <?php kopka_e( 'min_order' ); ?></span></div></div>
    <div class="k3-plaque"><span class="k3-num">02</span><div><strong>Без посредников</strong><span>звоните тому, кто приедет</span></div></div>
    <div class="k3-plaque"><span class="k3-num">03</span><div><strong>Доставка 5000 ₽</strong><span>дальние выезды — по договорённости</span></div></div>
    <div class="k3-plaque"><span class="k3-num">04</span><div><strong><?php kopka_e( 'work_hours' ); ?></strong><span>Калининград и область</span></div></div>
  </div>
</section>

<?php
/**
 * Мобильное меню (выезжающая панель) — пункты из меню WordPress.
 *
 * Шапка приходит из theme_mod PressMeGPT. Для компьютера пункты меню
 * подставляет kopka_inject_dynamic_menu (inc/customizer.php), но в
 * мобильной панели ссылки лежат без <ul>, и там оставалась заглушка
 * «Home». Здесь панель заполняется тем же меню «primary»: разделы
 * верхнего уровня и вложенные пункты с отступом.
 *
 * @package kopka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kopka39_mobile_menu_links() {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['primary'] ) ) {
		return '';
	}
	$items = wp_get_nav_menu_items( $locations['primary'] );
	if ( empty( $items ) ) {
		return '';
	}
	$by_parent = array();
	foreach ( $items as $item ) {
		$by_parent[ (int) $item->menu_item_parent ][] = $item;
	}
	$current = untrailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) );
	$out     = '';
	$walk    = function ( $parent, $level ) use ( &$walk, &$out, $by_parent, $current ) {
		if ( empty( $by_parent[ $parent ] ) || $level > 1 ) {
			return;
		}
		foreach ( $by_parent[ $parent ] as $item ) {
			$url   = $item->url;
			$cls   = 'pmgpt-menu-link' . ( $level ? ' k3-sub' : '' );
			$attr  = '';
			if ( untrailingslashit( $url ) === $current ) {
				$cls  .= ' is-current';
				$attr .= ' aria-current="page"';
			}
			$out .= '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( $url ) . '"' . $attr . '>' . esc_html( $item->title ) . '</a>';
			$walk( (int) $item->ID, $level + 1 );
		}
	};
	$walk( 0, 0 );
	return $out;
}

function kopka39_mobile_menu_fill( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'pmgpt-menu-links' ) || is_admin() ) {
		return $html;
	}
	$links = kopka39_mobile_menu_links();
	if ( '' === $links ) {
		return $html;
	}
	require_once __DIR__ . '/site-data.php';
	$data = kopka_site_data();

	ob_start();
	?>
	<aside class="ek-menu-contact" aria-label="Связаться с оператором">
		<p class="ek-menu-label">Позвонить</p>
		<a class="ek-menu-call" href="<?php echo esc_url( 'tel:' . $data['phone_raw'] ); ?>"><?php echo esc_html( $data['phone'] ); ?></a>
		<p class="ek-menu-label">Написать</p>
		<div class="ek-menu-channels">
			<a href="<?php echo esc_url( $data['max'] ); ?>"><span class="ek-channel-max" aria-hidden="true"><i class="fas fa-comment"></i><b>М</b></span>MAX</a>
			<a href="<?php echo esc_url( $data['telegram'] ); ?>"><span class="ek-channel-tg" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>Telegram</a>
		</div>
		<p class="ek-menu-label">Район выезда</p>
		<p><?php echo esc_html( $data['area'] ); ?></p>
		<p class="ek-menu-label">Часы работы</p>
		<p><?php echo esc_html( $data['work_hours'] ); ?></p>
		<a class="ek-menu-request" href="<?php echo esc_url( $data['max'] ); ?>">Оставить заявку</a>
	</aside>
	<?php
	$contacts = ob_get_clean();
	$html = str_replace( array( 'aria-label="Close menu"', 'aria-label="Menu"' ), array( 'aria-label="Закрыть меню"', 'aria-label="Меню"' ), $html );
	$html = preg_replace( '#<div class="pmgpt-menu-actions">.*?</div>\s*</div>#s', '', $html, 1 );
	return preg_replace_callback(
		'#<nav class="pmgpt-menu-links"[^>]*>.*?</nav>#s',
		static function () use ( $links, $contacts ) {
			return '<div class="ek-menu-layout"><nav class="pmgpt-menu-links" aria-label="Разделы сайта">' . $links . '</nav>' . $contacts . '</div>';
		},
		$html,
		1
	);
}
add_filter( 'theme_mod_pressmegpt_custom_header_html', 'kopka39_mobile_menu_fill', 20 );

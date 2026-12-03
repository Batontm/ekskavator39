<?php
/**
 * Защита номера телефона от сборщиков контактов.
 *
 * Видимый номер заменяется действием «Позвонить». Номер для набора
 * восстанавливается обработчиком ссылки из атрибута data-k3p.
 *
 * Работает для всего вывода сайта (шаблоны, тексты страниц из базы,
 * шапка и футер), поэтому отдельные места править не нужно.
 *
 * Номер убран и из разметки schema.org (поле telephone): поисковики,
 * как и сборщики, читают её без наведения. Вернуть его туда —
 * поставить KOPKA39_PHONE_IN_SCHEMA в true.
 *
 * Отключить защиту целиком — закомментировать add_action ниже.
 *
 * @package kopka
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KOPKA39_PHONE_IN_SCHEMA' ) ) {
	define( 'KOPKA39_PHONE_IN_SCHEMA', false );
}

/** Номер в закодированном виде: base64 от перевёрнутой строки. */
function kopka39_phone_code() {
	return base64_encode( strrev( kopka_d( 'phone_raw' ) ) );
}

function kopka39_phone_guard_filter( $html ) {
	$raw   = kopka_d( 'phone_raw' );
	$shown = kopka_d( 'phone' );
	if ( '' === $raw || '' === $shown ) {
		return $html;
	}
	$code = esc_attr( kopka39_phone_code() );

	// 1. schema.org: убрать телефон (или оставить, если так решено).
	if ( ! KOPKA39_PHONE_IN_SCHEMA ) {
		$html = preg_replace_callback(
			'#(<script[^>]*application/ld\+json[^>]*>)(.*?)(</script>)#is',
			function ( $m ) use ( $raw ) {
				$json = preg_replace( '/"telephone"\s*:\s*"[^"]*"\s*,?/', '', $m[2] );
				$json = preg_replace( '/,\s*([}\]])/', '$1', $json );
				return $m[1] . $json . $m[3];
			},
			$html
		);
	}

	// 2. Ссылки tel: → href="#" + закодированный номер.
	$digits = preg_quote( ltrim( $raw, '+' ), '#' );
	$html   = preg_replace(
		'#href=(["\'])tel:\+?' . $digits . '\1#',
		'href="#" data-k3p="' . $code . '" data-k3-call="1"',
		$html
	);

	// Сохраняем иконки и оформление существующих ссылок. Отдельный номер
	// в тексте превращаем в такую же доступную с клавиатуры ссылку.
	$parts = preg_split( '#(<script\b.*?</script>|<style\b.*?</style>|<[^>]+>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$link = '<a href="#" data-k3p="' . $code . '" data-k3-call="1">Позвонить</a>';
	$national = substr( preg_replace( '/\D/', '', $raw ), -10 );
	$separator = '[\s()–—-]*';
	$number = '~(?:Позвонить\s*)?(?:\+7|8)' . $separator . implode( $separator, str_split( $national ) ) . '(?!\d)~iu';
	$inside_link = false;
	$show_menu_number = false;
	foreach ( $parts as &$part ) {
		if ( preg_match( '#^<a\b#i', $part ) ) {
			$inside_link = true;
			$show_menu_number = strpos( $part, 'class="ek-menu-call"' ) !== false;
		} elseif ( preg_match( '#^</a>#i', $part ) ) {
			$inside_link = false;
			$show_menu_number = false;
		}
		if ( ! $show_menu_number && $part !== '' && $part[0] !== '<' ) {
			$part = preg_replace( $number, $inside_link ? 'Позвонить' : $link, $part );
		}
	}
	unset( $part );
	return implode( '', $parts );
}

function kopka39_phone_guard_start() {
	if ( is_admin() || is_feed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_customize_preview() ) {
		return;
	}
	ob_start( 'kopka39_phone_guard_filter' );
}
add_action( 'template_redirect', 'kopka39_phone_guard_start', 0 );

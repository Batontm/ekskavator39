<?php
/**
 * Plugin Name: ЭКСКАВАТОР 39 — безопасность и превью для соцсетей
 * Description: Скрывает логины пользователей (REST API, ?author=), отключает XML-RPC и комментарии, выводит Open Graph для превью ссылок в мессенджерах.
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================
 * 1. Логины не светятся наружу
 * ========================================================= */

// /wp-json/wp/v2/users — только для вошедших в админку.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// ?author=1 и /author/admin/ — на главную, чтобы логин нельзя было подсмотреть.
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}
	if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// Логин не попадает в данные oEmbed (встраивание ссылки на сайт).
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

// XML-RPC сайту не нужен, а им пользуются для подбора паролей.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

// Версия WordPress не выводится в <head> и в лентах.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* =========================================================
 * 2. Комментарии выключены полностью
 * ========================================================= */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 10 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/* =========================================================
 * 3. Open Graph — превью ссылки в Telegram, MAX, ВК
 * ========================================================= */
function ek39_og_description() {
	$data = null;
	if ( function_exists( 'kopka39_seo_current' ) ) {
		$data = kopka39_seo_current();
	}
	if ( ( ! $data || empty( $data['desc'] ) ) && function_exists( 'ek39_seo_current_extra' ) ) {
		$data = ek39_seo_current_extra();
	}
	if ( $data && ! empty( $data['desc'] ) ) {
		return $data['desc'];
	}
	return 'Земляные работы экскаватором-погрузчиком в Калининграде и области. 3000 ₽/час, работаю сам, без посредников.';
}

add_action( 'wp_head', function () {
	if ( is_admin() || is_404() || is_search() ) {
		return;
	}
	$title = wp_get_document_title();
	$desc  = ek39_og_description();
	$url   = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : home_url( add_query_arg( array() ) ) );
	$img   = get_template_directory_uri() . '/img/ekskavator-pogruzchik-tehnika.jpg';

	$tags = array(
		'og:type'         => is_front_page() ? 'website' : 'article',
		'og:site_name'    => 'ЭКСКАВАТОР 39',
		'og:locale'       => 'ru_RU',
		'og:title'        => $title,
		'og:description'  => $desc,
		'og:url'          => $url,
		'og:image'        => $img,
		'og:image:width'  => '900',
		'og:image:height' => '675',
		'og:image:alt'    => 'Экскаватор-погрузчик ЭКСКАВАТОР 39',
	);
	foreach ( $tags as $prop => $val ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $prop ), esc_attr( $val ) );
	}
	printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
}, 8 );

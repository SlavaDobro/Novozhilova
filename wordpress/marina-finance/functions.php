<?php
/**
 * Тема «Марина Finance»: внешний вид сайта.
 * Тексты, фото и контакты приходят из плагина «Марина Finance: содержание сайта».
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/helpers.php';

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		// промежуточный размер для телефонов, чтобы не отдавать им большой файл
		add_image_size( 'marina-phone', 720 );
	}
);

if ( ! isset( $content_width ) ) {
	$content_width = 704;
}

/** Версия файла по времени изменения: после обновления темы браузер не возьмёт старый из кэша. */
function marina_asset_version( $file ) {
	$path = get_template_directory() . '/assets/' . $file;
	return file_exists( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' );
}

function marina_asset( $file ) {
	return get_template_directory_uri() . '/assets/' . $file;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'marina-site', marina_asset( 'css/site.css' ), array(), marina_asset_version( 'css/site.css' ) );
		wp_enqueue_script( 'marina-site', marina_asset( 'js/site.js' ), array(), marina_asset_version( 'js/site.js' ), array( 'strategy' => 'defer' ) );

		// На главной нет блоков редактора, их стили там лишние.
		if ( is_front_page() ) {
			foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	},
	100
);

add_action(
	'wp_head',
	static function () {
		// Шрифты первого экрана: имя, девиз и подписи.
		foreach ( array( 'yeseva-one-cyrillic-400-normal', 'yeseva-one-latin-400-normal', 'golos-text-cyrillic-wght-normal' ) as $font ) {
			printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( marina_asset( "fonts/$font.woff2" ) ) );
		}
		echo "<meta name=\"theme-color\" content=\"#cf2129\">\n";
		if ( ! has_site_icon() ) {
			printf( "<link rel=\"icon\" href=\"%s\" type=\"image/svg+xml\">\n", esc_url( marina_asset( 'img/favicon.svg' ) ) );
		}
	},
	1
);

// Смайлики WordPress на сайте не нужны: это лишний скрипт на каждой странице.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/** Показывает в админке плагина, какое фото стоит, пока своё не выбрано. */
add_filter(
	'marina_default_image_url',
	static function ( $url, $path ) {
		if ( 'seo.og_image' === $path ) {
			return marina_asset( 'img/og.jpg' );
		}
		$photos = marina_default_photos();
		return isset( $photos[ $path ] ) ? marina_asset( 'img/' . $photos[ $path ] . '-720.webp' ) : $url;
	},
	10,
	2
);

add_action(
	'admin_notices',
	static function () {
		if ( ! function_exists( 'marina_get' ) && current_user_can( 'activate_plugins' ) ) {
			printf(
				'<div class="notice notice-error"><p>Теме «Марина Finance» нужен плагин «Марина Finance: содержание сайта»: в нём лежат тексты и контакты. <a href="%s">Включить плагин</a></p></div>',
				esc_url( admin_url( 'plugins.php' ) )
			);
		}
	}
);

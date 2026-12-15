<?php
/**
 * Заголовок, описание и карточка главной страницы для поиска и мессенджеров.
 * Если стоит отдельный SEO-плагин, он главный, и этот файл ничего не выводит.
 *
 * @package MarinaFinanceContent
 */

defined( 'ABSPATH' ) || exit;

function marina_has_seo_plugin() {
	$found = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
	return (bool) apply_filters( 'marina_has_seo_plugin', $found );
}

/**
 * Мета-теги подтверждения сайта (Яндекс Вебмастер, Google Search Console, Bing), собранные заново из вставленного текста.
 * Остаются только имя и код, поэтому ничего другого на страницу не попадёт.
 *
 * @param string $text Вставленные мета-теги.
 * @return string По тегу на строку.
 */
function marina_verify_tags( $text ) {
	$tags = array();
	preg_match_all( '/<meta\s[^>]*>/i', (string) $text, $found );
	foreach ( $found[0] as $meta ) {
		if ( preg_match( '/\bname\s*=\s*["\']([a-z0-9._-]+)["\']/i', $meta, $name )
			&& preg_match( '/\bcontent\s*=\s*["\']([A-Za-z0-9_=+:.\/-]{4,200})["\']/', $meta, $code )
			&& preg_match( '/(verification|^msvalidate\.01)$/i', $name[1] ) ) {
			$tags[] = '<meta name="' . esc_attr( strtolower( $name[1] ) ) . '" content="' . esc_attr( $code[1] ) . '" />';
		}
	}
	return implode( "\n", array_unique( $tags ) );
}

// На всех страницах и даже рядом с SEO-плагином: поисковик проверяет главную, лишний дубль ему не мешает.
add_action(
	'wp_head',
	static function () {
		$tags = marina_verify_tags( marina_get( 'seo.verify' ) );
		if ( '' !== $tags ) {
			echo $tags . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- собрано и экранировано в marina_verify_tags().
		}
	},
	1
);

add_filter(
	'pre_get_document_title',
	static function ( $title ) {
		if ( is_front_page() && ! is_paged() && ! marina_has_seo_plugin() && '' !== marina_get( 'seo.title' ) ) {
			return esc_html( marina_get( 'seo.title' ) );
		}
		return $title;
	},
	20
);

add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() || marina_has_seo_plugin() ) {
			return;
		}
		$title       = marina_get( 'seo.title' );
		$description = marina_get( 'seo.description' );
		$og_text     = marina_get( 'seo.og_description' );
		$image_id    = (int) marina_get( 'seo.og_image' );
		$image       = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
		// Своя картинка темы, пока в админке ничего не выбрано.
		$image = $image ? $image : apply_filters( 'marina_default_image_url', '', 'seo.og_image' );
		$url   = home_url( '/' );

		// У статической главной каноническую ссылку ставит сам WordPress.
		if ( ! is_singular() ) {
			printf( "<link rel=\"canonical\" href=\"%s\" />\n", esc_url( $url ) );
		}
		if ( '' !== $description ) {
			printf( "<meta name=\"description\" content=\"%s\" />\n", esc_attr( $description ) );
		}
		$og = array(
			'og:type'        => 'website',
			'og:url'         => $url,
			'og:site_name'   => marina_get( 'general.name' ),
			'og:title'       => $title,
			'og:description' => '' !== $og_text ? $og_text : $description,
			'og:image'       => $image,
			'og:locale'      => 'ru_RU',
		);
		foreach ( $og as $property => $content ) {
			if ( '' !== (string) $content ) {
				printf( "<meta property=\"%s\" content=\"%s\" />\n", esc_attr( $property ), esc_attr( $content ) );
			}
		}
		if ( $image ) {
			echo "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n";
		}
	},
	2
);

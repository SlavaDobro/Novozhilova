<?php
/**
 * Помощники для шаблонов. Всё, что печатается, экранируется здесь.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

/** Значение из плагина. Без плагина сайт не ломается: имя берётся из настроек WordPress, остальное пустое. */
function marina_t( $path ) {
	if ( function_exists( 'marina_get' ) ) {
		return marina_get( $path );
	}
	return 'general.name' === $path ? get_bloginfo( 'name' ) : '';
}

/** Список из плагина: всегда массив. */
function marina_list( $path ) {
	$value = marina_t( $path );
	return is_array( $value ) ? $value : array();
}

/** Печатает значение как текст. */
function marina_e( $path ) {
	echo esc_html( marina_t( $path ) );
}

/** Печатает значение внутри атрибута. */
function marina_attr( $path ) {
	echo esc_attr( marina_t( $path ) );
}

/** Печатает элемент с текстом. Пустой текст — нет элемента. */
function marina_tag( $tag, $class, $text ) {
	if ( '' !== (string) $text ) {
		printf( '<%1$s class="%2$s">%3$s</%1$s>', tag_escape( $tag ), esc_attr( $class ), esc_html( $text ) );
	}
}

/** Печатает абзацы. Пустая строка в тексте начинает новый абзац. */
function marina_paragraphs( $text, $class = '' ) {
	foreach ( preg_split( '/\n\s*\n/', trim( (string) $text ) ) as $paragraph ) {
		$paragraph = trim( $paragraph );
		if ( '' !== $paragraph ) {
			printf( '<p%s>%s</p>', $class ? ' class="' . esc_attr( $class ) . '"' : '', nl2br( esc_html( $paragraph ), false ) );
		}
	}
}

/** Печатает пункты списка. */
function marina_items( $lines ) {
	foreach ( $lines as $line ) {
		printf( '<li>%s</li>', esc_html( $line ) );
	}
}

/** Фото темы на случай, если в админке ничего не выбрано. */
function marina_default_photos() {
	return array(
		'cover.photo'       => 'marina-hero',
		'directories.photo' => 'marina-red',
		'about.photo'       => 'marina-chair',
	);
}

/** Печатает фото раздела: выбранное в админке или своё из темы. */
function marina_photo( $tab, $sizes, $first = false ) {
	$path = "$tab.photo";
	$id   = (int) marina_t( $path );
	$alt  = marina_t( "$tab.alt" );
	$load = $first ? array(
		'fetchpriority' => 'high',
		'loading'       => 'eager',
		'decoding'      => 'sync',
	) : array(
		'loading'  => 'lazy',
		'decoding' => 'async',
	);

	if ( $id ) {
		$html = wp_get_attachment_image( $id, 'full', false, array_merge( $load, array( 'sizes' => $sizes, 'alt' => $alt, 'class' => '' ) ) );
		if ( $html ) {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- готовая разметка WordPress.
			return;
		}
	}

	$name = marina_default_photos()[ $path ];
	$attr = '';
	foreach ( $load as $key => $value ) {
		$attr .= sprintf( ' %s="%s"', $key, esc_attr( $value ) );
	}
	printf(
		'<img src="%1$s" srcset="%1$s 720w, %2$s 1400w" sizes="%3$s" alt="%4$s" width="1400" height="2100"%5$s>',
		esc_url( marina_asset( "img/$name-720.webp" ) ),
		esc_url( marina_asset( "img/$name-1400.webp" ) ),
		esc_attr( $sizes ),
		esc_attr( $alt ),
		$attr // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- экранировано выше.
	);
}

/** Ссылка на раздел главной страницы. С других страниц сначала ведёт на главную. */
function marina_anchor( $id ) {
	return is_front_page() ? "#$id" : home_url( "/#$id" );
}

/** Пункты меню с заполненными названиями. */
function marina_nav_items() {
	$ids   = array( 'reports', 'directories', 'versions', 'brief', 'about' );
	$items = array();
	foreach ( marina_list( 'general.nav' ) as $i => $item ) {
		if ( isset( $ids[ $i ] ) && '' !== $item['label'] ) {
			$items[] = array( 'href' => marina_anchor( $ids[ $i ] ), 'label' => $item['label'] );
		}
	}
	return $items;
}

/** Контакты готовыми ссылками. */
function marina_links() {
	$empty = array_fill_keys( array( 'phone', 'phone_href', 'whatsapp', 'telegram', 'telegram_label', 'email' ), '' );
	return function_exists( 'marina_contacts' ) ? array_merge( $empty, marina_contacts() ) : $empty;
}

/** Текст для программ чтения с экрана у ссылок, которые открывают новую вкладку. */
function marina_new_tab() {
	echo '<span class="sr-only"> (в новой вкладке)</span>';
}

/** Адрес опубликованной политики. Со старым плагином пусто. */
function marina_policy_href() {
	return function_exists( 'marina_policy_url' ) ? marina_policy_url() : '';
}

/** Счётчики, которые включатся после согласия. Пусто, если сайт не вправе его спрашивать. */
function marina_trackers() {
	return function_exists( 'marina_services' ) ? marina_services() : array();
}

/** Ссылка на политику. Пока её нет, ничего не печатает. */
function marina_policy_link() {
	$url = marina_policy_href();
	if ( '' !== $url ) {
		printf( '<a class="policy-link" href="%s">%s</a>', esc_url( $url ), esc_html( marina_t( 'privacy.link' ) ?: 'Политика конфиденциальности' ) );
	}
}

<?php
/**
 * Политика конфиденциальности и коды счётчиков.
 *
 * Счётчики включаются только после согласия посетителя, а спрашивать согласие можно,
 * лишь когда есть опубликованная политика. Поэтому одно без другого на сайте не появляется.
 *
 * @package MarinaFinanceContent
 */

defined( 'ABSPATH' ) || exit;

const MARINA_POLICY_OPTION = 'marina_policy_page';

/** Страница политики, созданная плагином. Удалённая и лежащая в корзине не считается. */
function marina_policy_page() {
	$page = get_post( (int) get_option( MARINA_POLICY_OPTION ) );
	return $page && 'page' === $page->post_type && 'trash' !== $page->post_status ? $page : null;
}

/** Адрес опубликованной политики: своей или назначенной в «Настройки → Конфиденциальность». */
function marina_policy_url() {
	$page = marina_policy_page();
	if ( $page && 'publish' === $page->post_status ) {
		return (string) get_permalink( $page );
	}
	return get_privacy_policy_url();
}

/** Заполнен ли сервис: без названия его нельзя показать в политике, без кода нечего включать. */
function marina_service_ready( $service ) {
	return '' !== $service['name'] && preg_match( '/<(?:script|img|iframe)\b/i', $service['code'] );
}

/** Готовые сервисы. Пустой список, если спрашивать согласие ещё рано. */
function marina_services() {
	$services = marina_get( 'privacy.services' );
	return '' !== marina_policy_url() && is_array( $services ) ? array_values( array_filter( $services, 'marina_service_ready' ) ) : array();
}

/** Список сервисов для политики: меняется вместе с кодами. */
add_shortcode(
	'marina_services',
	static function () {
		$names = wp_list_pluck( marina_services(), 'name' );
		if ( ! $names ) {
			return '<p>Сейчас на сайте нет ни одного такого сервиса.</p>';
		}
		return '<ul class="policy-services"><li>' . implode( '</li><li>', array_map( 'esc_html', $names ) ) . '</li></ul>';
	}
);

/** Когда политику публикуют или снимают, ссылка в подвале меняется на всех страницах. */
add_action(
	'transition_post_status',
	static function ( $new, $old, $post ) {
		if ( $new !== $old && (int) get_option( MARINA_POLICY_OPTION ) === $post->ID ) {
			marina_purge_cache();
		}
	},
	10,
	3
);

/** Создаёт черновик политики с реквизитами и контактами из «Содержания сайта». */
function marina_create_policy() {
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'      => 'page',
				'post_status'    => 'draft',
				'post_title'     => 'Политика конфиденциальности',
				'post_name'      => 'privacy',
				'post_content'   => marina_policy_content(),
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		)
	);
	if ( $id ) {
		update_option( MARINA_POLICY_OPTION, $id );
	}
	return $id;
}

function marina_policy_content() {
	$contacts = marina_contacts();
	$owner    = preg_split( '/\.\s*(?=ОГРНИП)/u', marina_plain_spaces( marina_get( 'contact.legal' ) ) );
	$replace  = array(
		'{{owner}}' => '' !== $owner[0] ? $owner[0] : marina_get( 'general.name' ),
		'{{ogrn}}'  => isset( $owner[1] ) ? ', ' . rtrim( $owner[1], '.' ) : '',
		'{{host}}'  => wp_parse_url( home_url(), PHP_URL_HOST ),
		'{{email}}' => $contacts['email'],
		'{{phone}}' => str_replace( ' ', '~', $contacts['phone'] ),
		'{{tel}}'   => $contacts['phone_href'],
		'{{date}}'  => wp_date( 'j F Y' ),
	);
	return marina_nb( strtr( file_get_contents( __DIR__ . '/policy.html' ), array_map( 'esc_html', $replace ) ) );
}

<?php
/**
 * Хранение и чтение содержания. Тема пользуется только функциями marina_get() и marina_contacts().
 *
 * @package MarinaFinanceContent
 */

defined( 'ABSPATH' ) || exit;

const MARINA_NBSP = "\xC2\xA0";

/** Схема полей. Читается один раз за запрос. */
function marina_schema() {
	static $schema = null;
	if ( null === $schema ) {
		$schema = require __DIR__ . '/schema.php';
	}
	return $schema;
}

/** Пустое значение для типа поля. */
function marina_empty_value( $type ) {
	if ( 'image' === $type ) {
		return 0;
	}
	return in_array( $type, array( 'lines', 'rows' ), true ) ? array() : '';
}

/** Заменяет ~ на неразрывный пробел во всех строках, включая вложенные. */
function marina_nb( $value ) {
	if ( is_array( $value ) ) {
		return array_map( 'marina_nb', $value );
	}
	return is_string( $value ) ? str_replace( '~', MARINA_NBSP, $value ) : $value;
}

/** Исходное содержание: то, с чем сайт работает сразу после установки. */
function marina_defaults() {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( marina_schema() as $tab => $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$defaults[ $tab ][ $key ] = isset( $field['default'] ) ? marina_nb( $field['default'] ) : marina_empty_value( $field['type'] );
			}
		}
	}
	return $defaults;
}

/**
 * Всё содержание сайта: сохранённое поверх исходного.
 * Новые поля из обновлений плагина получают исходное значение сами.
 */
function marina_content() {
	$saved   = get_option( MARINA_CONTENT_OPTION, array() );
	$content = marina_defaults();
	if ( ! is_array( $saved ) ) {
		return $content;
	}
	foreach ( $content as $tab => $fields ) {
		foreach ( $fields as $key => $default ) {
			// Тип сверяем на случай, если в новой версии поле стало другим.
			if ( isset( $saved[ $tab ][ $key ] ) && is_array( $saved[ $tab ][ $key ] ) === is_array( $default ) ) {
				$content[ $tab ][ $key ] = $saved[ $tab ][ $key ];
			}
		}
	}
	return $content;
}

/**
 * Значение поля по адресу «раздел.поле», например marina_get( 'cover.motto' ).
 * Неизвестный адрес даёт пустую строку.
 */
function marina_get( $path ) {
	$parts   = explode( '.', $path, 2 );
	$content = marina_content();
	return isset( $parts[1], $content[ $parts[0] ][ $parts[1] ] ) ? $content[ $parts[0] ][ $parts[1] ] : '';
}

/** Цифры номера в международном виде: 8 961… превращается в 7 961… */
function marina_phone_digits( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 11 === strlen( $digits ) && '8' === $digits[0] && 0 !== strpos( ltrim( $phone ), '+' ) ) {
		$digits = '7' . substr( $digits, 1 );
	} elseif ( 10 === strlen( $digits ) && '9' === $digits[0] ) {
		$digits = '7' . $digits;
	}
	return $digits;
}

/** Контакты готовыми ссылками. Незаполненный контакт приходит пустой строкой. */
function marina_contacts() {
	$phone    = marina_get( 'contact.phone' );
	$whatsapp = marina_get( 'contact.whatsapp' );
	$whatsapp = marina_phone_digits( '' !== $whatsapp ? $whatsapp : $phone );
	$telegram = marina_get( 'contact.telegram' );
	return array(
		'phone'          => $phone,
		'phone_href'     => '' !== $phone ? 'tel:+' . marina_phone_digits( $phone ) : '',
		'whatsapp'       => '' !== $whatsapp ? 'https://wa.me/' . $whatsapp : '',
		'telegram'       => '' !== $telegram ? 'https://t.me/' . $telegram : '',
		'telegram_label' => '' !== $telegram ? '@' . $telegram : '',
		'email'          => marina_get( 'contact.email' ),
	);
}

/** Сбрасывает кэш страниц популярных плагинов, чтобы правки сразу были видны на сайте. */
function marina_purge_cache() {
	do_action( 'litespeed_purge_all' );
	foreach ( array( 'rocket_clean_domain', 'wp_cache_clear_cache', 'w3tc_flush_all', 'wpfc_clear_all_cache', 'sg_cachepress_purge_cache' ) as $purge ) {
		if ( function_exists( $purge ) ) {
			$purge();
		}
	}
	do_action( 'marina_content_saved' );
}

/** Одинаковые пробелы для сравнения текстов. */
function marina_plain_spaces( $text ) {
	return str_replace( MARINA_NBSP, ' ', $text );
}

/** Исходные тексты по их виду с обычными пробелами. */
function marina_default_strings() {
	static $map = null;
	if ( null === $map ) {
		$map      = array();
		$defaults = marina_defaults();
		array_walk_recursive(
			$defaults,
			static function ( $text ) use ( &$map ) {
				if ( is_string( $text ) ) {
					$map[ marina_plain_spaces( $text ) ] = $text;
				}
			}
		);
	}
	return $map;
}

/**
 * Неразрывные пробелы: короткое слово не остаётся в конце строки, тире не начинает строку.
 * Текст, который не меняли, возвращается с исходной расстановкой.
 */
function marina_typo( $text ) {
	if ( '' === $text ) {
		return $text;
	}
	$plain = marina_plain_spaces( $text );
	$map   = marina_default_strings();
	if ( isset( $map[ $plain ] ) ) {
		return $map[ $plain ];
	}
	$short = 'а|без|в|во|для|до|за|и|из|к|ко|на|не|ни|но|о|об|от|по|под|при|с|со|у|я';
	$plain = preg_replace( '/(?<![\p{L}\p{N}-])(' . $short . ') (?=\S)/ui', '$1' . MARINA_NBSP, $plain );
	$plain = preg_replace( '/ (?=[—–] )/u', MARINA_NBSP, $plain );
	return $plain;
}

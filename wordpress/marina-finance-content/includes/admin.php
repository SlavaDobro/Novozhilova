<?php
/**
 * Экран «Содержание сайта»: вывод полей по схеме, проверка, сохранение, отмена.
 *
 * @package MarinaFinanceContent
 */

defined( 'ABSPATH' ) || exit;

/** Кто может править: редакторы и администраторы. */
function marina_capability() {
	return apply_filters( 'marina_capability', 'edit_pages' );
}

add_action(
	'admin_menu',
	static function () {
		$hook = add_menu_page( 'Содержание сайта', 'Содержание сайта', marina_capability(), 'marina-content', 'marina_render_page', 'dashicons-edit-page', 3 );
		add_action(
			'admin_enqueue_scripts',
			static function ( $current ) use ( $hook ) {
				if ( $current !== $hook ) {
					return;
				}
				wp_enqueue_media();
				wp_enqueue_style( 'marina-admin', plugins_url( 'assets/admin.css', MARINA_CONTENT_FILE ), array(), MARINA_CONTENT_VERSION );
				wp_enqueue_script( 'marina-admin', plugins_url( 'assets/admin.js', MARINA_CONTENT_FILE ), array( 'media-editor' ), MARINA_CONTENT_VERSION, true );
			}
		);
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( MARINA_CONTENT_FILE ),
	static function ( $links ) {
		array_unshift( $links, sprintf( '<a href="%s">Править содержание</a>', esc_url( marina_page_url() ) ) );
		return $links;
	}
);

function marina_page_url( $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => 'marina-content' ), $args ), admin_url( 'admin.php' ) );
}

/* ---------- Сохранение ---------- */

/**
 * Убирает теги. Одиночный знак «меньше» WordPress превращает в &lt;, а здесь он нужен как есть:
 * на сайте и в форме текст всё равно экранируется при выводе.
 */
function marina_clean( $value, $multiline = false ) {
	$value = $multiline ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	return str_replace( '&lt;', '<', $value );
}

/**
 * Приводит присланное значение к виду, в котором его можно хранить.
 *
 * @param array  $field    Описание поля из схемы.
 * @param mixed  $value    Присланное значение, уже без слешей.
 * @param mixed  $previous Что сохранено сейчас: остаётся, если новое не прошло проверку.
 * @param array  $errors   Сюда попадают сообщения для пользователя.
 * @return mixed
 */
function marina_sanitize_field( $field, $value, $previous, &$errors ) {
	$type = $field['type'];

	if ( 'rows' === $type ) {
		return marina_sanitize_rows( $field, is_array( $value ) ? $value : array(), $errors );
	}

	// Вместо строки мог прийти массив: такое значение отбрасываем.
	$value = is_scalar( $value ) ? (string) $value : '';

	switch ( $type ) {
		case 'image':
			$id = absint( $value );
			return $id && wp_attachment_is_image( $id ) ? $id : 0;

		case 'lines':
			$lines = array();
			foreach ( explode( "\n", marina_clean( $value, true ) ) as $line ) {
				$line = trim( $line );
				if ( '' !== $line ) {
					$lines[] = empty( $field['raw'] ) ? marina_typo( $line ) : $line;
				}
			}
			return $lines;

		case 'textarea':
			return marina_typo( trim( str_replace( array( "\r\n", "\r" ), "\n", marina_clean( $value, true ) ) ) );

		case 'email':
			$value = trim( $value );
			if ( '' === $value || is_email( $value ) ) {
				return sanitize_email( $value );
			}
			$errors[] = sprintf( '%s: введите адрес вида name@example.com. Пока оставлен прежний.', $field['label'] );
			return $previous;

		case 'telegram':
			$value = preg_replace( '~^(?:https?://)?(?:www\.)?(?:t|telegram)\.me/|^@~i', '', trim( $value ) );
			$value = rtrim( $value, '/' );
			if ( '' === $value || preg_match( '/^\w{4,32}$/', $value ) ) {
				return $value;
			}
			$errors[] = sprintf( '%s: введите имя вида @Mapina_finance, латинскими буквами. Пока оставлено прежнее.', $field['label'] );
			return $previous;

		case 'verify':
			$tags = marina_verify_tags( $value );
			if ( '' === $tags && '' !== trim( $value ) ) {
				$errors[] = sprintf( '%s: вставьте мета-тег целиком, вида <meta name="yandex-verification" content="…" />. Пока оставлено прежнее.', $field['label'] );
				return $previous;
			}
			return $tags;

		case 'code':
			return trim( str_replace( array( "\r\n", "\r" ), "\n", wp_check_invalid_utf8( $value ) ) );

		case 'phone':
			$value  = sanitize_text_field( $value );
			$length = strlen( preg_replace( '/\D+/', '', $value ) );
			if ( '' === $value || ( $length >= 10 && $length <= 15 ) ) {
				return $value;
			}
			$errors[] = sprintf( '%s: введите номер полностью, вместе с кодом, например +7 (961) 025-69-00. Пока оставлен прежний.', $field['label'] );
			return $previous;
	}

	$value = marina_clean( $value );
	if ( isset( $field['maxlength'] ) ) {
		$value = trim( mb_substr( $value, 0, $field['maxlength'] ) );
	}
	return marina_typo( $value );
}

/** Группы полей. Пустые группы пропадают, кроме тех, число которых задано дизайном. */
function marina_sanitize_rows( $field, $rows, &$errors ) {
	$fixed = ! empty( $field['fixed'] );
	$clean = array();

	if ( $fixed ) {
		$source = array();
		foreach ( array_keys( $field['items'] ) as $i ) {
			$source[] = isset( $rows[ $i ] ) ? $rows[ $i ] : array();
		}
	} else {
		$source = array_values( $rows );
	}

	foreach ( $source as $row ) {
		$row    = is_array( $row ) ? $row : array();
		$result = array();
		$filled = false;
		foreach ( $field['fields'] as $key => $sub ) {
			$result[ $key ] = marina_sanitize_field( $sub, isset( $row[ $key ] ) ? $row[ $key ] : '', marina_empty_value( $sub['type'] ), $errors );
			$filled         = $filled || ! empty( $result[ $key ] );
		}
		if ( $fixed || $filled ) {
			$clean[] = $result;
		}
	}

	return $fixed ? $clean : array_slice( $clean, 0, $field['max'] );
}

/** Всё содержание из отправленной формы. */
function marina_sanitize_content( $input, &$errors ) {
	$current = marina_content();
	$clean   = array();
	foreach ( marina_schema() as $tab => $section ) {
		foreach ( $section['fields'] as $key => $field ) {
			if ( isset( $field['cap'] ) && ! current_user_can( $field['cap'] ) ) {
				$clean[ $tab ][ $key ] = $current[ $tab ][ $key ];
				continue;
			}
			$value                 = isset( $input[ $tab ][ $key ] ) ? $input[ $tab ][ $key ] : '';
			$clean[ $tab ][ $key ] = marina_sanitize_field( $field, $value, $current[ $tab ][ $key ], $errors );
		}
	}
	// Код остаётся в форме, чтобы его можно было поправить, но на сайт такой сервис не попадёт.
	foreach ( $clean['privacy']['services'] as $i => $service ) {
		if ( ! marina_service_ready( $service ) ) {
			$errors[] = sprintf( 'Куки и политика, сервис %d: впишите название и вставьте код целиком, вместе с <script>. Пока он не работает.', $i + 1 );
		}
	}
	return $clean;
}

/** Права и защита от подделки запроса, общие для сохранения и отмены. */
function marina_check_request( $action ) {
	if ( ! current_user_can( marina_capability() ) ) {
		wp_die( 'У вашей учётной записи нет прав на правку сайта. Обратитесь к администратору.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( $action );
}

function marina_redirect( $status ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- проверено в marina_check_request().
	$tab = isset( $_POST['marina_tab'] ) ? sanitize_key( wp_unslash( $_POST['marina_tab'] ) ) : '';
	$url = marina_page_url( array( 'marina_status' => $status ) );
	wp_safe_redirect( array_key_exists( $tab, marina_schema() ) ? $url . '#marina-' . $tab : $url );
	exit;
}

add_action(
	'admin_post_marina_save',
	static function () {
		marina_check_request( 'marina_save' );

		// Метка стоит последней в форме. Если её нет, сервер обрезал запрос, и сохранять его нельзя: пропадут тексты.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( empty( $_POST['marina_end'] ) || empty( $_POST['marina'] ) || ! is_array( $_POST['marina'] ) ) {
			marina_redirect( 'truncated' );
		}

		$errors = array();
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- чистит marina_sanitize_content().
		$clean   = marina_sanitize_content( wp_unslash( $_POST['marina'] ), $errors );
		$current = marina_content();

		if ( $clean !== $current ) {
			update_option( MARINA_CONTENT_PREV, $current, false );
			update_option( MARINA_CONTENT_OPTION, $clean, true );
			marina_purge_cache();
		}
		if ( $errors ) {
			set_transient( 'marina_errors_' . get_current_user_id(), $errors, MINUTE_IN_SECONDS );
		}
		marina_redirect( $errors ? 'partial' : 'saved' );
	}
);

add_action(
	'admin_post_marina_undo',
	static function () {
		marina_check_request( 'marina_undo' );
		$previous = get_option( MARINA_CONTENT_PREV );
		if ( ! is_array( $previous ) ) {
			marina_redirect( 'no_undo' );
		}
		$current = marina_content();
		update_option( MARINA_CONTENT_OPTION, $previous, true );
		update_option( MARINA_CONTENT_PREV, $current, false );
		marina_purge_cache();
		marina_redirect( 'undone' );
	}
);

add_action(
	'admin_post_marina_policy',
	static function () {
		marina_check_request( 'marina_policy' );
		if ( ! current_user_can( 'publish_pages' ) ) {
			wp_die( 'У вашей учётной записи нет прав на создание страниц. Обратитесь к администратору.', '', array( 'response' => 403 ) );
		}
		// Вторая страница не нужна: повторное нажатие открывает уже созданную.
		$page = marina_policy_page();
		$id   = $page ? $page->ID : marina_create_policy();
		if ( ! $id ) {
			marina_redirect( 'no_policy' );
		}
		wp_safe_redirect( get_edit_post_link( $id, 'raw' ) );
		exit;
	}
);

/* ---------- Вывод ---------- */

function marina_render_notice() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- только выбор сообщения.
	$status = isset( $_GET['marina_status'] ) ? sanitize_key( wp_unslash( $_GET['marina_status'] ) ) : '';
	$texts  = array(
		'saved'     => array( 'success', 'Изменения сохранены.', 'Отменить сохранение' ),
		'partial'   => array( 'warning', 'Остальные изменения сохранены. Поправьте эти поля:', '' ),
		'undone'    => array( 'success', 'Вернулось содержание до последнего сохранения.', 'Вернуть отменённое' ),
		'no_undo'   => array( 'warning', 'Отменять нечего: сайт ещё не меняли.', '' ),
		'no_policy' => array( 'error', 'Не удалось создать страницу политики. Попробуйте ещё раз. Если не получится, создайте её в разделе «Страницы».', '' ),
		'truncated' => array( 'error', 'Не удалось сохранить: сервер принял форму не полностью. На сайте всё осталось как было. Попросите хостинг увеличить max_input_vars до 3000.', '' ),
	);
	if ( ! isset( $texts[ $status ] ) ) {
		return;
	}
	list( $kind, $text, $undo ) = $texts[ $status ];

	$errors = array();
	if ( 'partial' === $status ) {
		$key    = 'marina_errors_' . get_current_user_id();
		$errors = (array) get_transient( $key );
		delete_transient( $key );
	}

	printf( '<div class="notice notice-%s marina-notice" role="%s"><p>%s</p>', esc_attr( $kind ), 'success' === $kind ? 'status' : 'alert', esc_html( $text ) );
	if ( array_filter( $errors ) ) {
		echo '<ul>';
		foreach ( array_filter( $errors ) as $error ) {
			printf( '<li>%s</li>', esc_html( $error ) );
		}
		echo '</ul>';
	}
	if ( $undo && is_array( get_option( MARINA_CONTENT_PREV ) ) ) {
		printf( '<form method="post" action="%s"><input type="hidden" name="action" value="marina_undo"><input type="hidden" name="marina_tab" value="" data-marina-tab>', esc_url( admin_url( 'admin-post.php' ) ) );
		wp_nonce_field( 'marina_undo' );
		printf( '<button type="submit" class="button-link">%s</button></form>', esc_html( $undo ) );
	}
	echo '</div>';
}

function marina_render_page() {
	$schema  = marina_schema();
	$content = marina_content();
	?>
	<div class="wrap marina">
		<h1>Содержание сайта</h1>
		<p class="marina-intro">Тексты, фото и контакты главной страницы. <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Открыть сайт<span class="screen-reader-text"> (в новой вкладке)</span></a></p>
		<hr class="wp-header-end">
		<?php marina_render_notice(); ?>
		<?php if ( 'marina-finance' !== get_template() ) : ?>
			<div class="notice notice-warning"><p>Тема «Марина Finance» не включена, поэтому посетители не видят эти тексты. <a href="<?php echo esc_url( admin_url( 'themes.php' ) ); ?>">Выбрать тему</a></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="marina-form">
			<input type="hidden" name="action" value="marina_save">
			<input type="hidden" name="marina_tab" value="" data-marina-tab>
			<?php wp_nonce_field( 'marina_save' ); ?>

			<nav class="marina-nav" aria-label="Разделы сайта">
				<ul>
					<?php foreach ( $schema as $tab => $section ) : ?>
						<li><a href="#marina-<?php echo esc_attr( $tab ); ?>"><?php echo esc_html( $section['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="marina-panels">
				<?php foreach ( $schema as $tab => $section ) : ?>
					<section class="marina-panel" id="marina-<?php echo esc_attr( $tab ); ?>" aria-labelledby="marina-head-<?php echo esc_attr( $tab ); ?>">
						<h2 id="marina-head-<?php echo esc_attr( $tab ); ?>" tabindex="-1"><?php echo esc_html( $section['title'] ); ?></h2>
						<?php if ( ! empty( $section['intro'] ) ) : ?>
							<p class="marina-help"><?php echo esc_html( $section['intro'] ); ?></p>
						<?php endif; ?>
						<?php
						if ( 'privacy' === $tab ) {
							marina_render_policy();
						}
						foreach ( $section['fields'] as $key => $field ) {
							marina_render_field( $field, "marina[$tab][$key]", "marina-$tab-$key", $content[ $tab ][ $key ], "$tab.$key" );
						}
						?>
					</section>
				<?php endforeach; ?>
			</div>

			<div class="marina-save">
				<button type="submit" class="button button-primary button-large">Сохранить изменения</button>
				<span class="marina-dirty" role="status"></span>
			</div>
			<input type="hidden" name="marina_end" value="1">
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="marina-policy-form">
			<input type="hidden" name="action" value="marina_policy">
			<input type="hidden" name="marina_tab" value="privacy">
			<?php wp_nonce_field( 'marina_policy' ); ?>
		</form>
	</div>
	<?php
}

/** Что сейчас с политикой и что делать дальше. */
function marina_render_policy() {
	$page = marina_policy_page();
	$url  = marina_policy_url();
	echo '<div class="marina-policy">';
	if ( '' !== $url ) {
		printf( '<p><strong>Политика опубликована.</strong> Ссылка на неё стоит в подвале сайта. <a href="%s" target="_blank" rel="noopener">Открыть политику<span class="screen-reader-text"> (в новой вкладке)</span></a></p>', esc_url( $url ) );
		if ( $page && current_user_can( 'edit_post', $page->ID ) ) {
			printf( '<p><a href="%s">Изменить текст политики</a></p>', esc_url( get_edit_post_link( $page->ID, 'raw' ) ) );
		}
	} elseif ( $page ) {
		echo '<p><strong>Черновик политики готов, посетители его не видят.</strong> Проверьте в нём сроки хранения, способы защиты и список тех, кому передаются данные, затем нажмите «Опубликовать».</p>';
		echo '<p>Пока политика не опубликована, уведомление о куки не появится и счётчики не включатся.</p>';
		if ( current_user_can( 'edit_post', $page->ID ) ) {
			printf( '<p><a class="button" href="%s">Проверить черновик</a></p>', esc_url( get_edit_post_link( $page->ID, 'raw' ) ) );
		}
	} else {
		echo '<p><strong>Политики пока нет.</strong> Сайт подготовит черновик с реквизитами и контактами из раздела «Контакты». Без опубликованной политики уведомление о куки не появится и счётчики не включатся.</p>';
		echo '<p><button type="submit" class="button" form="marina-policy-form">Создать черновик политики</button></p>';
	}
	echo '</div>';
}

/**
 * Одно поле с подписью.
 *
 * @param array  $field Описание из схемы.
 * @param string $name  Имя для формы.
 * @param string $id    Идентификатор для подписи.
 * @param mixed  $value Текущее значение.
 * @param string $path  Адрес «раздел.поле».
 */
function marina_render_field( $field, $name, $id, $value, $path ) {
	if ( isset( $field['cap'] ) && ! current_user_can( $field['cap'] ) ) {
		printf( '<div class="marina-field"><h3>%s</h3><p class="marina-help">Менять этот список может только администратор.</p></div>', esc_html( $field['label'] ) );
		return;
	}
	if ( 'rows' === $field['type'] ) {
		marina_render_rows( $field, $name, $id, (array) $value, $path );
		return;
	}

	$help        = isset( $field['help'] ) ? $field['help'] : '';
	$described   = $help ? sprintf( ' aria-describedby="%s-help"', esc_attr( $id ) ) : '';
	$placeholder = isset( $field['placeholder'] ) ? sprintf( ' placeholder="%s"', esc_attr( $field['placeholder'] ) ) : '';
	$maxlength   = isset( $field['maxlength'] ) ? sprintf( ' maxlength="%d"', $field['maxlength'] ) : '';
	$common      = sprintf( 'id="%s" name="%s"%s%s%s', esc_attr( $id ), esc_attr( $name ), $described, $placeholder, $maxlength );

	echo '<div class="marina-field">';
	if ( 'image' === $field['type'] ) {
		marina_render_image( $field, $name, $id, (int) $value, $path, $described );
	} else {
		printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $common собран из экранированных частей.
		if ( 'code' === $field['type'] || 'verify' === $field['type'] ) {
			printf( '<textarea %s rows="%d" class="code" spellcheck="false" autocomplete="off"%s>%s</textarea>', $common, 'code' === $field['type'] ? 6 : 3, 'code' === $field['type'] ? ' data-marina-code' : '', esc_textarea( $value ) );
		} elseif ( 'textarea' === $field['type'] || 'lines' === $field['type'] ) {
			$text = is_array( $value ) ? implode( "\n", $value ) : $value;
			$rows = 'lines' === $field['type'] ? count( (array) $value ) + 1 : (int) ceil( strlen( $text ) / 150 ) + 1;
			printf( '<textarea %s rows="%d">%s</textarea>', $common, min( 14, max( 2, $rows ) ), esc_textarea( $text ) );
		} else {
			$types = array(
				'email' => 'email',
				'phone' => 'tel',
			);
			$kind  = isset( $types[ $field['type'] ] ) ? $types[ $field['type'] ] : 'text';
			printf( '<input type="%s" %s value="%s">', esc_attr( $kind ), $common, esc_attr( 'telegram' === $field['type'] && '' !== $value ? '@' . $value : $value ) );
		}
		// phpcs:enable
	}
	if ( $help ) {
		printf( '<p class="marina-help" id="%s-help">%s</p>', esc_attr( $id ), esc_html( $help ) );
	}
	echo '</div>';
}

function marina_render_image( $field, $name, $id, $value, $path, $described ) {
	$default = apply_filters( 'marina_default_image_url', '', $path );
	$url     = $value ? wp_get_attachment_image_url( $value, 'medium' ) : '';
	?>
	<div class="marina-image" role="group" aria-labelledby="<?php echo esc_attr( $id ); ?>-label"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- экранировано выше. ?> data-default="<?php echo esc_url( $default ); ?>">
		<span class="marina-label" id="<?php echo esc_attr( $id ); ?>-label"><?php echo esc_html( $field['label'] ); ?></span>
		<img src="<?php echo esc_url( $url ? $url : $default ); ?>" alt="Выбранное фото"<?php echo $url || $default ? '' : ' hidden'; ?>>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $url ? $value : 0 ); ?>">
		<span class="marina-image-actions">
			<button type="button" class="button" data-pick>Выбрать фото</button>
			<button type="button" class="button-link" data-reset<?php echo $url ? '' : ' hidden'; ?>>Вернуть исходное фото</button>
		</span>
	</div>
	<?php
}

function marina_render_rows( $field, $name, $id, $rows, $path ) {
	$fixed = ! empty( $field['fixed'] );
	printf( '<div class="marina-rows" role="group" aria-labelledby="%s-label" data-max="%d" data-next="%d">', esc_attr( $id ), $fixed ? 0 : (int) $field['max'], count( $rows ) );
	printf( '<h3 id="%s-label">%s</h3>', esc_attr( $id ), esc_html( $field['label'] ) );
	if ( ! empty( $field['help'] ) ) {
		printf( '<p class="marina-help">%s</p>', esc_html( $field['help'] ) );
	}
	echo '<div class="marina-list">';
	foreach ( $rows as $i => $row ) {
		marina_render_row( $field, $name, $id, $i, $row, $path );
	}
	echo '</div>';
	if ( ! $fixed ) {
		if ( ! empty( $field['empty'] ) ) {
			printf( '<p class="marina-empty"%s>%s</p>', $rows ? ' hidden' : '', esc_html( $field['empty'] ) );
		}
		printf( '<button type="button" class="button" data-add>%s</button>', esc_html( $field['add'] ) );
		printf( '<p class="marina-help marina-full" role="status" data-limit="%s"></p>', esc_attr( sprintf( 'Больше %d не поместится. Чтобы добавить ещё, удалите лишнее.', $field['max'] ) ) );
		echo '<template>';
		marina_render_row( $field, $name, $id, '__i__', array(), $path );
		echo '</template>';
	}
	echo '</div>';
}

function marina_render_row( $field, $name, $id, $i, $row, $path ) {
	$fixed = ! empty( $field['fixed'] );
	$title = $fixed ? $field['items'][ $i ] : $field['item'];
	$subs  = $field['fields'];
	echo '<fieldset class="marina-row">';
	printf( '<legend%s>%s</legend>', $fixed ? '' : sprintf( ' data-title="%s"', esc_attr( $title ) ), esc_html( $fixed || ! is_int( $i ) ? $title : $title . ' ' . ( $i + 1 ) ) );
	if ( ! $fixed ) {
		echo '<div class="marina-row-actions">'
			. '<button type="button" class="button-link" data-up>Выше</button>'
			. '<button type="button" class="button-link" data-down>Ниже</button>'
			. '<button type="button" class="button-link marina-delete" data-remove>Удалить</button>'
			. '</div>';
	}
	foreach ( $subs as $key => $sub ) {
		$value = isset( $row[ $key ] ) ? $row[ $key ] : marina_empty_value( $sub['type'] );
		marina_render_field( $sub, "{$name}[$i][$key]", "$id-$i-$key", $value, "$path.$i.$key" );
	}
	echo '</fieldset>';
}

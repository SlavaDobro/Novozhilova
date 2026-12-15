<?php
/**
 * Plugin Name:       Марина Finance: содержание сайта
 * Description:       Тексты, фото, контакты, вопросы, кейсы и отзывы сайта «Марина Finance». Всё правится в разделе «Содержание сайта». Внешний вид задаёт тема «Марина Finance».
 * Version:           1.2.0
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        false
 *
 * @package MarinaFinanceContent
 */

defined( 'ABSPATH' ) || exit;

define( 'MARINA_CONTENT_VERSION', '1.2.0' );
define( 'MARINA_CONTENT_FILE', __FILE__ );
define( 'MARINA_CONTENT_OPTION', 'marina_content' );
define( 'MARINA_CONTENT_PREV', 'marina_content_prev' );

require_once __DIR__ . '/includes/content.php';
require_once __DIR__ . '/includes/privacy.php';
require_once __DIR__ . '/includes/seo.php';

if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin.php';
}

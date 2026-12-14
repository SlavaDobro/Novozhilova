<?php
/**
 * Начало страницы, шапка и меню.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_front = is_front_page();
$marina_nav   = marina_nav_items();
$marina_links = marina_links();
$marina_name  = marina_t( 'general.name' );
$marina_write = marina_t( 'general.write' );
// Без подписи кнопка меню осталась бы безымянной, поэтому есть запасные слова.
$marina_open  = marina_t( 'general.menu_open' ) ?: 'Меню';
$marina_close = marina_t( 'general.menu_close' ) ?: 'Закрыть';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="skip">Перейти к содержанию</a>
<?php get_template_part( 'template-parts/cookies' ); ?>

<?php // Над обложкой шапка красная с подписью, на остальных страницах сразу белая с именем. ?>
<header class="bar<?php echo $marina_front ? '' : ' solid'; ?>">
	<div class="row wrap">
		<a href="<?php echo esc_url( $marina_front ? '#top' : home_url( '/' ) ); ?>" class="brand">
			<span class="brand-cover" aria-hidden="<?php echo $marina_front ? 'false' : 'true'; ?>"><?php marina_e( 'general.kicker' ); ?></span>
			<span class="brand-solid serif" aria-hidden="<?php echo $marina_front ? 'true' : 'false'; ?>"><?php echo esc_html( $marina_name ); ?></span>
		</a>

		<?php if ( $marina_nav ) : ?>
			<nav class="links" aria-label="Разделы">
				<?php foreach ( $marina_nav as $marina_item ) : ?>
					<a href="<?php echo esc_url( $marina_item['href'] ); ?>"><?php echo esc_html( $marina_item['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( '' !== $marina_write ) : ?>
			<a href="#contact" class="btn write <?php echo $marina_front ? 'btn-white' : 'btn-red'; ?>"><?php echo esc_html( $marina_write ); ?></a>
		<?php endif; ?>

		<?php if ( $marina_nav ) : ?>
			<button type="button" class="menu-btn" aria-expanded="false" aria-controls="menu" data-open="<?php echo esc_attr( $marina_open ); ?>" data-close="<?php echo esc_attr( $marina_close ); ?>">
				<span class="menu-label"><?php echo esc_html( $marina_open ); ?></span>
				<span class="menu-icon" aria-hidden="true"></span>
			</button>
		<?php endif; ?>
	</div>
</header>

<?php if ( $marina_nav ) : ?>
	<div id="menu" class="menu on-red" hidden>
		<nav class="wrap menu-inner" aria-label="Разделы">
			<?php foreach ( $marina_nav as $marina_item ) : ?>
				<a href="<?php echo esc_url( $marina_item['href'] ); ?>" class="serif"><?php echo esc_html( $marina_item['label'] ); ?></a>
			<?php endforeach; ?>
			<div class="menu-contacts">
				<?php if ( $marina_links['telegram'] ) : ?>
					<a href="<?php echo esc_url( $marina_links['telegram'] ); ?>" class="btn btn-white" rel="noopener" target="_blank">Telegram<?php marina_new_tab(); ?></a>
				<?php endif; ?>
				<?php if ( $marina_links['whatsapp'] ) : ?>
					<a href="<?php echo esc_url( $marina_links['whatsapp'] ); ?>" class="btn btn-outline-white" rel="noopener" target="_blank">WhatsApp<?php marina_new_tab(); ?></a>
				<?php endif; ?>
			</div>
		</nav>
	</div>
<?php endif; ?>

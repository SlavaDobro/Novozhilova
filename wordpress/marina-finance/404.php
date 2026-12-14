<?php
/**
 * Страница не найдена.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="entry">
	<div class="wrap">
		<h1 class="headline"><?php echo esc_html( marina_t( 'general.lost_title' ) ?: 'Такой страницы нет' ); ?></h1>
		<?php marina_tag( 'p', 'lead', marina_t( 'general.lost_text' ) ); ?>
		<p class="actions"><a class="btn btn-red" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( marina_t( 'general.lost_button' ) ?: 'Перейти на главную' ); ?></a></p>
	</div>
</main>
<?php
get_footer();

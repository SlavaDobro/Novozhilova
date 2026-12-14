<?php
/**
 * Главная страница: разделы журнала по порядку.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	if ( function_exists( 'marina_get' ) ) {
		foreach ( array( 'cover', 'reports', 'systems', 'directories', 'versions', 'brief', 'process', 'about', 'proof' ) as $marina_part ) {
			get_template_part( 'template-parts/' . $marina_part );
		}
	} else {
		// Без плагина показывать нечего: имя сайта вместо пустой страницы.
		?>
		<section id="top" class="entry"><div class="wrap"><h1 class="headline"><?php bloginfo( 'name' ); ?></h1></div></section>
		<?php
	}
	?>
</main>
<?php
get_footer();

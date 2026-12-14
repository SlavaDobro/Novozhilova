<?php
/**
 * Список записей: блог, рубрики, поиск.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

if ( is_search() ) {
	$marina_title = sprintf( 'Результаты поиска: %s', get_search_query( false ) );
} elseif ( is_archive() ) {
	$marina_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$marina_title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : 'Записи';
}

get_header();
?>
<main id="main" class="entry">
	<div class="wrap">
		<h1 class="headline"><?php echo esc_html( $marina_title ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<ul class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
						<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'prev_text' => 'Новее', 'next_text' => 'Старее' ) ); ?>
		<?php else : ?>
			<p class="lead"><?php echo is_search() ? 'Ничего не нашлось. Попробуйте другое слово.' : 'Здесь пока нет записей.'; ?></p>
			<p class="actions"><a class="btn btn-red" href="<?php echo esc_url( home_url( '/' ) ); ?>">Перейти на главную</a></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();

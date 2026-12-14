<?php
/**
 * Обложка.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

// Пробел внутри имени неразрывный: каждая буква стоит в своей ячейке.
$marina_letters = preg_split( '//u', str_replace( ' ', "\xC2\xA0", marina_t( 'general.name' ) ), -1, PREG_SPLIT_NO_EMPTY );
$marina_lines   = marina_list( 'cover.lines' );
$marina_targets = array( 'reports', 'directories', 'versions', 'brief' );

/** Печатает анонсы одной колонки. */
$marina_print_lines = static function ( $indexes ) use ( $marina_lines, $marina_targets ) {
	foreach ( $indexes as $i ) {
		if ( empty( $marina_lines[ $i ]['title'] ) ) {
			continue;
		}
		?>
		<a class="cl" href="#<?php echo esc_attr( $marina_targets[ $i ] ); ?>">
			<span class="cl-title serif"><?php echo esc_html( $marina_lines[ $i ]['title'] ); ?></span>
			<?php marina_tag( 'span', 'cl-text', $marina_lines[ $i ]['text'] ); ?>
		</a>
		<?php
	}
};
?>
<section id="top" class="cover on-red">
	<div class="wrap grid-cover">
		<?php // --mast: ширина имени в буквах, чтобы до подгонки скриптом размер был уже близким. ?>
		<h1 class="mast serif" style="--mast: <?php echo esc_attr( number_format( max( 1, count( $marina_letters ) ) * 0.593, 2, '.', '' ) ); ?>">
			<span class="sr-only"><?php echo esc_html( '' !== marina_t( 'cover.h1' ) ? marina_t( 'cover.h1' ) : marina_t( 'general.name' ) ); ?></span>
			<span class="word" aria-hidden="true"><?php
			foreach ( $marina_letters as $marina_i => $marina_letter ) {
				printf( '<span class="ch"><span style="--i: %d">%s</span></span>', (int) $marina_i, esc_html( $marina_letter ) );
			}
			?></span>
		</h1>

		<?php marina_tag( 'p', 'motto serif', marina_t( 'cover.motto' ) ); ?>

		<figure class="photo">
			<div class="frame">
				<?php marina_photo( 'cover', '(min-width: 900px) 34vw, 100vw', true ); ?>
			</div>
			<?php marina_tag( 'figcaption', 'caption', marina_t( 'cover.caption' ) ); ?>
		</figure>

		<div class="lines left">
			<?php $marina_print_lines( array( 0, 1 ) ); ?>
		</div>

		<div class="lines right">
			<?php $marina_print_lines( array( 2, 3 ) ); ?>
			<?php if ( '' !== marina_t( 'cover.cta' ) ) : ?>
				<a class="btn btn-white cta" href="#contact"><?php marina_e( 'cover.cta' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

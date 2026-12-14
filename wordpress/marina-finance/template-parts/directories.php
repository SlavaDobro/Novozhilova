<?php
/**
 * Справочники.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

// Заголовок делится на части вокруг слова, которое перечёркивается.
$marina_strike = marina_t( 'directories.strike' );
$marina_parts  = '' !== $marina_strike ? explode( $marina_strike, marina_t( 'directories.heading' ), 2 ) : array( marina_t( 'directories.heading' ) );
$marina_dupes  = marina_list( 'directories.ex_dupes' );
?>
<section id="directories" class="spread">
	<div class="wrap grid">
		<div class="main">
			<?php marina_tag( 'p', 'rubric', marina_t( 'directories.rubric' ) ); ?>
			<h2 class="quote serif" data-inview="0.5"><?php
			echo esc_html( $marina_parts[0] );
			if ( isset( $marina_parts[1] ) ) {
				printf( '<span class="strike">%s</span>%s', esc_html( $marina_strike ), esc_html( $marina_parts[1] ) );
			}
			?></h2>
			<div class="body"><?php marina_paragraphs( marina_t( 'directories.body' ) ); ?></div>

			<dl class="list">
				<?php foreach ( marina_list( 'directories.items' ) as $marina_item ) : ?>
					<div>
						<dt><?php echo esc_html( $marina_item['name'] ); ?></dt>
						<dd><?php echo esc_html( $marina_item['text'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>

		<div class="side">
			<figure class="photo">
				<?php marina_photo( 'directories', '(min-width: 900px) 30vw, 100vw' ); ?>
			</figure>

			<?php if ( $marina_dupes ) : ?>
				<div class="example" data-inview="0.6">
					<?php marina_tag( 'p', 'ex-title', marina_t( 'directories.ex_title' ) ); ?>
					<?php marina_tag( 'p', 'ex-label', marina_t( 'directories.ex_before' ) ); ?>
					<ul class="dupes">
						<?php foreach ( $marina_dupes as $marina_i => $marina_dupe ) : ?>
							<li style="--i: <?php echo (int) $marina_i; ?>"><del><?php echo esc_html( $marina_dupe ); ?></del></li>
						<?php endforeach; ?>
					</ul>
					<?php marina_tag( 'p', 'ex-label', marina_t( 'directories.ex_after' ) ); ?>
					<?php marina_tag( 'p', 'result serif', marina_t( 'directories.ex_result' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

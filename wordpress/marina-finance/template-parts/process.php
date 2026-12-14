<?php
/**
 * Как идёт работа: маршрут по шагам и что понадобится.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_steps  = marina_list( 'process.steps' );
$marina_needed = marina_list( 'process.needed' );
$marina_label  = marina_t( 'process.result_label' );
?>
<section id="process" class="process">
	<div class="wrap">
		<?php marina_tag( 'p', 'rubric', marina_t( 'process.rubric' ) ); ?>
		<?php marina_tag( 'h2', 'headline', marina_t( 'process.heading' ) ); ?>

		<?php if ( $marina_steps ) : ?>
			<ol class="route" data-inview="0.3" style="--steps: <?php echo count( $marina_steps ); ?>">
				<?php foreach ( $marina_steps as $marina_i => $marina_step ) : ?>
					<li class="stop<?php echo count( $marina_steps ) - 1 === $marina_i ? ' last' : ''; ?>" style="--i: <?php echo (int) $marina_i; ?>">
						<span class="node" aria-hidden="true"></span>
						<h3><?php echo esc_html( $marina_step['title'] ); ?></h3>
						<p class="text"><?php echo esc_html( $marina_step['text'] ); ?></p>
						<?php if ( '' !== $marina_step['result'] ) : ?>
							<p class="result"><?php marina_tag( 'span', 'result-label', $marina_label ); ?><?php echo esc_html( $marina_step['result'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>

		<?php if ( $marina_needed ) : ?>
			<div class="needed">
				<?php marina_tag( 'h3', 'needed-title serif', marina_t( 'process.needed_title' ) ); ?>
				<ul><?php marina_items( $marina_needed ); ?></ul>
			</div>
		<?php endif; ?>
	</div>
</section>

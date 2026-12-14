<?php
/**
 * Кейсы и отзывы. Раздел появляется, когда в плагине есть хотя бы один.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_cases   = marina_list( 'proof.cases' );
$marina_reviews = marina_list( 'proof.reviews' );
if ( ! $marina_cases && ! $marina_reviews ) {
	return;
}
?>
<section id="proof" class="proof">
	<div class="wrap">
		<?php marina_tag( 'p', 'rubric', marina_t( 'proof.rubric' ) ); ?>
		<?php marina_tag( 'h2', 'headline', marina_t( 'proof.heading' ) ); ?>

		<?php if ( $marina_cases ) : ?>
			<div class="cases">
				<?php foreach ( $marina_cases as $marina_case ) : ?>
					<article>
						<?php marina_tag( 'h3', 'serif', $marina_case['title'] ); ?>
						<?php marina_paragraphs( $marina_case['text'] ); ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $marina_reviews ) : ?>
			<div class="reviews">
				<?php foreach ( $marina_reviews as $marina_review ) : ?>
					<figure>
						<blockquote class="serif"><?php marina_paragraphs( $marina_review['text'] ); ?></blockquote>
						<figcaption>
							<?php if ( '' !== $marina_review['name'] ) : ?>
								<b><?php echo esc_html( $marina_review['name'] ); ?></b>
							<?php endif; ?>
							<?php if ( '' !== $marina_review['role'] ) : ?>
								<span><?php echo esc_html( $marina_review['role'] ); ?></span>
							<?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

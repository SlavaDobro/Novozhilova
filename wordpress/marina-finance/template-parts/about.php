<?php
/**
 * Вопросы и ответы, портрет, опыт и сертификаты.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_experience   = marina_t( 'about.experience' );
$marina_certificates = marina_list( 'about.certificates' );
$marina_pull         = marina_t( 'about.pull' );
$marina_qa           = marina_list( 'about.qa' );
// Цитата стоит после второго вопроса, а если он один, то после него.
$marina_pull_after = min( 1, count( $marina_qa ) - 1 );
?>
<section id="about" class="about on-brick">
	<div class="wrap grid">
		<div class="intro">
			<?php marina_tag( 'p', 'rubric', marina_t( 'about.rubric' ) ); ?>
			<?php marina_tag( 'h2', 'headline', marina_t( 'about.heading' ) ); ?>
			<?php marina_paragraphs( marina_t( 'about.lead' ), 'lead' ); ?>

			<?php if ( '' !== $marina_experience || $marina_certificates ) : ?>
				<dl class="facts">
					<?php if ( '' !== $marina_experience ) : ?>
						<div><dt><?php marina_e( 'about.experience_label' ); ?></dt><dd><?php echo esc_html( $marina_experience ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $marina_certificates ) : ?>
						<div><dt><?php marina_e( 'about.certificates_label' ); ?></dt><dd><?php echo esc_html( implode( ', ', $marina_certificates ) ); ?></dd></div>
					<?php endif; ?>
				</dl>
			<?php endif; ?>

			<figure class="portrait">
				<?php marina_photo( 'about', '(min-width: 900px) 36vw, 100vw' ); ?>
			</figure>
		</div>

		<div class="qa">
			<?php foreach ( $marina_qa as $marina_i => $marina_item ) : ?>
				<div class="pair">
					<h3 class="q serif"><?php echo esc_html( $marina_item['q'] ); ?></h3>
					<?php marina_paragraphs( $marina_item['a'], 'a' ); ?>
				</div>
				<?php if ( $marina_pull_after === $marina_i && '' !== $marina_pull ) : ?>
					<figure class="pull">
						<blockquote><p><?php echo esc_html( $marina_pull ); ?></p></blockquote>
					</figure>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

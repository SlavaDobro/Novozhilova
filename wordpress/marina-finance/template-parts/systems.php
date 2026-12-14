<?php
/**
 * Конфигурации 1С.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_checklist = marina_list( 'systems.checklist' );
?>
<section id="systems" class="systems on-brick">
	<div class="wrap">
		<?php marina_tag( 'p', 'rubric', marina_t( 'systems.rubric' ) ); ?>
		<?php marina_tag( 'h2', 'sr-only', marina_t( 'systems.heading' ) ); ?>

		<ul class="names">
			<?php foreach ( marina_list( 'systems.names' ) as $marina_item ) : ?>
				<li>
					<?php marina_tag( 'span', 'short serif', $marina_item['short'] ); ?>
					<?php marina_tag( 'span', 'full', $marina_item['full'] ); ?>
				</li>
			<?php endforeach; ?>
		</ul>

		<div class="row2">
			<p class="industry">
				<?php marina_tag( 'span', 'short serif', marina_t( 'systems.industry_short' ) ); ?>
				<?php marina_tag( 'span', 'full', marina_t( 'systems.industry_full' ) ); ?>
			</p>

			<?php if ( $marina_checklist ) : ?>
				<aside class="note" aria-label="<?php echo esc_attr( marina_t( 'systems.note_title' ) ); ?>">
					<?php marina_tag( 'p', 'note-title serif', marina_t( 'systems.note_title' ) ); ?>
					<ul class="checks"><?php marina_items( $marina_checklist ); ?></ul>
				</aside>
			<?php endif; ?>
		</div>

		<div class="body"><?php marina_paragraphs( marina_t( 'systems.body' ) ); ?></div>
	</div>
</section>

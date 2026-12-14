<?php
/**
 * ТЗ для программиста: текст, лист задания и переписка.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_inside = marina_list( 'brief.inside' );
$marina_chat   = array_filter(
	marina_list( 'brief.chat' ),
	static function ( $message ) {
		return '' !== $message['text'];
	}
);
?>
<section id="brief" class="brief on-red">
	<div class="wrap grid">
		<div class="main">
			<?php marina_tag( 'p', 'rubric', marina_t( 'brief.rubric' ) ); ?>
			<?php marina_tag( 'h2', 'headline', marina_t( 'brief.heading' ) ); ?>
			<?php marina_paragraphs( marina_t( 'brief.lead' ), 'lead' ); ?>

			<?php if ( $marina_inside ) : ?>
				<?php marina_tag( 'h3', 'sub', marina_t( 'brief.sub' ) ); ?>
				<ul class="inside"><?php marina_items( $marina_inside ); ?></ul>
			<?php endif; ?>

			<?php marina_paragraphs( marina_t( 'brief.after' ), 'after' ); ?>
			<?php marina_tag( 'p', 'price', marina_t( 'brief.price' ) ); ?>
		</div>

		<div class="side">
			<?php // Лист задания: не копия настоящего документа, а схема того, как он выглядит. ?>
			<figure class="doc" aria-hidden="true">
				<div class="page">
					<?php marina_tag( 'p', 'doc-title', marina_t( 'brief.doc_title' ) ); ?>
					<?php marina_tag( 'p', 'doc-sub', marina_t( 'brief.doc_sub' ) ); ?>
					<?php foreach ( marina_list( 'brief.doc_items' ) as $marina_item ) : ?>
						<?php marina_tag( 'p', 'doc-h', $marina_item['title'] ); ?>
						<?php marina_paragraphs( $marina_item['text'], 'doc-p' ); ?>
						<?php if ( $marina_item['table'] ) : ?>
							<div class="doc-table">
								<?php
								foreach ( $marina_item['table'] as $marina_row => $marina_line ) {
									$marina_cells = array_pad( array_map( 'trim', explode( '|', $marina_line, 3 ) ), 3, '' );
									foreach ( $marina_cells as $marina_col => $marina_cell ) {
										printf( '<span%s>%s</span>', $marina_row && $marina_col ? ' class="num"' : '', esc_html( $marina_cell ) );
									}
								}
								?>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</figure>

			<?php if ( $marina_chat ) : ?>
				<div class="chat" role="group" aria-label="Пример переписки с программистом">
					<?php foreach ( $marina_chat as $marina_i => $marina_message ) : ?>
						<div class="msg<?php echo 1 === $marina_i ? ' me' : ''; ?>">
							<p class="bubble"><span class="from"><?php echo esc_html( $marina_message['from'] ); ?></span><?php echo esc_html( $marina_message['text'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

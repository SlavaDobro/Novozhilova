<?php
/**
 * Версии отчётов: три листа с примерами.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

// Знак в начале строки листа задаёт её вид.
$marina_kinds = array(
	'#' => 'h',
	'-' => 's',
	'=' => 't',
	'!' => 'a',
);
?>
<section id="versions" class="versions on-brick">
	<div class="wrap">
		<div class="head">
			<?php marina_tag( 'p', 'rubric', marina_t( 'versions.rubric' ) ); ?>
			<?php marina_tag( 'h2', 'headline', marina_t( 'versions.heading' ) ); ?>
			<?php marina_paragraphs( marina_t( 'versions.lead' ), 'lead' ); ?>
		</div>

		<div class="sheets" data-inview="0.25">
			<?php foreach ( marina_list( 'versions.sheets' ) as $marina_i => $marina_sheet ) : ?>
				<figure class="item" style="--n: <?php echo (int) $marina_i; ?>">
					<figcaption>
						<?php marina_tag( 'span', 'who', $marina_sheet['who'] ); ?>
						<?php marina_tag( 'span', 'what', $marina_sheet['text'] ); ?>
					</figcaption>
					<?php // Лист-пример: цифры выдуманные, но остаток денег одинаковый в двух версиях. ?>
					<div class="sheet<?php echo 0 === $marina_i ? ' big' : ''; ?>" aria-hidden="true">
						<?php marina_tag( 'p', 'title', $marina_sheet['title'] ); ?>
						<?php
						foreach ( $marina_sheet['rows'] as $marina_j => $marina_row ) :
							$marina_kind = '';
							if ( isset( $marina_kinds[ $marina_row[0] ] ) ) {
								$marina_kind = $marina_kinds[ $marina_row[0] ];
								$marina_row  = substr( $marina_row, 1 );
							}
							$marina_cells = array_map( 'trim', explode( '|', $marina_row, 2 ) );
							?>
							<p class="row <?php echo esc_attr( $marina_kind ); ?>" style="--j: <?php echo (int) $marina_j; ?>">
								<span class="label"><?php echo esc_html( $marina_cells[0] ); ?></span>
								<span class="value num"><?php echo esc_html( isset( $marina_cells[1] ) ? $marina_cells[1] : '' ); ?></span>
							</p>
						<?php endforeach; ?>
					</div>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>

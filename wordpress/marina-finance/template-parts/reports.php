<?php
/**
 * Отчёты и содержание номера.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_toc     = array();
$marina_targets = array( 'systems', 'directories', 'versions', 'brief', 'process', 'about', 'contact' );
foreach ( marina_list( 'reports.toc' ) as $marina_i => $marina_item ) {
	if ( isset( $marina_targets[ $marina_i ] ) && '' !== $marina_item['label'] ) {
		$marina_toc[] = array( 'href' => '#' . $marina_targets[ $marina_i ], 'label' => $marina_item['label'] );
	}
}
?>
<section id="reports" class="reports">
	<div class="wrap">
		<div class="top">
			<div class="head">
				<?php marina_tag( 'p', 'rubric', marina_t( 'reports.rubric' ) ); ?>
				<?php marina_tag( 'h2', 'headline', marina_t( 'reports.heading' ) ); ?>
				<?php marina_paragraphs( marina_t( 'reports.lead' ), 'lead' ); ?>
			</div>

			<?php if ( $marina_toc ) : ?>
				<nav class="toc" aria-label="Содержание">
					<?php marina_tag( 'p', 'toc-title serif', marina_t( 'reports.toc_title' ) ); ?>
					<ol>
						<?php foreach ( $marina_toc as $marina_i => $marina_item ) : ?>
							<li>
								<a href="<?php echo esc_url( $marina_item['href'] ); ?>">
									<span class="t"><?php echo esc_html( $marina_item['label'] ); ?></span>
									<span class="dots" aria-hidden="true"></span>
									<span class="pg num"><?php echo esc_html( sprintf( '%02d', $marina_i + 3 ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>
		</div>

		<div class="cols">
			<?php foreach ( marina_list( 'reports.cards' ) as $marina_i => $marina_card ) : ?>
				<article class="col">
					<?php marina_tag( 'p', 'abbr serif', $marina_card['abbr'] ); ?>
					<svg class="fig" viewBox="0 0 200 84" aria-hidden="true">
						<?php if ( 0 === $marina_i ) : ?>
							<?php foreach ( array( 44, 30, 56, 12, 48, 60, 68 ) as $marina_j => $marina_h ) : ?>
								<rect x="<?php echo (int) ( $marina_j * 29 ); ?>" y="<?php echo (int) ( 80 - $marina_h ); ?>" width="22" height="<?php echo (int) $marina_h; ?>" rx="1.5" fill="var(--color-<?php echo 3 === $marina_j ? 'red' : 'ink'; ?>)"/>
							<?php endforeach; ?>
						<?php elseif ( 1 === $marina_i ) : ?>
							<rect x="0" y="4" width="22" height="76" rx="1.5" fill="var(--color-ink)"/>
							<rect x="29" y="4" width="22" height="34" rx="1.5" fill="#c9c3bd"/>
							<rect x="58" y="38" width="22" height="17" rx="1.5" fill="#c9c3bd"/>
							<rect x="87" y="55" width="22" height="5" rx="1.5" fill="#c9c3bd"/>
							<rect x="116" y="60" width="22" height="4" rx="1.5" fill="#c9c3bd"/>
							<rect x="145" y="64" width="22" height="4" rx="1.5" fill="#c9c3bd"/>
							<rect x="174" y="68" width="22" height="12" rx="1.5" fill="var(--color-red)"/>
						<?php else : ?>
							<rect x="20" y="6" width="70" height="20" rx="1.5" fill="var(--color-ink)"/>
							<rect x="20" y="28" width="70" height="26" rx="1.5" fill="#3b4256"/>
							<rect x="20" y="56" width="70" height="24" rx="1.5" fill="#6b7183"/>
							<rect x="110" y="6" width="70" height="38" rx="1.5" fill="#c9c3bd"/>
							<rect x="110" y="46" width="70" height="34" rx="1.5" fill="#dcd6d0"/>
							<line x1="6" x2="194" y1="3" y2="3" stroke="var(--color-red)" stroke-width="1.5" stroke-dasharray="4 3"/>
						<?php endif; ?>
						<line x1="0" x2="200" y1="80.5" y2="80.5" stroke="var(--color-ink)" stroke-opacity=".25"/>
					</svg>
					<?php marina_tag( 'h3', 'name', $marina_card['name'] ); ?>
					<?php marina_paragraphs( $marina_card['text'], 'text' ); ?>
					<?php if ( $marina_card['list'] ) : ?>
						<ul class="levels"><?php marina_items( $marina_card['list'] ); ?></ul>
					<?php endif; ?>
					<?php marina_tag( 'p', 'check', $marina_card['check'] ); ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
/**
 * Контакты, купон и подвал. Показываются на всех страницах.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_links = marina_links();
$marina_legal = marina_t( 'contact.legal' );
?>
<footer id="contact" class="contact on-red">
	<div class="wrap">
		<div class="top">
			<div class="left">
				<?php marina_tag( 'p', 'rubric', marina_t( 'contact.rubric' ) ); ?>
				<?php marina_tag( 'h2', 'title serif', marina_t( 'contact.heading' ) ); ?>
				<?php marina_paragraphs( marina_t( 'contact.lead' ), 'lead' ); ?>

				<div class="actions">
					<?php if ( $marina_links['telegram'] && '' !== marina_t( 'contact.btn_telegram' ) ) : ?>
						<a class="btn btn-white" href="<?php echo esc_url( $marina_links['telegram'] ); ?>" target="_blank" rel="noopener"><?php marina_e( 'contact.btn_telegram' ); ?><?php marina_new_tab(); ?></a>
					<?php endif; ?>
					<?php if ( $marina_links['whatsapp'] && '' !== marina_t( 'contact.btn_whatsapp' ) ) : ?>
						<a class="btn btn-outline-white" href="<?php echo esc_url( $marina_links['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php marina_e( 'contact.btn_whatsapp' ); ?><?php marina_new_tab(); ?></a>
					<?php endif; ?>
				</div>

				<?php if ( $marina_links['phone'] || $marina_links['email'] || $marina_links['telegram'] ) : ?>
					<dl class="direct">
						<?php if ( $marina_links['phone'] ) : ?>
							<div>
								<dt><?php marina_e( 'contact.phone_label' ); ?></dt>
								<dd><a href="<?php echo esc_url( $marina_links['phone_href'] ); ?>" class="num"><?php echo esc_html( $marina_links['phone'] ); ?></a></dd>
							</div>
						<?php endif; ?>
						<?php if ( $marina_links['email'] ) : ?>
							<div>
								<dt><?php marina_e( 'contact.email_label' ); ?></dt>
								<dd><a href="<?php echo esc_url( 'mailto:' . $marina_links['email'] ); ?>"><?php echo esc_html( $marina_links['email'] ); ?></a></dd>
							</div>
						<?php endif; ?>
						<?php if ( $marina_links['telegram'] ) : ?>
							<div>
								<dt><?php marina_e( 'contact.telegram_label' ); ?></dt>
								<dd><a href="<?php echo esc_url( $marina_links['telegram'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $marina_links['telegram_label'] ); ?><?php marina_new_tab(); ?></a></dd>
							</div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>
			</div>

			<?php get_template_part( 'template-parts/coupon' ); ?>
		</div>

		<div class="base">
			<span class="sign serif" aria-hidden="true"><?php marina_e( 'general.name' ); ?></span>
			<a class="credit" href="https://zerobounce.ru/" target="_blank" rel="noopener">
				<span class="words">Сайт<br>с&nbsp;нуля</span>
				<svg viewBox="0 0 346 148" aria-hidden="true" focusable="false">
					<path class="trace" d="M0 0h8v74H0zM0 78h8v36H0zM0 119h8v12H0zM0 136h8v12H0z" />
					<path d="M23 0h38v7L30 51h32v7H21.5v-7L52 7H23zM72 0h36v7H79.5v18.5H102V32H79.5v19H108v7H72zM195 90h6.5l29.5 41.5V90h8v58h-6.5L203 105.5V148h-8zM309 90h36v7h-28.5v18.5H339v6.5h-22.5v19H346v7h-37z" />
					<path class="line" d="M123 58V3.75h17.5a13.5 13.5 0 0 1 0 27H123M141.5 31 155 58M30 90v58M30 93.75h16.5a11.75 11.75 0 0 1 0 23.5H30M46.5 117.25h.75a13.5 13.5 0 0 1 0 27H30M142 90v36.75a17.5 17.5 0 0 0 35 0V90M297 101.5a25.2 25.2 0 1 0 0 35" />
					<ellipse class="line" cx="194.3" cy="29" rx="23.5" ry="25.25" />
					<ellipse class="line" cx="100" cy="119" rx="23.5" ry="25.25" />
				</svg>
				<span class="sr-only">Zero Bounce</span><?php marina_new_tab(); ?>
			</a>
			<div class="legal">
				<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ( '' !== $marina_legal ? $marina_legal : marina_t( 'general.name' ) ) ); ?></p>
				<?php if ( '' !== marina_policy_href() ) : ?>
					<p class="base-links">
						<?php marina_policy_link(); ?>
						<?php if ( marina_trackers() && '' !== marina_t( 'privacy.settings' ) ) : ?>
							<button type="button" data-cookies="open"><?php marina_e( 'privacy.settings' ); ?></button>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

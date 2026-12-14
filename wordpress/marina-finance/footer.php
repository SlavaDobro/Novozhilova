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
</footer>
<?php wp_footer(); ?>
</body>
</html>

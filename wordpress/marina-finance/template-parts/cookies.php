<?php
/**
 * Уведомление о куки: лист отчёта у нижнего края экрана.
 * Показывает его site.js, без скриптов ни уведомления, ни счётчиков нет.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

$marina_trackers = marina_trackers();
if ( ! $marina_trackers ) {
	return;
}
?>
<section id="cookies" class="cookies" aria-labelledby="cookies-title" tabindex="-1" hidden
	data-set="<?php echo esc_attr( substr( md5( implode( '|', wp_list_pluck( $marina_trackers, 'name' ) ) ), 0, 8 ) ); ?>"
	data-codes="<?php echo esc_attr( wp_json_encode( wp_list_pluck( $marina_trackers, 'code' ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) ); ?>"
	data-on="<?php marina_attr( 'privacy.on' ); ?>"
	data-off="<?php marina_attr( 'privacy.off' ); ?>">
	<div class="wrap ck-grid">
		<div class="ck-about">
			<h2 id="cookies-title" class="ck-title serif"><?php echo esc_html( marina_t( 'privacy.heading' ) ?: 'Куки' ); ?></h2>
			<?php marina_paragraphs( marina_t( 'privacy.text' ), 'ck-text' ); ?>
			<?php marina_policy_link(); ?>
		</div>

		<div class="ck-sheet">
			<dl>
				<div class="ck-row">
					<dt><?php marina_e( 'privacy.row_site' ); ?></dt>
					<dd><?php marina_e( 'privacy.row_site_v' ); ?></dd>
				</div>
				<div class="ck-row">
					<dt><?php marina_e( 'privacy.row_services' ); ?></dt>
					<dd class="ck-state"><?php marina_e( 'privacy.wait' ); ?></dd>
				</div>
				<div class="ck-row ck-total">
					<dt><?php marina_e( 'privacy.total' ); ?></dt>
					<dd class="ck-count num">0</dd>
				</div>
			</dl>
			<?php marina_tag( 'span', 'ck-stamp serif', marina_t( 'privacy.stamp' ) ); ?>
		</div>

		<div class="ck-actions">
			<button type="button" class="btn btn-red" data-cookies="yes"><?php echo esc_html( marina_t( 'privacy.yes' ) ?: 'Разрешить' ); ?></button>
			<button type="button" class="btn ck-no" data-cookies="no"><?php echo esc_html( marina_t( 'privacy.no' ) ?: 'Отказаться' ); ?></button>
		</div>
	</div>
	<p class="sr-only" role="status"></p>
</section>

<?php
/**
 * Купон: посетитель отмечает варианты и получает готовое сообщение.
 * Ничего не отправляется и не хранится на сервере.
 *
 * @package MarinaFinance
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'marina_get' ) ) {
	return;
}

$marina_links    = marina_links();
$marina_greeting = marina_t( 'contact.greeting' );
$marina_default  = marina_t( 'contact.needs_empty' );
$marina_message  = trim( $marina_greeting . ' ' . $marina_default );

/** Печатает группу вариантов. */
$marina_choices = static function ( $legend, $items, $type ) {
	if ( ! $items ) {
		return;
	}
	?>
	<fieldset>
		<legend><?php echo esc_html( $legend ); ?></legend>
		<div class="chips">
			<?php foreach ( $items as $item ) : ?>
				<label class="chip<?php echo 'radio' === $type ? ' radio' : ''; ?>">
					<input type="<?php echo esc_attr( $type ); ?>" name="coupon-<?php echo esc_attr( $type ); ?>" data-phrase="<?php echo esc_attr( '' !== $item['phrase'] ? $item['phrase'] : $item['label'] ); ?>" autocomplete="off">
					<span class="mark" aria-hidden="true"></span><?php echo esc_html( $item['label'] ); ?>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<?php
};
?>
<div class="coupon" data-greeting="<?php echo esc_attr( $marina_greeting ); ?>" data-empty="<?php echo esc_attr( $marina_default ); ?>" data-intro="<?php marina_attr( 'contact.needs_intro' ); ?>" data-ok="<?php marina_attr( 'contact.copy_ok' ); ?>" data-fail="<?php marina_attr( 'contact.copy_fail' ); ?>">
	<?php marina_tag( 'h3', 'c-title serif', marina_t( 'contact.coupon_h' ) ); ?>
	<?php marina_tag( 'p', 'c-sub', marina_t( 'contact.coupon_sub' ) ); ?>

	<?php $marina_choices( marina_t( 'contact.configs_h' ), marina_list( 'contact.configs' ), 'radio' ); ?>
	<?php $marina_choices( marina_t( 'contact.needs_h' ), marina_list( 'contact.needs' ), 'checkbox' ); ?>

	<p class="p-label" id="coupon-text-label"><?php marina_e( 'contact.preview_label' ); ?></p>
	<p class="preview" aria-labelledby="coupon-text-label"><?php echo esc_html( $marina_message ); ?></p>

	<div class="c-actions">
		<?php if ( $marina_links['whatsapp'] && '' !== marina_t( 'contact.coupon_send' ) ) : ?>
			<a class="btn btn-red" href="<?php echo esc_url( $marina_links['whatsapp'] . '?text=' . rawurlencode( $marina_message ) ); ?>" data-wa="<?php echo esc_url( $marina_links['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php marina_e( 'contact.coupon_send' ); ?><?php marina_new_tab(); ?></a>
		<?php endif; ?>
		<?php if ( '' !== marina_t( 'contact.coupon_copy' ) ) : ?>
			<button type="button" class="btn c-copy"><?php marina_e( 'contact.coupon_copy' ); ?></button>
		<?php endif; ?>
	</div>
	<p class="status" role="status"></p>
</div>

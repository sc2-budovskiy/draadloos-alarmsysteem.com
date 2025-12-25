<?php
/**
 * Review order table
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/review-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     5.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="woocommerce-checkout-review-order-table shop_table">
    <div class="shipping-payment-block">
		<div class="old-col-lg-8 old-col-sm-6">
            <div class="row">
				<div class="col-xl-6">
					<div class="title"><span class="number">2. </span><?php echo _e("Shipping method", "ajaxsystems"); ?></div>
					<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>

						<?php do_action( 'woocommerce_review_order_before_shipping' ); ?>

						<?php wc_cart_totals_shipping_html(); ?>

						<?php do_action( 'woocommerce_review_order_after_shipping' ); ?>

					<?php endif; ?>
				</div>
				<div class="col-xl-6">
					<div class="title"><span class="number">3. </span><?php echo _e("Payment method", "ajaxsystems"); ?></div>
					<?php
					do_action( 'custom_woocommerce_payment' );
					?>
				</div>
			</div>
			<?php
	        $showVac = carbon_get_theme_option( 'show_vac' );
			$vacMessage = carbon_get_theme_option( 'vac_message' );
	        if($showVac && $vacMessage) {
		        ?>
                <div class="vac-message">
			        <?php echo esc_attr($vacMessage); ?>
                </div>
		        <?php
	        }
			?>
		</div>
	</div>

	<div class="clear"></div>
	<div class="row no-padding">
		<div class="col-xl-12"><div class="dividerGray"></div></div>
		<div class="col-xl-12 titleSm titleOrder"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></div>

		<div class="col-lg-3 col-md-5 orderDetail">
			<div><span class="parameter"><?php echo _e("Subtotal", "ajaxsystems"); ?></span><span class="value"><?php if(WC()->cart->get_cart_discount_total()) { echo wc_price(WC()->cart->total - WC()->cart->get_taxes_total()); } else { echo wc_price( WC()->cart->get_subtotal() ); } ?></span></div>
			<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
				<?php
					$packages = WC()->shipping->get_packages();
					foreach ( $packages as $i => $package ) {
						$chosen_method     = isset( WC()->session->chosen_shipping_methods[ $i ] ) ? WC()->session->chosen_shipping_methods[ $i ] : '';
						$available_methods = $package["rates"];
						?>
							<?php foreach ( $available_methods as $method ) : ?>
								<?php
									if ( $method->id == $chosen_method ) {
										if ( WC()->cart->tax_display_cart == 'excl' ) {
											$price = wc_price( $method->cost );
										} else {
											$price = wc_price( $method->cost + $method->get_shipping_tax() );
										}
										?>
										<div><span class="parameter"><?php echo $method->get_label(); ?></span><span class="value"><?= $price ?></span></div>
										<?php
									}
								?>
							<?php endforeach; ?>
						<?php
					}
				?>
			<?php endif; ?>
			<?php if ( wc_tax_enabled()/* && 'excl' === WC()->cart->tax_display_cart*/ ) : ?>
				<?php if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) : ?>
					<?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : ?>		
						<div><span class="parameter"><?php echo esc_html( $tax->label ); ?></span><span class="value"><?php echo wp_kses_post( $tax->formatted_amount ); ?></span></div>
					<?php endforeach; ?>
				<?php else : ?>
					<div><span class="parameter"><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></span><span class="value"><?php wc_cart_totals_taxes_total_html(); ?></span></div>
				<?php endif; ?>
			<?php endif; ?>
			<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
				<div><span class="parameter"><?php echo esc_html( $fee->name ); ?></span><span class="value"><?php wc_cart_totals_fee_html( $fee ); ?></span></div>
			<?php endforeach;?>
			<div class="d-lg-none">
				<?php if(WC()->cart->get_coupons()) { ?>
					<div class="parameter"><?php echo _e("Total", "ajaxsystems"); ?></div>
					<div class="totalPrice discount"><?php echo wc_price(WC()->cart->subtotal); ?></div>
					<div class="parameter"><?php echo _e("Korting", "ajaxsystems"); ?></div>
					<div class="totalPrice discount"><?php echo wc_price(WC()->cart->total - WC()->cart->subtotal); ?> [<a class="remove-coupon" href="?delete_coupon=1">&times;</a>]</div>
				<?php } ?>
				<div class="parameter"><?php if(WC()->cart->get_coupons()) { echo _e("Totaalbedrag", "ajaxsystems"); } else { echo _e("Total", "ajaxsystems"); } ?></div>
				<div class="totalPrice"><?php echo WC()->cart->get_total(); ?></div>
			</div>
		</div>
		<div class="col-lg-2 orderTotal d-none d-lg-block">
			<?php if(WC()->cart->get_coupons()) { ?>
				<div class="parameter"><?php echo _e("Total", "ajaxsystems"); ?></div>
				<div class="totalPrice discount"><?php echo wc_price(WC()->cart->subtotal); ?></div>
				<div class="parameter"><?php echo _e("Korting", "ajaxsystems"); ?></div>
				<div class="totalPrice discount"><?php echo wc_price(WC()->cart->total - WC()->cart->subtotal); ?> [<a class="remove-coupon" href="?delete_coupon=1">&times;</a>]</div>
			<?php } ?>
			<div class="parameter"><?php if(WC()->cart->get_coupons()) { echo _e("Totaalbedrag", "ajaxsystems"); } else { echo _e("Total", "ajaxsystems"); } ?></div>
			<div class="totalPrice"><?php echo WC()->cart->get_total(); ?></div>
		</div>
		
		<div class="col-lg-7 col-md-7">
			<?php do_action( 'woocommerce_before_order_notes', $checkout ); ?>

				<?php if ( apply_filters( 'woocommerce_enable_order_notes_field', get_option( 'woocommerce_enable_order_comments', 'yes' ) === 'yes' ) ) : ?>
					<div class="form-group order-comments-col">
						<textarea name="order_comments" rows="3" class="form-control input-text" id="order_comments" placeholder="<?php echo _e("Place for comments", "ajaxsystems"); ?>"><?=$checkout->get_value( "order_comments" )?></textarea>
					</div>
				<?php endif; ?>

			<?php do_action( 'woocommerce_after_order_notes', $checkout ); ?>
			<div class="order-submit-col place-order">
				<noscript>
					<?php _e( 'Since your browser does not support JavaScript, or it is disabled, please ensure you click the <em>Update Totals</em> button before placing your order. You may be charged more than the amount stated above if you fail to do so.', 'woocommerce' ); ?>
					<br/><input type="submit" class="button alt" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e( 'Update totals', 'woocommerce' ); ?>" />
				</noscript>
				<?php do_action( 'woocommerce_review_order_before_submit' ); ?>

				<?php echo apply_filters( 'woocommerce_order_button_html', '<input style="display:none;" type="submit" class="button alt" name="woocommerce_checkout_place_order" id="place_order" value="Bevestig bestelling" data-value="Bevestig bestelling" />' ); ?>

				<?php do_action( 'woocommerce_review_order_after_submit' ); ?>

				<?php wp_nonce_field( 'woocommerce-process_checkout' ); ?>
						
				<div class="orderSubmitWrapper">
					<input class="btn btnBlack" type="submit" onclick="$('#place_order').click(); return false;" value="<?php _e("Confirm order", "ajaxsystems"); ?>" />
				</div>
                <div class="orderClearWrapper">
                    <span id="empty_cart" class="btn"><?php _e("Winkelwagen legen", "ajaxsystems"); ?></span>
                </div>
				
				<div class="orderCheckboxWrapper">
					<?php wc_get_template( 'checkout/terms.php' ); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
/**
 * Checkout shipping information form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-shipping.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @author  WooThemes
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

?>
<div class="woocommerce-shipping-fields">
	<?php if ( true === WC()->cart->needs_shipping_address() ) : ?>

		<?php
			if ( empty( $_POST ) ) {

				$ship_to_different_address = get_option( 'woocommerce_ship_to_destination' ) === 'shipping' ? 1 : 0;
				$ship_to_different_address = apply_filters( 'woocommerce_ship_to_different_address_checked', $ship_to_different_address );

			} else {

				$ship_to_different_address = $checkout->get_value( 'ship_to_different_address' );

			}
		?>

		<div class="form-group customCheckboxWrapper">
			<label for="payment_address_shipping_address" class="customCheckboxSquare"><?php echo _e("My billing and delivery address are the same.", "ajaxsystems"); ?>
				<input id="payment_address_shipping_address" type="checkbox" value="1" <?php checked( $ship_to_different_address === 1 ? 0 : 1, 1 ); ?> />
				<span class="checkmark"></span>
			</label>
		</div>

        <div id="ship-to-different-address" style="display: none;">
            <input id="ship-to-different-address-checkbox" class="input-checkbox nm-custom-checkbox" <?php checked( $ship_to_different_address, 1 ); ?> type="checkbox" name="ship_to_different_address" value="1" />
            <label for="ship-to-different-address-checkbox" class="checkbox nm-custom-checkbox-label"><?php _e( 'Ship to a different address?', 'woocommerce' ); ?></label>
        </div>

		<div class="shipping_address">

			<?php do_action( 'woocommerce_before_checkout_shipping_form', $checkout ); ?>

			<?php
				$street = @explode(",", $checkout->get_value( 'shipping_address_1' ))[0];
				$houseNum = @explode(",", $checkout->get_value( 'shipping_address_1' ))[1];
			?>
			<div class="form-group">
				<input class="form-control" name="shipping_first_name" id="shipping_first_name" autocomplete="given-name" value="<?=$checkout->get_value( 'shipping_first_name' )?>" type="text" placeholder="<?php echo _e("First name", "ajaxsystems"); ?> *" />
			</div>
			<div class="form-group">
				<input class="form-control" type="text" name="shipping_last_name" id="shipping_last_name" autocomplete="family-name" value="<?=$checkout->get_value( 'shipping_last_name' )?>" placeholder="<?php echo _e("Second name", "ajaxsystems"); ?> *" />
			</div>
			<div class="form-group">
				<input class="form-control" name="shipping_company" id="shipping_company" autocomplete="organization" value="<?=$checkout->get_value( 'shipping_company' )?>" type="text" placeholder="<?php echo _e("Company", "ajaxsystems"); ?>" />
			</div>
			<div class="form-group twin">
				<input class="form-control" name="shipping_postcode" id="shipping_postcode" placeholder="<?php echo _e("Postcode", "ajaxsystems"); ?> *" autocomplete="postal-code" type="text" value="<?=$checkout->get_value( 'shipping_postcode' )?>" />
				<input class="form-control shipping-address-2" placeholder="<?php echo _e("Huisnr", "ajaxsystems"); ?> *" type="text" name="user-house" value="<?=$houseNum?>" />
			</div>
			<div class="form-group">
				<input class="shipping-address-1 form-control" value="<?=$street?>" type="text" placeholder="<?php echo _e("Straatnaam", "ajaxsystems"); ?> *" />
				<input style="display: none;" type="text" class="form-control" name="shipping_address_1" id="shipping_address_1" placeholder="<?php echo _e("Straatnaam", "ajaxsystems"); ?>" autocomplete="address-line1" value="<?=$checkout->get_value( 'shipping_address_1' )?>" />
			</div>
			<div class="form-group">
				<input class="form-control" name="shipping_city" id="shipping_city" type="text" placeholder="<?php echo _e("Plaats", "ajaxsystems"); ?> *" autocomplete="address-level2" value="<?=$checkout->get_value( 'shipping_city' )?>" />
			</div>
			<div class="form-group">
				<p class="form-row">
					<input class="form-control" name="shipping_state" id="shipping_state" type="text" placeholder="<?php echo _e("State / County *", "ajaxsystems"); ?>" autocomplete="address-level1" value="<?=$checkout->get_value( 'shipping_state' )?>" />
				</p>
			</div>
			<div class="form-group">
				<input class="form-control" name="shipping_email" id="shipping_email" type="email" placeholder="<?php echo _e("E-mail", "ajaxsystems"); ?> *" autocomplete="email" value="<?=$checkout->get_value( 'shipping_email' )?>" />
			</div>
			<div class="form-group">
				<input class="form-control" name="shipping_phone" id="shipping_phone" type="tel" placeholder="<?php echo _e("Phone number", "ajaxsystems"); ?> *" autocomplete="tel" value="<?=$checkout->get_value( 'shipping_phone' )?>" />
			</div>
			<div class="form-group">
				<span class="update_totals_on_change"><select name="shipping_country" id="shipping_country" autocomplete="country" class="country_to_state country_select" tabindex="-1" title="Country *">
					<option value=""><?php echo _e("Select country", "ajaxsystems"); ?></option>
					<?php
					$countries = WC()->countries->get_allowed_countries();
					foreach ( $countries as $ckey => $cvalue ) {
						echo '<option value="' . esc_attr( $ckey ) . '" '. selected( $checkout->get_value( 'shipping_country' ), $ckey, false ) . '>'. __( $cvalue, 'woocommerce' ) .'</option>';
					}
					?>
				</select>
				<?php echo '<noscript><input type="submit" name="woocommerce_checkout_update_totals" value="' . esc_attr__( 'Update country', 'woocommerce' ) . '" /></noscript>';?>
				</span>
			</div>

			<?php do_action( 'woocommerce_after_checkout_shipping_form', $checkout ); ?>

		</div>

	<?php endif; ?>
</div>

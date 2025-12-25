<?php
/**
 * Checkout billing information form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-billing.php.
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

/** @global WC_Checkout $checkout */

?>

<div class="woocommerce-billing-fields">
	
	<?php if ( wc_ship_to_billing_address_only() && WC()->cart->needs_shipping() ) : ?>

		<div class="title"><span class="number">1. </span><?php _e( 'Billing &amp; Shipping', 'woocommerce' ); ?></div>

	<?php else : ?>

		<div class="title"><span class="number">1. </span><?php _e( 'Billing details', 'woocommerce' ); ?></div>

	<?php endif; ?>
	
	<?php do_action( 'woocommerce_before_checkout_billing_form', $checkout ); ?>
	
	<?php
	$street = @explode(",", $checkout->get_value( 'billing_address_1' ))[0];
	$houseNum = @explode(",", $checkout->get_value( 'billing_address_1' ))[1];
	?>
	
    <div class="form-group">
		<input class="form-control" name="billing_first_name" id="billing_first_name" autocomplete="given-name" value="<?=$checkout->get_value( 'billing_first_name' )?>" type="text" placeholder="<?php echo _e("First name", "ajaxsystems"); ?> *" />
    </div>
    <div class="form-group">
		<input class="form-control" type="text" name="billing_last_name" id="billing_last_name" autocomplete="family-name" value="<?=$checkout->get_value( 'billing_last_name' )?>" placeholder="<?php echo _e("Second name", "ajaxsystems"); ?> *" />
    </div>
    <div class="form-group">
		<input class="form-control" name="billing_company" id="billing_company" autocomplete="organization" value="<?=$checkout->get_value( 'billing_company' )?>" type="text" placeholder="<?php echo _e("Company", "ajaxsystems"); ?>" />
    </div>
    <div class="form-group twin">
        <input class="form-control" name="billing_postcode" id="billing_postcode" placeholder="<?php echo _e("Postcode", "ajaxsystems"); ?> *" autocomplete="postal-code" type="text" value="<?=$checkout->get_value( 'billing_postcode' )?>" />
        <input class="form-control billing-address-2" placeholder="<?php echo _e("Huisnr", "ajaxsystems"); ?> *" type="text" name="user-house" value="<?=$houseNum?>" />
    </div>
	<div class="form-group">
		<input class="billing-address-1 form-control" value="<?=$street?>" type="text" placeholder="<?php echo _e("Straatnaam", "ajaxsystems"); ?> *" />
		<input style="display: none;" type="text" class="form-control" name="billing_address_1" id="billing_address_1" placeholder="<?php echo _e("Straatnaam", "ajaxsystems"); ?>" autocomplete="address-line1" value="<?=$checkout->get_value( 'billing_address_1' )?>" />
	</div>
    <div class="form-group">
		<input class="form-control" name="billing_city" id="billing_city" type="text" placeholder="<?php echo _e("Plaats", "ajaxsystems"); ?> *" autocomplete="address-level2" value="<?=$checkout->get_value( 'billing_city' )?>" />
    </div>
	<div class="form-group">
		<p class="form-row">
			<input class="form-control" name="billing_state" id="billing_state" type="text" placeholder="<?php echo _e("State / County *", "ajaxsystems"); ?>" autocomplete="address-level1" value="<?=$checkout->get_value( 'billing_state' )?>" />
		</p>
    </div>
    <div class="form-group">
		<input class="form-control" name="billing_email" id="billing_email" type="email" placeholder="<?php echo _e("E-mail", "ajaxsystems"); ?> *" autocomplete="email" value="<?=$checkout->get_value( 'billing_email' )?>" />
    </div>
    <div class="form-group">
		<input class="form-control" name="billing_phone" id="billing_phone" type="tel" placeholder="<?php echo _e("Phone number", "ajaxsystems"); ?> *" autocomplete="tel" value="<?=$checkout->get_value( 'billing_phone' )?>" />
    </div>
    <div class="form-group">
        <span class="update_totals_on_change"><select name="billing_country" id="billing_country" autocomplete="country" class="country_to_state country_select" tabindex="-1" title="Country *">
            <option value=""><?php echo _e("Select country", "ajaxsystems"); ?></option>
			<?php
			$countries = WC()->countries->get_allowed_countries();
			foreach ( $countries as $ckey => $cvalue ) {
				echo '<option value="' . esc_attr( $ckey ) . '" '. selected( $checkout->get_value( 'billing_country' ), $ckey, false ) . '>'. __( $cvalue, 'woocommerce' ) .'</option>';
			}
			?>
        </select>
		<?php echo '<noscript><input type="submit" name="woocommerce_checkout_update_totals" value="' . esc_attr__( 'Update country', 'woocommerce' ) . '" /></noscript>';?>
		</span>
    </div>
	<?php
	$fields = $checkout->get_checkout_fields( 'billing' );
	foreach ( $fields as $key => $field ) {
		if($key == "vat_number") {
			$field["class"][] = "form-control";
			?>
			<div class="form-group <?php //echo @$field["wrapper_class"][0]; ?>">
				<?php
				woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
				?>
			</div>
			<?php
		}
	}
	?>
	
	<?php do_action( 'woocommerce_after_checkout_billing_form', $checkout ); ?>
	<div class="deliverydate-container" style="display:none;">
		<?php do_action('show_deliverydate_field'); ?>
	</div>
</div>

<?php if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>
	<div class="woocommerce-account-fields">
		<?php if ( ! $checkout->is_registration_required() ) : ?>

			<p class="form-row form-row-wide create-account">
				<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
					<input class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" id="createaccount" <?php checked( ( true === $checkout->get_value( 'createaccount' ) || ( true === apply_filters( 'woocommerce_create_account_default_checked', false ) ) ), true ) ?> type="checkbox" name="createaccount" value="1" /> <span><?php _e( 'Create an account?', 'woocommerce' ); ?></span>
				</label>
			</p>

		<?php endif; ?>

		<?php do_action( 'woocommerce_before_checkout_registration_form', $checkout ); ?>

		<?php if ( $checkout->get_checkout_fields( 'account' ) ) : ?>

			<div class="create-account">
				<?php foreach ( $checkout->get_checkout_fields( 'account' ) as $key => $field ) : ?>
					<?php woocommerce_form_field( $key, $field, $checkout->get_value( $key ) ); ?>
				<?php endforeach; ?>
				<div class="clear"></div>
			</div>

		<?php endif; ?>

		<?php do_action( 'woocommerce_after_checkout_registration_form', $checkout ); ?>
	</div>
<?php endif; ?>

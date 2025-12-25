<?php
/**
 * Checkout terms and conditions area.
 *
 * @package WooCommerce/Templates
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

if ( wc_get_page_id( 'terms' ) > 0 && apply_filters( 'woocommerce_checkout_show_terms', true ) && function_exists( 'wc_terms_and_conditions_checkbox_enabled' ) ) : ?>
	<?php do_action( 'woocommerce_checkout_before_terms_and_conditions' ); ?>
	
	<?php if ( wc_terms_and_conditions_checkbox_enabled() ) : ?>
        <label class="confirm customCheckboxSquare" for="terms"><?php wc_terms_and_conditions_checkbox_text(); ?>
            <input type="checkbox"  class="orderConfirmCheckbox" name="terms" <?php checked( apply_filters( 'woocommerce_terms_is_checked_default', isset( $_POST['terms'] ) ), true ); ?> id="terms" />
            <span class="checkmark"></span>
        </label>
		<input type="hidden" name="terms-field" value="1" />
	<?php endif; ?>
	
	<?php do_action( 'woocommerce_checkout_after_terms_and_conditions' ); ?>
<?php endif; ?>

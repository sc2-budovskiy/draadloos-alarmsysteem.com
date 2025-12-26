<?php
/**
 * Mini-cart
 *
 * Contains the markup for the mini-cart, used by the cart widget.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/mini-cart.php.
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
 * @version 7.9.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_mini_cart' ); ?>

<?php if ( ! WC()->cart->is_empty() ) : ?>

	<ul class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ); ?>">
		<?php
			do_action( 'woocommerce_before_mini_cart_contents' );

			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				$_product     = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id   = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
					$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
					$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
					$product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					?>		
                        <li class="woocommerce-mini-cart-item <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?>">
                            <div class="imgWrapper text-center" onclick="location.href='<?php echo esc_url( $product_permalink ); ?>';">
								<?php
								$img = "";
								$color = "";
								foreach($cart_item["addons"] as $meta) {
									if($meta["name"] == "Color" || count($cart_item["addons"]) == 1) {
										$color = strtolower($meta["value"]);
									}
								}
								if($color) {
									if($color == "zwart")
									{
										$color = "black";
									}
									elseif($color == "wit")
									{
										$color = "white";
									}
									$slides = carbon_get_post_meta($product_id, 'slider_' . $color, 'complex');
									if($slides)
									{
										$img = $slides[0]["img"] ?? '';
									}
								}
								if($img) {
								?>
									<img src="<?= $img ?>" alt="" />
								<?php
								}
								else {
									echo $thumbnail . wp_kses_post( $product_name );
								}
								?>
                            </div>
                            <div class="desc" onclick="location.href='<?php echo esc_url( $product_permalink ); ?>';">
                                <div class="title"><?=$product_name?><?php if($cart_item['quantity'] > 1){ echo " &times; " . $cart_item['quantity']; } ?></div>
                                <div class="priceWrapper">
                                    <?php echo wc_price($cart_item['line_total'] + $cart_item['line_tax']); ?>
                                </div>
                            </div>
							<?php
							$removeIcon = get_template_directory_uri() . "/img/close.svg";
							$removeLink = apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
								'<a onclick="$.get(\'%s\',function(){location.href=location.href;}); return false;" class="remove remove_from_cart_button" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"><img class="svg" src="%s" alt="close" /></a>',
								esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
								__( 'Remove this item', 'woocommerce' ),
								esc_attr( $product_id ),
								esc_attr( $cart_item_key ),
								esc_attr( $_product->get_sku() ),
								$removeIcon
							), $cart_item_key );
							?>
                            <div class="removeCartItem">
                                <?=$removeLink?>
                            </div>
                        </li>
					<?php
				}
			}

			do_action( 'woocommerce_mini_cart_contents' );
		?> 
    </ul>

	<div class="totalWrapper">
        <div class="title"><?php _e( 'Subtotal', 'woocommerce' ); ?></div>
		<?php echo WC()->cart->get_total(); ?>
    </div>

	<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

	<div class="btnWrapper">
        <a href="<?php echo home_url() . "/checkout/"; ?>" class="btn btnBlack"><?php _e("Shop cart", "ajaxsystems"); ?></a>
    </div>

<?php else : ?>

	<p class="woocommerce-mini-cart__empty-message"><?php _e( 'No products in the cart.', 'woocommerce' ); ?></p>

<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>

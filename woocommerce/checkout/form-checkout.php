<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

?>
<style>
.old-row {
	width:100%;
}
.row:before,.row:after {
	display: table;
	content: " ";
}
.row:after {
	clear: both;
}
.old-col-lg-4,.old-col-lg-8,.old-col-sm-6 {
	position: relative;
	min-height: 1px;
	padding-right: 15px;
	padding-left: 15px;
}
@media (min-width: 768px) {
	.old-col-sm-6 {
		width: 50%;
		float:left;
	}
}
@media (min-width: 1200px) {
	.old-col-lg-4,.old-col-lg-8{
		float: left;
	}
	.old-col-lg-8 {
		width: 66.66666667%;
	}
	.old-col-lg-4 {
		width: 33.33333333%;
	}
}
@media (max-width: 991px) {
	.old-row {
		margin-right: 0;
		margin-left: 0;
	}
}
</style>

<div class="row">
	<?php do_action( 'woocommerce_before_cart' ); ?>
	<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                <div class="col-xl-12 titleWrapper">
                    <?php /*<div class="titleBg"><span class="d-none d-lg-inline-block"><?php echo _e("Shopping", "ajaxsystems"); ?></span> <?php echo _e("cart and ordering", "ajaxsystems"); ?></div>*/ ?>
                    <a class="contShop d-none d-md-block" href="<?php echo home_url("/catalog/"); ?>"><?php echo _e("Continue shopping", "ajaxsystems"); ?></a>
                </div>
                <div class="col-xl-12 titleSm"><?php echo _e("Shopping cart", "ajaxsystems"); ?></div>
                <div class="col-xl-12 tableCartWrapper table-responsive">
					<?php do_action( 'woocommerce_before_cart_table' ); ?>
                    <table class="table tableCart">
                        <thead>
                        <tr>
                            <th><?php echo _e("Photo", "ajaxsystems"); ?></th>
                            <th><?php esc_html_e( 'Product', 'woocommerce' ); ?></th>
                            <th class="d-none d-xl-table-cell"><?php echo _e("Сharacteristics", "ajaxsystems"); ?></th>
                            <th><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></th>
                            <th><?php esc_html_e( 'Price', 'woocommerce' ); ?></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php do_action( 'woocommerce_before_cart_contents' ); ?>
						<?php
                        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                                $_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                                $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                                if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                                    $thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                                    //$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                                    $removeIcon = get_template_directory_uri() . "/img/close.svg";
                                    $removeLink = apply_filters( 'woocommerce_cart_item_remove_link', sprintf(
                                        '<a onclick="$.get(\'%s\',function(){location.href=location.href;}); return false;" class="remove_from_cart_button" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"><img class="close svg" src="%s" alt="close" /></a>',
                                        esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                        __( 'Remove this item', 'woocommerce' ),
                                        esc_attr( $product_id ),
                                        esc_attr( $cart_item_key ),
                                        esc_attr( $_product->get_sku() ),
                                        $removeIcon
                                    ), $cart_item_key );
                                    ?>
                                    <tr>
                                        <td class="tdImg d-none d-md-table-cell">
                                            <div class="imgWrapper text-center">
                                                <?php
                                                $img = "";
                                                $color = "";
                                                foreach($cart_item["addons"] as $meta) {
                                                    if($meta["name"] == "Color" || $meta["name"] == "Kleur" || count($cart_item["addons"]) == 1) {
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
                                                    echo $thumbnail;
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="title"><?php echo apply_filters( 'woocommerce_cart_item_name', $_product->get_title(), $cart_item, $cart_item_key ); ?></div>
                                            <div class="article"><?php echo _e("Article:", "ajaxsystems"); ?> <?php echo $_product->get_sku(); ?></div>
                                            <div class="imgWrapper text-center d-md-none">
                                                <?php
                                                if($img) {
                                                    ?>
                                                    <img src="<?= $img ?>" alt="" />
                                                    <?php
                                                }
                                                else {
                                                    echo $thumbnail;
                                                }
                                                ?>
                                                <span class="d-md-none"><?=$removeLink?></span>
                                            </div>
                                            <div class="text d-xl-none">
                                                <?php foreach ( $cart_item["addons"] as $k => $addon ) {
                                                    echo $addon["name"] . ": " . $addon["value"] . "<br/>";
                                                }?>
                                            </div>
                                            <div class="changeCount d-md-none">
                                                <span href="#" class="btnBorder dec">-</span><input class="form-control" name="cart[<?=$cart_item_key?>][qty]" type="text" value="<?=$cart_item['quantity']?>"><span href="#" class="btnBorder inc">+</span>
                                            </div>
                                            <div class="price d-md-none"><?php echo wc_price( $cart_item['line_total'] + $cart_item['line_tax'] ); ?></div>
                                            <div class="detail d-md-none"><?=$cart_item['quantity']?> x <?php echo WC()->cart->get_product_price( $_product ); ?></div>
                                        </td>
                                        <td class="d-none d-xl-table-cell">
                                            <div class="text">
                                                <?php foreach ( $cart_item["addons"] as $k => $addon ) {
                                                    echo $addon["name"] . ": " . $addon["value"] . "<br/>";
                                                }?>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <div class="changeCount">
                                                <span href="#" class="btnBorder dec">-</span><input class="form-control" name="cart[<?=$cart_item_key?>][qty]" type="text" value="<?=$cart_item['quantity']?>"><span href="#" class="btnBorder inc">+</span>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <div class="price"><?php echo wc_price( $cart_item['line_total'] + $cart_item['line_tax'] ); ?></div>
                                            <?php if($cart_item['quantity'] > 1) { ?>
                                            <div class="detail"><?=$cart_item['quantity']?> x <?php echo WC()->cart->get_product_price( $_product ); ?>
                                                <?php } ?>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <?=$removeLink?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
						?>
						<?php do_action( 'woocommerce_cart_contents' ); ?>
						
						<?php do_action( 'woocommerce_after_cart_contents' ); ?>
                        </tbody>
                    </table>
					
					<input class="update_cart" type="hidden" name="update_cart" value="Update Cart" />
					<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
					
					<?php do_action( 'woocommerce_after_cart_table' ); ?>
                </div>
		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>
	<?php do_action( 'woocommerce_after_cart' ); ?>
</div>
<form name="checkout" method="post" class="row payRow checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
	<div class="col-xl-12 fc-notice-sep"></div>
	<div class="col-xl-4 col-lg-3 col-md-3 titleSm"><?php echo _e("To pay", "ajaxsystems"); ?></div>
    <div class="col-xl-8 col-lg-9 col-md-9 payMethods">
		<a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/webshop.png" alt="webshop" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/AfterPay.png" alt="AfterPay" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/mijnbetaalplan.png" alt="mijnbetaalplan" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/postnl.png" alt="postnl" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/ideal.png" alt="ideal" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/Paypal.png" alt="Paypal" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/mastercard.png" alt="mastercard" /></a>
        <a><img src="<?php echo get_template_directory_uri(); ?>/img/orderPage/PIN-LOGO.png" alt="PIN-LOGO" /></a>
    </div>
	<div class="old-row">
		<div class="old-col-lg-4 old-col-sm-6">
			<?php if ( $checkout->get_checkout_fields() ) : ?>

				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
					
				<?php do_action( 'woocommerce_checkout_billing' ); ?>
					
				<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

			<?php endif; ?>
		</div>

		<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

		<div id="order_review" class="woocommerce-checkout-review-order">
			<?php do_action( 'woocommerce_checkout_order_review' ); ?>
		</div>

		<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
	</div>
	
</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

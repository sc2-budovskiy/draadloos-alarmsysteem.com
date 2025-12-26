<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
global $woocommerce_loop;

$bSlides = carbon_get_post_meta(get_the_ID(), 'slider_black', 'complex');
$wSlides = carbon_get_post_meta(get_the_ID(), 'slider_white', 'complex');
$even = $woocommerce_loop['loop'] % 2 == 0;
?>
<?php if(is_front_page()) { ?>
	<div class="col-xl-3 col-md-4 col-6 wrapper wow fadeInUp">
        <div class="item">
            <div class="componentSlider text-center">
                <?php if($even) { ?>
					<?php if(($wSlides[0]["img"] ?? null)) { ?>
						<div class="itemComponent">
							<img src="<?php echo $wSlides[0]["img"]; ?>" alt="" />
						</div>
					<?php } ?>
					<?php if(($bSlides[0]["img"] ?? null)) { ?>
						<div class="itemComponent">
							<img src="<?php echo $bSlides[0]["img"]; ?>" alt="" />
						</div>
					<?php } ?>
				<?php } else { ?>
					<?php if(($bSlides[0]["img"] ?? null)) { ?>
						<div class="itemComponent">
							<img src="<?php echo $bSlides[0]["img"]; ?>" alt="" />
						</div>
					<?php } ?>
					<?php if(($wSlides[0]["img"] ?? null)) { ?>
						<div class="itemComponent">
							<img src="<?php echo $wSlides[0]["img"]; ?>" alt="" />
						</div>
					<?php } ?>
				<?php } ?>
            </div>
			<div class="title text-center"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></div>
			<div class="desc text-center"><?php echo $product->get_short_description(); ?></div>
            <div class="priceWrapper">
                <span class="price"><?php echo wc_price(wc_get_price_including_tax($product, array('price' => $product->get_price()))); ?></span>
                <a href="<?php echo get_permalink(); ?>" class="btn btnBlack"><?php _e("More", "ajaxsystems"); ?></a>
            </div>
        </div>
    </div>
<?php } else { ?>
	<div class="col-xl-6 col-lg-4 col-md-4 col-12 wrapper">
		<div class="item">
			<div class="sliderWrapper">
				<div class="componentSlider text-center">
					<?php if($even) { ?>
						<?php if(($wSlides[0]["img"] ?? null)) { ?>
							<div class="itemComponent">
								<img src="<?php echo $wSlides[0]["img"]; ?>" alt="" />
							</div>
						<?php } ?>
						<?php if(($bSlides[0]["img"] ?? null)) { ?>
							<div class="itemComponent">
								<img src="<?php echo $bSlides[0]["img"]; ?>" alt="" />
							</div>
						<?php } ?>
					<?php } else { ?>
						<?php if(($bSlides[0]["img"] ?? null)) { ?>
							<div class="itemComponent">
								<img src="<?php echo $bSlides[0]["img"]; ?>" alt="" />
							</div>
						<?php } ?>
						<?php if(($wSlides[0]["img"] ?? null)) { ?>
							<div class="itemComponent">
								<img src="<?php echo $wSlides[0]["img"]; ?>" alt="" />
							</div>
						<?php } ?>
					<?php } ?>
				</div>
			</div>
			<div class="descWrapper">
				<div class="title"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></div>
				<div class="desc"><?php echo $product->get_short_description(); ?></div>
				<div class="priceWrapper">
					<span class="price"><?php echo wc_price(wc_get_price_including_tax($product, array('price' => $product->get_price()))); ?></span>
					<a href="<?php echo get_permalink(); ?>" class="btn btnBlack"><?php _e("More", "ajaxsystems"); ?></a>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
<?php
$woocommerce_loop['loop']++;
?>

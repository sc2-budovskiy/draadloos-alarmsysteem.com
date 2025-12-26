<?php
/*
Template Name: Checkout Page
*/
?>

<?php get_header(); ?>

	<div class="container-fluid orderPageSection1">
        <div class="container">
			<?php the_content(); ?>

            <?php if (WC()->cart->is_empty()) { ?>
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2 style="margin-top: 50px; margin-bottom: 50px;">Cart empty</h2>
                    </div>
                </div>
            <?php } ?>
		</div>
	</div>
	
	<div class="container-fluid orderPageSection2">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-8">
                    <div class="titleSm"><?php echo _e("Reorder", "ajaxsystems"); ?></div>
                </div>
                <div class="col-lg-10">
                    <div class="row reorderSlider">
						<?php
						$args = array(
							'post_type'      => 'product',
							'posts_per_page' => 16,
							'tax_query' => array(
								array(
									'taxonomy' => 'product_visibility',
									'terms'    => array('exclude-from-search','exclude-from-catalog'),
									'operator' => 'NOT IN'
								)
							)
						);
						$i = 0;
						$loop = new WP_Query( $args );
						while ( $loop->have_posts() ) : $loop->the_post();
							$product = wc_get_product(get_the_ID());
							$even = ($i % 2 == 0);
							if($even)
							{
								$slides = carbon_get_post_meta(get_the_ID(), 'slider_black', 'complex');
							
							}
							else
							{
								$slides = carbon_get_post_meta(get_the_ID(), 'slider_white', 'complex');
							}
							$img = $slides[0]["img"] ?? '';
							?>
							<div class="item">
								<div class="imgWrapper">
									<?php if($img) { ?>
										<img src="<?= $img ?>" alt="" />
									<?php } ?>
								</div>
								<div class="descWrapper">
									<div class="title"><?php echo get_the_title(); ?></div>
									<div class="price"><?php echo wc_price(wc_get_price_including_tax($product, array('price' => $product->get_price()))); ?></div>
									<a href="<?php echo get_post_permalink(); ?>" class="btn btnWhiteBorder"><?php echo _e("To order", "ajaxsystems"); ?></a>
								</div>
							</div>
							<?php
							$i++;
						endwhile;
						wp_reset_query();
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php get_footer(); ?>

<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

	<?php
	$cate = get_queried_object();
	$cateID = $cate->term_id;
	?>
	<div class="container-fluid catalogPageSection1">
        <div class="container">
			<h1><?php if($cateID){
					single_term_title();
				} else {
					if(isset($_GET["s"])) {
						?>Search Results<?php
					} else {
						?>Catalog<?php
					}
				} ?></h1>
			<?php
			$extraDescription = get_field("extra_description", "term_" . $cateID);
			if($extraDescription) { ?>
			<div class="cat-extra-description">
				<?php
				$thumbnail_id = get_woocommerce_term_meta($cateID, 'thumbnail_id', true );
				$image = wp_get_attachment_url( $thumbnail_id );
				if($image) {
				?>
				<div class="cad-img-out">
					<img class="cad-img" src="<?php echo $image; ?>" alt="" />
				</div>
				<?php } ?>
				<div class="grey-box">
					<?php echo $extraDescription; ?>
				</div>
				<div class="clear"></div>
			</div>
			<?php } ?>
			<?php
			/**
			 * Hook: woocommerce_before_main_content.
			 *
			 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
			 * @hooked woocommerce_breadcrumb - 20
			 * @hooked WC_Structured_Data::generate_website_data() - 30
			 */
			do_action( 'woocommerce_before_main_content' );

			?>
			<?php
			if ( woocommerce_product_loop() ) {

				/**
				 * Hook: woocommerce_before_shop_loop.
				 *
				 * @hooked woocommerce_output_all_notices - 10
				 * @hooked woocommerce_result_count - 20
				 * @hooked woocommerce_catalog_ordering - 30
				 */
				do_action( 'woocommerce_before_shop_loop' );

				woocommerce_product_loop_start();

				if ( wc_get_loop_prop( 'total' ) ) {
					while ( have_posts() ) {
						the_post();

						/**
						 * Hook: woocommerce_shop_loop.
						 *
						 * @hooked WC_Structured_Data::generate_product_data() - 10
						 */
						do_action( 'woocommerce_shop_loop' );

						wc_get_template_part( 'content', 'product' );
					}
				}

				woocommerce_product_loop_end();

				/**
				 * Hook: woocommerce_after_shop_loop.
				 *
				 * @hooked woocommerce_pagination - 10
				 */
				do_action( 'woocommerce_after_shop_loop' );
			} else {
				/**
				 * Hook: woocommerce_no_products_found.
				 *
				 * @hooked wc_no_products_found - 10
				 */
				do_action( 'woocommerce_no_products_found' );
			}

			/**
			 * Hook: woocommerce_after_main_content.
			 *
			 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
			 */
			do_action( 'woocommerce_after_main_content' );

			/**
			 * Hook: woocommerce_sidebar.
			 *
			 * @hooked woocommerce_get_sidebar - 10
			 */
			do_action( 'woocommerce_sidebar' );
			?>
		</div>
	</div>

	<?
	if($cateID) {
		$description = category_description();
	} else {
		$pageId = wc_get_page_id('shop');
		$description = apply_filters('the_content', get_post_field('post_content', $pageId));
	}
	?>
	<?php if($description) { ?>
	<div class="container catalogPageText grey-box">
		<?php echo $description; ?>
	</div>
	<?php } ?>
	
    <div class="container-fluid mainPageSection10 catalogPageSection2">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 heading1 text-center"><?php _e("YOU WANT TO ASK QUESTIONS?", "ajaxsystems"); ?></div>
                <div class="col-xl-12 subtitle text-center"><?php _e("We will contact you as soon as possible.", "ajaxsystems"); ?></div>
                <div class="col-xl-12 formQuestion text-center">
                    <div class="formBody">
						<?php echo dynamic_sidebar('contact-form-catalog'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mainPageSection11 section11Slider">
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img1.jpg" alt="section11Img1">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img2.jpg" alt="section11Img2">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img3.jpg" alt="section11Img3">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img4.jpg" alt="section11Img4">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img5.jpg" alt="section11Img5">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img6.jpg" alt="section11Img6">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img7.jpg" alt="section11Img7">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img8.jpg" alt="section11Img8">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img1.jpg" alt="section11Img1">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img2.jpg" alt="section11Img2">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img3.jpg" alt="section11Img3">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img4.jpg" alt="section11Img4">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img5.jpg" alt="section11Img5">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img6.jpg" alt="section11Img6">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img7.jpg" alt="section11Img7">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img8.jpg" alt="section11Img8">
        </div>
    </div>
<?php
get_footer( 'shop' );

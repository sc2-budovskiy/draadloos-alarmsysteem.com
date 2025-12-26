<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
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

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
$pId = get_the_ID();
$product = wc_get_product($pId);
$addons = WC_Product_Addons_Helper::get_product_addons($pId);
foreach($addons as $ind => $addon)
{

	if(strtolower(trim($addon["name"])) == "kleur") {
		$colorAddon = $addon;
	}
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class(); ?>>
	<div class="container-fluid productPageSection1">
        <div class="container">
			<?php
			$cateID = 0;
			$terms = array();
			//Grabs the Primary Category of the Product
			$primary_term_id = 0;
			if(function_exists("yoast_get_primary_term_id")) {
				$primary_term_id = yoast_get_primary_term_id('product_cat');
			}
			if(!$primary_term_id) {
				$terms = get_the_terms ( get_the_id(), 'product_cat' );
			} else {
				$terms[0] = get_term( $primary_term_id );
			}
			$parents = array();
			if($terms[0]) {
				$parents = get_ancestors( $terms[0]->term_id, 'product_cat' );
				$parents = array_reverse($parents);
				$parents[] = $terms[0]->term_id;
				$cateID = $terms[0]->term_id;
			}
			?>
			<div class="breadcrumbsContainer">
				<div class="container">
					<div class="row">
						<div class="col-xl-12">
							<div class="breadcrumbs" itemscope="" itemtype="http://schema.org/BreadcrumbList">
								<span itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><a href="<?php echo home_url(); ?>" itemprop="item" class="home"><span>Home</span></a></span>
								<span class="sep">/</span>
								<?php if(!empty($parents)) { ?>
									<?php foreach($parents as $cat) { ?>
										<?php $term = get_term( $cat ); ?>
										<span itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><a href="<?php echo esc_url(get_term_link( $cat, 'product_cat' )); ?>"><span itemprop="name"><?php echo $term->name; ?></span></a></span>
										<span class="sep">/</span>
									<?php } ?>
								<?php } ?>
								<span class="current">
									<?php the_title(); ?>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<?php
			/**
			 * Hook: woocommerce_before_single_product.
			 *
			 * @hooked wc_print_notices - 10
			 */
			do_action( 'woocommerce_before_single_product' );
			?>
            <div class="row productWrapper">
				<?php
				$prevPost = get_adjacent_post(true, '', true, 'product_cat');
				if($prevPost->ID ?? null)
				{
					$pvTerms = get_the_terms( $prevPost->ID, "product_visibility" );
					if(!empty($pvTerms)) {
						foreach($pvTerms as $term){
							if($term->slug == "exclude-from-search" || $term->slug == "exclude-from-catalog")
							{
								unset($prevPost);
								break;
							}
						}
					}
				}
				if(!$prevPost)
				{
					//$prevPost = get_boundary_post(true, '', false, 'product_cat')[0];
					$obj = wc_get_products( array('order' => 'DESC','tax_query' => array(
						array(
							'taxonomy' => 'product_visibility',
							'terms'    => array('exclude-from-search','exclude-from-catalog'),
							'operator' => 'NOT IN'
						)
					)) )[0];
					$prevPost = new stdClass();
					if($obj){
						$prevPost->ID = $obj->get_id();
					}
				}
				if($prevPost && ($prevPost->ID ?? null)) {
					$prevSlides = carbon_get_post_meta($prevPost->ID, 'slider_white', 'complex');
					$imagePrev = $prevSlides[0]["img"] ?? '';
					?>
					<div class="product-arrow-wrapper product-prev-wrapper">
						<a class="product-prev product-arrow" href="<?= get_post_permalink($prevPost->ID); ?>" aria-label="Previous"></a>
						<?php if($imagePrev) { ?>
						<img class="product-arrow-img product-prev-img" src="<?= $imagePrev; ?>" alt="prev-img" />
						<?php } ?>
					</div>
					<?php
				}
				$nextPost = get_adjacent_post(true, '', false, 'product_cat');
				if($nextPost->ID ?? null)
				{
					$pvTerms = get_the_terms( $nextPost->ID, "product_visibility" );
					if(!empty($pvTerms)){
						foreach($pvTerms as $term){
							if($term->slug == "exclude-from-search" || $term->slug == "exclude-from-catalog")
							{
								unset($nextPost);
								break;
							}
						}
					}
				}
				if(!$nextPost)
				{
					//$nextPost = get_boundary_post(true, '', true, 'product_cat')[0];
					$obj = wc_get_products( array('order' => 'ASC','tax_query' => array(
						array(
							'taxonomy' => 'product_visibility',
							'terms'    => array('exclude-from-search','exclude-from-catalog'),
							'operator' => 'NOT IN'
						)
					)) )[0];
					$nextPost = new stdClass();
					if($obj){
						$nextPost->ID = $obj->get_id();
					}
				}
				if($nextPost && ($nextPost->ID ?? null)) {
					$nextSlides = carbon_get_post_meta($nextPost->ID, 'slider_black', 'complex');
					$imageNext = $nextSlides[0]["img"] ?? '';
					?>
					<div class="product-arrow-wrapper product-next-wrapper">
						<a class="product-next product-arrow" href="<?= get_post_permalink($nextPost->ID); ?>" aria-label="Next"></a>
						<?php if($imageNext) { ?>
						<img class="product-arrow-img product-next-img" src="<?= $imageNext; ?>" alt="next-img" />
						<?php } ?>
					</div>
					<?php
				}
				?>
                <div class="col-lg-12 title d-md-none"><?php echo $product->get_name(); ?></div>
                <div class="productSlider1Wrapper col-lg-3 col-md-6 col-sm-6 offset-lg-2 col-10 offset-md-3 offset-sm-3 offset-1 imgWrapper">
                    <?php
                    $bSlides = carbon_get_post_meta(get_the_ID(), 'slider_black', 'complex');
                    if(!empty($bSlides)) { ?>
                        <div class="productSlider1 black show">
                            <?php foreach($bSlides as $item) {
								if($item["img"] ?? null){
								?>
									<div class="demo" data-image="<?php echo $item["img"]; ?>" data-image-zoom="<?php echo $item["img"]; ?>" data-size="100"></div>
								<?php
								}
							} ?>
                        </div>
                    <?php } ?>
                    <?php
                    $wSlides = carbon_get_post_meta(get_the_ID(), 'slider_white', 'complex');
                    if(!empty($wSlides)) { ?>
                        <div class="productSlider1 white <?= (empty($bSlides)) ? 'show' : '' ; ?>">
                            <?php foreach($wSlides as $item) {
								if($item["img"] ?? null){
								?>
									<div class="demo" data-image="<?php echo $item["img"]; ?>" data-image-zoom="<?php echo $item["img"]; ?>" data-size="100"></div>
								<?php
								}
							} ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-lg-6 descWrapper">
                    <h1 class="title d-none d-md-block"><?php echo $product->get_name(); ?></h1>

                    <?php if(!empty($bSlides) && !empty($wSlides)) { ?>
                        <span class="colorSelect">
                            <label class="sel-black" for="changeColor" data-val="<?php echo sanitize_title($colorAddon["options"][0]["label"] ?? '') . (($colorAddon["display"] ?? '')=="select"?'-1':""); ?>"><?php echo _e((($colorAddon["options"][0]["label"] ?? '') == "Wit" ? "White" : "Black"), "ajaxsystems"); ?></label>
                            <?php if($colorAddon["options"][1] ?? null){ ?>
                                <input name="changeColor" value="1" class="checkbox change-product-color" aria-invalid="false" id="changeColor" type="checkbox" data-name="addon-<?php echo sanitize_title($colorAddon["field_name"] ?? ''); ?>" />
                                <label class="sel-white" for="changeColor" data-val="<?php echo sanitize_title($colorAddon["options"][1]["label"] ?? '') . (($colorAddon["display"] ?? '')=="select"?'-2':""); ?>"><?php echo _e((($colorAddon["options"][1]["label"] ?? '') == "Zwart" ? "Black" : "White"), "ajaxsystems"); ?></label>
                            <?php } ?>
                        </span>
                    <?php } ?>

                    <span class="article"><?php echo _e("Article:", "ajaxsystems"); ?> <?php echo $product->get_sku(); ?></span>
					<?php
					$manual = carbon_get_post_meta( $pId, 'manual');
					if($manual) {
					?>
						<span class="downloadWrapper">
							<a class="downloadLink" href="<?php echo $manual; ?>" target="_blank"><?php echo _e("Download manual", "ajaxsystems"); ?></a>
						</span>
					<?php
					}
					?>
                    <div class="text">
						<?php echo $product->get_short_description(); ?>
                    </div>
                    <div>
						<form class="cart" method="post" enctype="multipart/form-data">
							<?php
							foreach($addons as $ind => $addon)
							{
								if(strtolower(trim($addon["name"])) == "kleur") {
								?>
                                    <?php if(!empty($bSlides)) { ?>
                                    <input type="hidden" name="addon-<?php echo sanitize_title($addon["field_name"]); ?>" value="<?php echo sanitize_title($addon["options"][0]["label"]). ($addon["display"]=="select"?'-1':""); ?>" />
                                    <?php } elseif (!empty($wSlides)) { ?>
                                    <input type="hidden" name="addon-<?php echo sanitize_title($addon["field_name"]); ?>" value="<?php echo sanitize_title($addon["options"][1]["label"]). ($addon["display"]=="select"?'-2':""); ?>" />
                                    <?php } ?>
								<?php
								}
							}
							?>
							<?php if(count($addons) > 1) { ?>
							<div>
							<?php
							foreach($addons as $ind => $variable)
							{
								if(strtolower(trim($variable["name"])) != "kleur") {
									if($variable["type"] == "file_upload") {
										continue;
									}?>
									<div class="addons-fields">
										<strong class="tooltip-label" title="<?php echo $variable["description"] ? $variable["description"] : $variable["name"]; ?>"><?php echo $variable["name"]; ?></strong>:<br/>
										<div>
											<?php foreach($variable["options"] as $optIndex => $option) { ?>
												<label class="customRadioButton"><?php echo $option["label"]; ?> <?php if($option["price"] > 0){ ?><strong class="price-info">+<?php echo wc_price(wc_get_price_including_tax($product, array("price"=>$option["price"]))); ?></strong><?php } ?><input type="radio" name="addon-<?php echo sanitize_title($variable["field_name"]); ?>" value="<?php echo sanitize_title($option["label"]) . ($variable["display"] == "select" ? "-" . ($optIndex + 1) : ""); ?>"<?php if($optIndex== 0){ ?> checked="checked"<?php } ?> /><span class="checkmark"></span></label>
											<?php } ?>
										</div>
									</div>
									<?php
								}
							}
							?>
							</div>
							<?php } ?>
							<input type="hidden" name="add-to-cart" value="<?php echo $pId; ?>" />
							<div class="priceWrapper">
								<span class="price"><?php echo wc_price(wc_get_price_including_tax($product, array('price' => $product->get_price()))); ?></span>
							</div>
							<?php if($product->is_in_stock()){ ?>
								<div class="quantity-block">
									<span class="minus"></span>
									<input class="product-cnt" type="text" name="quantity" value="1" />
									<span class="plus"></span>
								</div>
								<button type="submit" class="btn btnBlack"><?php echo _e("Add to cart", "ajaxsystems"); ?></button>
							<?php } ?>
							<div class="stock-product">
								<?php if($product->is_in_stock()){ ?>
									<div class="green"><span class="icon"></span>Op voorraad</div>
								<?php } else { ?>
									<div class="orange"><span class="icon no-image"></span>Bel voor actuele voorraad</div>
								<?php } ?>
								<div class="delivery-info">Levertijd: 1 werkdag</div>
							</div>
							<?php
							/*
							<span class="btn btnWhiteBorder"><?php echo _e("Buy 1 click", "ajaxsystems"); ?></span>
							*/
							?>
						</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
	
	<div class="container-fluid productPageSection2">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 tabsWrapper">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <a class="nav-item nav-link open active show" id="nav-0-tab" data-toggle="tab" href="#nav-0" role="tab" aria-controls="nav-0" aria-selected="true"><?php echo _e("Description", "ajaxsystems"); ?></a>
                            <?php
							/*
							<a class="nav-item nav-link" id="nav-1-tab" data-toggle="tab" href="#nav-1" role="tab" aria-controls="nav-1" aria-selected="false"><?php echo _e("Advantages</a>", "ajaxsystems"); ?>
							*/
							?>
                        </div>
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade active show" id="nav-0" role="tabpanel" aria-labelledby="nav-0-tab">
                            <?php
							$description = $product->get_description();
							echo wpautop($description);
							if($description) {
							?>
								<div class="readMoreWrapper d-md-none">
									<span class="readMore"><?php echo _e("Read more", "ajaxsystems"); ?>
										<img class="svg" src="<?php echo get_template_directory_uri() ?>/img/arrow-down-black.svg" alt="arrow-down" />
									</span>
									<span class="rollUp"><?php echo _e("Roll up", "ajaxsystems"); ?>
										<img class="svg" src="<?php echo get_template_directory_uri() ?>/img/arrow-up-black.svg" alt="arrow-up" />
									</span>
								</div>
							<?php } ?>
                        </div>
                        <?php
						/*
						<div class="tab-pane fade" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
                            <?php
							$advantages = carbon_get_post_meta( $pId, 'advantages');
							echo wpautop($advantages);
							if($advantages) {
							?>
								<div class="readMoreWrapper d-md-none">
									<span class="readMore"><?php echo _e("Read more", "ajaxsystems"); ?>
										<img class="svg" src="<?php echo get_template_directory_uri() ?>/img/arrow-down-black.svg" alt="arrow-down" />
									</span>
									<span class="rollUp"><?php echo _e("Roll up", "ajaxsystems"); ?>
										<img class="svg" src="<?php echo get_template_directory_uri() ?>/img/arrow-up-black.svg" alt="arrow-up" />
									</span>
								</div>
							<?php } ?>
                        </div>
						*/
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>
	
	<div class="container-fluid productPageSection3">
        <div class="container">
            <div class="row">
				<?php
				$specs = carbon_get_post_meta(get_the_ID(), 'tech_specs', 'complex');
				if($specs) {
				?>
					<div class="col-lg-8">
						<div class="title"><?php echo _e("Tech specs", "ajaxsystems"); ?></div>
						<div class="tableBlock tableProductSpec">
							<table class="table table-striped">
								<tbody>
								<?php foreach($specs as $spec) { ?>
									<tr>
										<td scope="row"><?php echo $spec["label"]; ?>:</td>
										<td><?php echo $spec["value"]; ?></td>
									</tr>
								<?php } ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php
				}
				?>
				<?php
				$components = carbon_get_post_meta(get_the_ID(), 'components', 'complex');
				if($components) {
				?>
					<div class="col-lg-4 componentsWrapper">
						<div class="title"><?php echo _e("Components", "ajaxsystems"); ?></div>
						<ul class="componentsList">
							<?php foreach($components as $component) { ?>
								<li>
									<div class="imgWrapper">
										<img class="svg" src="<?php echo $component["icon"]; ?>" alt="" />
									</div>
									<span><?php echo $component["title"]; ?></span>
								</li>
							<?php } ?>
							<?php
							$manual = carbon_get_post_meta( $pId, 'manual');
							if($manual) {
							?>
							<li>
								<div class="imgWrapper">
									<img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp6.png" alt="" />
								</div>
								<span><a href="<?php echo $manual; ?>" target="_blank"><?php _e("Manual", "ajaxsystems"); ?></a></span>
							</li>
							<?php
							}
							?>
						</ul>
					</div>
				<?php
				}
				?>
            </div>
        </div>
    </div>
</div>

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
$loop = new WP_Query( $args );
if($loop->have_posts()) {
?>
	<div class="container-fluid productPageSection4">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 title"><?php _e("Other products", "ajaxsystems"); ?></div>
                <div class="col-xl-12 otherProducts">
                    <?php
					$i=0;
					while ( $loop->have_posts() ) : $loop->the_post();
					?>
						<div class="item text-center">
							<a href="<?php echo get_post_permalink(); ?>">
								<?php
								if($i % 2 == 0)
								{
								    if (carbon_get_post_meta(get_the_ID(), 'slider_black', 'complex')) {
                                        $slides = carbon_get_post_meta(get_the_ID(), 'slider_black', 'complex');
                                    } else {
                                        $slides = carbon_get_post_meta(get_the_ID(), 'slider_white', 'complex');
                                    }
								}
								else
								{
                                    if (carbon_get_post_meta(get_the_ID(), 'slider_white', 'complex')) {
                                        $slides = carbon_get_post_meta(get_the_ID(), 'slider_white', 'complex');
                                    } else {
                                        $slides = carbon_get_post_meta(get_the_ID(), 'slider_black', 'complex');
                                    }
								}
								$image = $slides[0]["img"] ?? '';
								?>
								<div class="imgWrapper">
									<img src="<?=$image?>" alt="<?php echo get_the_title(); ?>" />
								</div>
								<div class="text"><?php echo get_the_title(); ?></div>
							</a>
						</div>
						<?php $i++; ?>
                    <?php
					endwhile;
					?>
                </div>
            </div>
        </div>
	</div>
<?php
}
wp_reset_query();
?>

<?php do_action( 'woocommerce_after_single_product' ); ?>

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

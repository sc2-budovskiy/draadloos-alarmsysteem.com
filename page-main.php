<?php
/*
Template Name: Home Page (Pattern1)
*/
?>

<?php get_header(); ?>

    <div class="container-fluid mainPageSection1">
        <div class="container">
            <div class="parallelogram"></div>
            <div class="row headerSlider">
                <?php
				$banners = carbon_get_post_meta( get_the_ID(), 'slider_top', 'complex' );
				if(!empty($banners)) {
					foreach($banners as $banner) {
					?>
						<div class="col-xl-12">
							<div class="row">
								<div class="col-xl-6 col-lg-7 descWrapper">
									<div class="title"><?php echo $banner["title"]; ?></div>
									<div class="subtitle"><?php echo $banner["subtitle"]; ?></div>
									<?php if($banner["video"]) { ?>
										<div>
											<a data-fancybox data-width="1280" data-height="720" class="playBtn btn" href="<?php echo $banner["video"]; ?>">
												<img class="svg circle" src="<?= get_template_directory_uri(); ?>/img/play-button.svg" alt="playBtn" />
												<img class="svg play" src="<?= get_template_directory_uri(); ?>/img/play.svg" alt="play" />
												<span><?php _e("Watch video", "ajaxsystems"); ?></span>
											</a>
										</div>
									<?php } ?>
								</div>
								<div class="col-xl-6 col-lg-4 imgWrapper">
									<img src="<?php echo $banner["background"]; ?>" alt="image" />
								</div>
							</div>
						</div>
					<?php
					}
				}
				?>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection1Addon">
        <div class="container">
            <div class="row">
				<?php
				$infoItems = carbon_get_post_meta( get_the_ID(), 'slider_addon', 'complex' );
				if(!empty($infoItems)) {
					foreach($infoItems as $item) {
					?>
						<div class="col-md-4 col-sm-6 item">
							<div class="imgWrapper">
								<img class="svg" src="<?php echo $item["image"]; ?>" alt="house" />
							</div>
							<div class="desc">
								<div class="title"><?php echo $item["title"]; ?></div>
								<div class="subtitle d-none d-lg-block"><?php echo $item["text"]; ?></div>
							</div>
							<div class="subtitle d-lg-none"><?php echo $item["text"]; ?></div>
						</div>
					<?php
					}
				}
				?>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection2">
        <div class="container">
            <div class="row">
				<h1 class="col-xl-12 heading1 text-center"><?php the_title(); ?></h1>
				<?php $newSystemsTitle = carbon_get_post_meta( get_the_ID(), 'new_systems_title'); ?>
                <div class="col-xl-12 heading1 text-center" data-wow-duration="2s"><?php echo $newSystemsTitle; ?></div>
                <div class="col-xl-12 colorSelect text-center" data-wow-delay="0.3s" data-wow-duration="2s">
                    <label for="changeColor" class="active black"><?php echo _e("Black", "ajaxsystems"); ?></label><input name="changeColor" value="1" class="checkbox" aria-invalid="false" id="changeColor" type="checkbox" /><label for="changeColor" class="white"><?php echo _e("White", "ajaxsystems"); ?></label>
                </div>
            </div>
        </div>
        <div class="container section2SliderWrapper">

            <?php
            $bSlides = carbon_get_post_meta( get_the_ID(), 'slider_black', 'complex' );
            if(!empty($bSlides)) { ?>
                <div class="row section2Slider black show">
                    <?php foreach($bSlides as $slide) {
					?>
						<div class="col-xl-12 text-center">
							<img src="<?php echo $slide["img"]; ?>" alt="" />
						</div>
					<?php } ?>
                </div>
            <?php } ?>

            <?php
            $wSlides = carbon_get_post_meta( get_the_ID(), 'slider_white', 'complex' );
            if(!empty($wSlides)) { ?>
                <div class="row section2Slider white <?= (empty($bSlides)) ? 'show' : '' ; ?>">
                    <?php foreach($wSlides as $slide) { ?>
						<div class="col-xl-12 text-center">
							<img src="<?php echo $slide["img"]; ?>" alt="" />
						</div>
					<?php } ?>
                </div>
            <?php }	?>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text text-center">
                    <?php $text = carbon_get_post_meta( get_the_ID(), 'below_slider'); ?>
					<?php echo $text; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection3">
        <div class="container">
            <div class="grayRect d-none d-lg-block"></div>
            <div class="row">
				<?php $advTitle = carbon_get_post_meta(get_the_ID(), 'advantages_title'); ?>
                <div class="col-xl-6 col-lg-7 col-md-8 heading1 wow fadeIn"><?php echo $advTitle; ?></div>
                <div class="col-lg-7 leftSide">
                    <div class="row">
                        <?php
						$delay = 0;
						$dStep = 0.15;
						$advantages = carbon_get_post_meta(get_the_ID(), 'advantages', 'complex');
						if(!empty($advantages)) {
							foreach($advantages as $item) {
							?>
								<div class="col-md-6 item wow fadeIn"<?php if($delay > 0) { ?> data-wow-delay="<?php echo $delay; ?>s"<?php } ?>>
									<div class="imgWrapper">
										<img class="svg" src="<?php echo $item["icon"]; ?>" alt="" />
									</div>
									<div class="desc">
										<div class="title"><?php echo $item["title"]; ?></div>
									</div>
									<div class="subtitle">
										<?php echo $item["text"]; ?>
									</div>
								</div>
								<?php $delay += $dStep; ?>
							<?php
							}
						}
						?>
                    </div>
                </div>
                <div class="col-lg-5 rightSide wow fadeIn">
                    <img class="wow fadeInUp" src="<?= get_template_directory_uri(); ?>/img/mainPage/section3imgMd.png" alt="section3img">
                    <div class="heading1"><?php _e("JEWELLERY TECHNOLOGY", "ajaxsystems"); ?></div>
                    <?php
					$jewellerInfo = carbon_get_post_meta(get_the_ID(), 'jeweller_info', 'complex');
					if(!empty($jewellerInfo)) {
						?>
						<ul>
							<?php
							foreach($jewellerInfo as $item) {
							?>
								<li>
									<?php echo wpautop($item["text"]); ?>
								</li>
							<?php
							}
							?>
						</ul>
						<?php
					}
					?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection4 wow fadeIn">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-9">
                    <div class="heading1 wow fadeInUp"><?php _e("JEWELLERY TECHNOLOGY", "ajaxsystems"); ?></div>
                    <?php $title = carbon_get_post_meta(get_the_ID(), 'jewellery_title'); ?>
					<div class="title wow fadeInUp"><?php echo $title; ?></div>
                    <?php $text = carbon_get_post_meta(get_the_ID(), 'jewellery_text'); ?>
					<div class="text wow fadeInUp">
                        <?php echo wpautop($text); ?>
                    </div>
                </div>
                <div class="col-lg-4 col-md-3 rightSide wow fadeIn" data-wow-delay="1s">
                    <?php $video = carbon_get_post_meta(get_the_ID(), 'jewellery_video'); ?>
					<div class="imgWrapper">
                        <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section4img.png" alt="img" />
                        <a data-fancybox data-width="1280" data-height="720" class="playBtn btn" href="<?php echo $video; ?>">
                            <img class="svg circle" src="<?= get_template_directory_uri(); ?>/img/play-button.svg" alt="playBtn" />
                            <img class="svg play" src="<?= get_template_directory_uri(); ?>/img/play.svg" alt="play" />
                            <span><?php _e("Watch video", "ajaxsystems"); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection5">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 heading1 text-center wow fadeInUp"><?php _e("STYLISH DESIGN", "ajaxsystems"); ?></div>
            </div>
            <div class="row section5SliderWrapper wow fadeInUp">
                <?php
				$slides = carbon_get_post_meta(get_the_ID(), 'slider_design', 'complex');
				if(!empty($slides)) {
				?>
					<div class="section5Slider">
						<?php foreach($slides as $slide) { ?>
							<div class="col-xl-12 itemWrapper text-center">
								<img src="<?php echo $slide["img"]; ?>" alt="" />
							</div>
						<?php } ?>
					</div>
				<?php
				}
				?>
            </div>
            <div class="row wow fadeInUp">
                <?php $text = carbon_get_post_meta(get_the_ID(), 'design_text'); ?>
				<div class="col-xl-12 text text-center">
                    <?php echo $text; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection6">
        <div class="container">
            <div class="row">
				<?php
				$delay = 0;
				$dStep = 0.3;
				$items = carbon_get_post_meta(get_the_ID(), 'other_advantages', 'complex');
				if(!empty($items)) {
					foreach($items as $item) {
						?>
						<div class="col-lg-4 item wow fadeInUp"<?php if($delay > 0) { ?> data-wow-delay="<?php echo $delay; ?>s"<?php } ?>>
							<div class="imgWrapper">
								<img class="svg" src="<?php echo $item["icon"]; ?>" alt="" />
							</div>
							<div class="desc">
								<div class="title"><?php echo $item["title"]; ?></div>
							</div>
							<div class="subtitle">
								<?php echo $item["text"]; ?>
							</div>
						</div>
						<?php
						$delay += $dStep;
					}
				}
				?>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection7">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 leftSide d-none d-lg-block">
                    <img class="wow fadeInLeft" src="<?= get_template_directory_uri(); ?>/img/mainPage/section7img1.jpg" alt="section7img1">
                    <img class="wow fadeInUp" src="<?= get_template_directory_uri(); ?>/img/mainPage/section7img2.png" alt="section7img2">
                </div>
                <div class="col-lg-8 rightSide">
                    <div class="heading1 wow fadeIn"><?php _e("AJAX APP", "ajaxsystems"); ?></div>
                    <?php $subtitle = carbon_get_post_meta(get_the_ID(), 'app_subtitle'); ?>
					<div class="subtitle wow fadeIn">
						<?php echo $subtitle; ?>
                    </div>
					<?php $text = carbon_get_post_meta(get_the_ID(), 'app_text'); ?>
                    <div class="text wow fadeIn">
                        <?php echo wpautop($text); ?>
                    </div>
                    <div class="row wow fadeIn">
                        <div class="col-xl-6 col-lg-5 col-md-6 textbottom">
                            <?php _e("The Ajax app is available for iOS and Android, as well as for Mac and PC.", "ajaxsystems"); ?>
                        </div>
                        <div class="col-xl-6 col-lg-7 col-md-6 storeWrapper">
                            <a href="https://apps.apple.com/nl/app/ajax-security-system/id1063166247" target="_blank"><img src="<?= get_template_directory_uri(); ?>/img/AppStore.jpg" alt="AppStore" /></a>
                            <a href="https://play.google.com/store/apps/details?id=com.ajaxsystems.pro" target="_blank"><img src="<?= get_template_directory_uri(); ?>/img/GooglePlay.jpg" alt="GooglePlay" /></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 leftSide d-lg-none">
                    <img class="wow fadeInLeft" src="<?= get_template_directory_uri(); ?>/img/mainPage/section7img1.jpg" alt="section7img1">
                    <img class="wow fadeInUp" src="<?= get_template_directory_uri(); ?>/img/mainPage/section7img2.png" alt="section7img2">
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection8">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 heading1 text-center wow fadeInUp"><?php _e("AJAX COMPONENTS", "ajaxsystems"); ?></div>
                <div class="col-xl-12 text-center subtitle wow fadeInUp"><?php _e("All AJAX components have a stylish and timeless design and are available in black or white", "ajaxsystems"); ?>
                </div>
            </div>
			<?php
			$args = array(
				'post_type'      => 'product',
				'posts_per_page' => 16,
				'tax_query' => array(
					array(
						'taxonomy' => 'product_cat',
						'terms'    => array(39),
						'operator' => 'NOT IN'
					),
					array(
						'taxonomy' => 'product_visibility',
						'terms'    => array('exclude-from-search','exclude-from-catalog'),
						'operator' => 'NOT IN'
					)
				)
			);
			$loop = new WP_Query( $args );
			woocommerce_product_loop_start();
			while ( $loop->have_posts() ) : $loop->the_post();
				global $product;
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			endwhile;
			woocommerce_product_loop_end();
			wp_reset_query();
			?>
            <div class="row d-sm-none catalogBtnWrapper">
                <div class="col-12">
                    <a href="<?php echo home_url() . "/catalog/"; ?>" class="btn btnBlack"><?php _e("Go to Catalog", "ajaxsystems"); ?></a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection9 wow fadeIn">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 heading1 text-center wow fadeInUp"><?php _e("INTERNATIONAL DISTINCTIONS 2017", "ajaxsystems"); ?></div>
                <div class="col-xl-12 subtitle text-center wow fadeInUp"><?php _e("Success is a journey, not a destination.", "ajaxsystems"); ?></div>
            </div>
            <div class="row section9Slider wow fadeInUp">
                <?php
				$awards = carbon_get_post_meta(get_the_ID(), 'awards_slider', 'complex');
				if(!empty($awards)) {
					foreach($awards as $item) {
					?>
						<div class="col-xl-12 item text-center">
							<div class="imgWrapper">
								<img src="<?php echo $item["img"]; ?>" alt="" />
							</div>
							<div class="title"><?php echo $item["title"]; ?></div>
							<div class="subtitle"><?php echo $item["subtitle"]; ?></div>
							<div class="text">
								<?php echo $item["text"]; ?>
							</div>
						</div>
					<?php
					}
				}
				?>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection10">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 heading1 text-center wow fadeInUp"><?php _e("YOU WANT TO ASK QUESTIONS?", "ajaxsystems"); ?></div>
                <div class="col-xl-12 subtitle text-center wow fadeInUp"><?php _e("We will contact you as soon as possible.", "ajaxsystems"); ?></div>
                <div class="col-xl-12 formQuestion text-center wow fadeInUp">
                    <div class="formBody">
						<?php echo dynamic_sidebar('contact-form'); ?>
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

<?php get_footer(); ?>

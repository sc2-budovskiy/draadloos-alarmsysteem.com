<?php
/*
Template Name: Installation Page (Pattern5)
*/
?>

<?php get_header(); ?>

    <div class="container-fluid installPageSection1">
        <div class="container">
            <div class="row">
                <?php
                $installation_title = carbon_get_the_post_meta('installation_title');
                if ($installation_title) { ?>
                    <div class="col-xl-12 text-center">
                        <h1 class="heading0"><?= $installation_title ?></h1>
                    </div>
                <?php }

                $installation_image_top = carbon_get_the_post_meta('installation_image_top');
                $installation_image_man = carbon_get_the_post_meta('installation_image_man');
                if ($installation_image_top) { ?>
                    <div class="col-xl-12 imgBlock">
                        <img class="back" src="<?= wp_get_attachment_url($installation_image_top); ?>"
                             alt="imageBg">
                        <?php if ($installation_image_man) { ?>
                            <img class="man d-none d-sm-block"
                                 src="<?= wp_get_attachment_url($installation_image_man); ?>" alt="manImg">
                        <?php } ?>
                    </div>
                <?php }
                $installation_text_below_image = carbon_get_the_post_meta('installation_text_below_image');
                if ($installation_text_below_image) { ?>
                    <div class="col-xl-12 imgBlockText">
                        <?= apply_filters('the_content', $installation_text_below_image); ?>
                    </div>
                <?php }
                $installation_info_block_text = carbon_get_the_post_meta('installation_info_block_text');
                if ($installation_info_block_text) { ?>
                    <div class="col-xl-12">
                        <div class="infoBlock">
                            <?= $installation_info_block_text ?>
                        </div>
                    </div>
                <?php }
                if ('' !== get_post()->post_content) { ?>
                    <div class="col-xl-12">
                        <div class="textBlock grayBottomBorder">
                            <?php the_content() ?>
							<?php
							$products = carbon_get_post_meta( get_the_ID(), "product" );
							$product = $products[0] ?? null;
							?>
							<?php if($product){ ?>
							<div class="text-center" style="margin-top:25px;">
								<form action="<?php echo home_url() . "/checkout/"; ?>" method="POST">
									<input type="hidden" name="add-to-cart" value="<?php echo $product; ?>" />
									<input type="hidden" name="quantity" value="1" />
									<button type="submit" class="btn btnBlack">Bestellen</span>
								</form>
							</div>
							<?php } ?>
                        </div>
                    </div>
                <?php }
				?>
				<?php
                $installation_items = carbon_get_the_post_meta('installation_items', 'complex');
                if ($installation_items) { ?>
                    <div class="col-xl-12 itemsWrapper">
                        <?php foreach ($installation_items as $installation_item) { ?>
                            <div class="row item grayBottomBorder">
                                <div class="col-md-3 d-none d-md-block imgItemBlock">
                                    <?php if ($installation_item['image']) { ?>
                                        <img src="<?= wp_get_attachment_url($installation_item['image']); ?>"
                                             alt="itemImg">
                                    <?php } ?>
                                </div>
                                <div class="col-md-9 textItemBlock">
                                    <?php if ($installation_item['image']) { ?>
                                        <img class="d-md-none"
                                             src="<?= wp_get_attachment_url($installation_item['image']); ?>"
                                             alt="itemImg">
                                    <?php } ?>
                                    <?php if ($installation_item['text']) { ?>
                                        <?= apply_filters('the_content', $installation_item['text']); ?>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php }
                $installation_notes = carbon_get_the_post_meta('installation_notes', 'complex');
                if ($installation_notes) { ?>
                    <div class="col-xl-12">
                        <div class="row noteBlock">
                            <?php foreach ($installation_notes as $installation_note) { ?>
                                <?php if ($installation_note['text']) { ?>
                                    <div class="col-sm-4 item">
                                        <?= $installation_note['text'] ?>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>

        </div>
    </div>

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

<?php get_footer(); ?>
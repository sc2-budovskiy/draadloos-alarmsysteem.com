<?php get_header(); ?>
	
	<div class="container-fluid orderPageSection1">
        <div class="container">
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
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

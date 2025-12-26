<div class="container footerSection">
    <div class="container">
        <div class="row">
            <div class="col-xl-4 col-lg-3 col-md-6 col-sm-6">
                <div class="logoWrapper">
					<?php
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					$logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
					?>
                    <a href="https://ajax.systems/where-to-buy-2/netherlands/resellers/" rel="nofollow" target="_blank"><img class="logo" src="<?php echo $logo[0]; ?>" alt="logo" /></a>
                </div>
                <div class="copyrightWrapper">
                    <p><?php _e("Copyright information text.", "ajaxsystems"); ?></p>
                    <p>© <?= date("Y"); ?> - <?php _e("All rights reserved.", "ajaxsystems"); ?></p>
                </div>
                <div class="labelsWrapper">
                    <a href="https://www.kiyoh.com/reviews/1045436/mr-beveiliging_nl" rel="nofollow" target="_blank"><img src="<?= get_template_directory_uri(); ?>/img/kiyoh.png" alt="kiyoh"></a>
                    <a href="https://www.keurmerk.info/nl/consumenten/webwinkel/?key=8857" rel="nofollow" target="_blank"><img src="<?= get_template_directory_uri(); ?>/img/webshop.png" alt="webshop"></a>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6 d-none d-lg-block">
                <div class="linksListWrapper">
                    <div class="title"><?php _e("Link", "ajaxsystems"); ?></div>
                    <?php wp_nav_menu(array(
                        'menu' => 'bottomMenu NL',
                        'depth' => 1,
                        'container' => false,
                        'menu_class' => 'linksList',
                        'walker' => new wp_bootstrap_navwalker())
					);?>
                </div>
                <div class="searchForm">
                    <div class="input-group">
                        <input class="form-control subscribe-email" placeholder="<?php _e("To subscribe, enter your e-mail", "ajaxsystems"); ?>" type="text" />
                        <span class="input-group-btn">
                            <button class="btn btnBlack subscribe-btn"><?php _e("Subscribe", "ajaxsystems"); ?></button>
                        </span>
                    </div>
					<div class="plugin-form">
						<?php //echo do_shortcode("[mailpoet_form id='1']"); ?>
					</div>
                </div>
            </div>
            <div id="contacts" class="col-xl-3 col-lg-3 col-md-6 col-sm-6 contactsWrapper">
                <div class="title"><?php _e("Contact details", "ajaxsystems"); ?></div>
				<?php $address = carbon_get_theme_option( 'address' ); ?>
                <div class="address"><?php echo $address; ?></div>
				<?php
				$phone = carbon_get_theme_option( 'phone' );
				$phones = explode("\r\n", $phone);
				?>
                <div class="phoneWrapper">
					<?php foreach($phones as $ph) { ?>
						<div><a class="phone" href="tel:<?php echo $ph; ?>"><?php echo $ph; ?></a></div>
                    <?php } ?>
                </div>
				<?php $email = carbon_get_theme_option( 'email' ); ?>
                <div class="emailWrapper">
					<a class="email" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
                </div>
				<?php $fax = carbon_get_theme_option( 'fax' ); ?>
                <div class="VAT"><?php echo $fax; ?></div>
            </div>
            <div class="col-md-12 d-lg-none menuWrapper">
                <div class="linksListWrapper">
                    <div class="title"><?php _e("Link", "ajaxsystems"); ?></div>
                    <?php wp_nav_menu(array(
                        'menu' => 'bottomMenu NL',
                        'depth' => 1,
                        'container' => false,
                        'menu_class' => 'linksList',
                        'walker' => new wp_bootstrap_navwalker())
					);?>
                </div>
                <div class="searchForm">
                    <div class="input-group">
                        <input class="form-control subscribe-email" placeholder="<?php _e("To subscribe, enter your e-mail", "ajaxsystems"); ?>" type="text" />
                        <span class="input-group-btn">
                            <button class="btn btnBlack subscribe-btn"><?php _e("Subscribe", "ajaxsystems"); ?></button>
                        </span>
                    </div>
					<div class="plugin-form">
						<?php echo do_shortcode("[mailpoet_form id='1']"); ?>
					</div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php wp_footer(); ?>
</div>
</body>
</html>

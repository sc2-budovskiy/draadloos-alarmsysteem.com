<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title(''); ?></title>
    <?php wp_head(); ?>
	<meta name="google-site-verification" content="7W0_tY1dOva5CKc5oQc7GwUNd-jKOrS9aNckUv4lXno" />
</head>
<body>
<div class="innerDiv">
	<?php
	$hnText = "";
	if(function_exists("pll_current_language")){
		$curLang = pll_current_language("slug");
		$hnText = carbon_get_theme_option( 'hot_news_' . $curLang );
	}
	?>
	<?php if($hnText) { ?>
		<div class="hot-news container">
			<div class="row">
				<div class="col-xl-8 col-lg-12">
					<div class="hn-text">
						<?php echo $hnText; ?>
					</div>
				</div>
				<div class="col-xl-4 col-lg-12 hn-labels">
					<div class="labelsWrapper">
						<a href="https://www.kiyoh.com/reviews/1045436/mr-beveiliging_nl" rel="nofollow" target="_blank"><img src="<?= get_template_directory_uri(); ?>/img/kiyoh.png" alt="kiyoh"></a>
						<a href="https://www.keurmerk.info/nl/consumenten/webwinkel/?key=8857" rel="nofollow" target="_blank"><img src="<?= get_template_directory_uri(); ?>/img/webshop.png" alt="webshop"></a>
					</div>
					<div class="hn-phone">
						<?php
						$phone = carbon_get_theme_option( 'phone' );
						$phones = explode("\r\n", $phone);
						$ph = $phones[0] ?? '';
						if(trim($ph)) {
							$ph = str_replace("Tel. nr. ", "", $ph);
							?>
							<a class="phone" href="tel:<?php echo $ph; ?>"><?php echo $ph; ?></a>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	<?php } ?>
    <nav class="navbar navbar-expand-lg navbarMainMenu" style="<?= (is_front_page()) ? 'background: none' : '' ; ?>">
        <div class="container">
            <a class="logoWrapper" href="<?php echo home_url(); ?>"><img class="logo" src="<?php header_image(); ?>" alt="logo"></a>
            <?php wp_nav_menu(array(
                'menu' => 'mainMenu',
                'depth' => 2,
                'container' => false,
                'menu_class' => 'navbar-nav mr-auto mainMenuMd d-lg-none d-none d-sm-block',
                'walker' => new wp_bootstrap_navwalker())
			); ?>
            <div class="cartBlock d-lg-none" onclick="location.href='<?php echo home_url() . "/checkout/"; ?>';">
                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/empty-shopping-cart.svg" alt="cart">
                <span class="count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                <?php echo WC()->cart->get_total(); ?>
                <div class="cartPopup">
                    <?php
					woocommerce_mini_cart();
					?>
                </div>
            </div>
			<?php
			/*if(function_exists("pll_the_languages")) {
				$langList = pll_the_languages(array('raw'=>1));
				if(!empty($langList)) {
				?>
				<select class="selectpicker langSelect d-lg-none" data-width="fit">
					<?php foreach($langList as $lang) { ?>
						<option data-content='<?php echo strtoupper($lang["slug"]); ?>' value='<?php echo $lang["url"]; ?>'<?php if($lang["current_lang"]){ ?> selected="selected"<?php } ?>><?php echo strtoupper($lang["slug"]); ?></option>
					<?php } ?>
				</select>
				<?php
				}
			}*/
			?>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarMainMenu" aria-controls="navbarMainMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse flex-column mainMenuWrapper" id="navbarMainMenu">
                <div class="closeBurger d-lg-none">
                    <img class="svg" src="<?= get_template_directory_uri(); ?>/img/close_burger.svg" alt="close">
                </div>
                <?php wp_nav_menu(array(
                    'menu' => 'mainMenu',
                    'depth' => 3,
                    'container' => false,
                    'menu_class' => 'navbar-nav mr-auto mainMenu',
                    'walker' => new wp_bootstrap_navwalker())
				); ?>
                <div class="contactsWrapper d-lg-none">
                    <div class="title"><?php _e("Contact details", "ajaxsystems"); ?></div>
					<?php $address = carbon_get_theme_option( 'address' ); ?>
                    <div class="address"><?php _e("Maatschappelijke zetel:", "ajaxsystems"); ?> <?php echo $address; ?></div>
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
            </div>
            <div class="cartBlock d-none d-lg-block" onclick="location.href='<?php echo home_url() . "/checkout/"; ?>';">
                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/empty-shopping-cart.svg" alt="cart">
                <span class="count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                <?php echo WC()->cart->get_total(); ?>
                <div class="cartPopup">
					<?php
					woocommerce_mini_cart();
					?>
                </div>
            </div>
			<?php
			/*if(function_exists("pll_the_languages")) {
				$langList = pll_the_languages(array('raw'=>1));
				if(!empty($langList)) {
				?>
				<select class="selectpicker langSelect d-none d-lg-block" data-width="fit">
					<?php foreach($langList as $lang) { ?>
						<option data-content='<?php echo strtoupper($lang["slug"]); ?>' value='<?php echo $lang["url"]; ?>'<?php if($lang["current_lang"]){ ?> selected="selected"<?php } ?>><?php echo strtoupper($lang["slug"]); ?></option>
					<?php } ?>
				</select>
				<?php
				}
			}*/
			?>
        </div>
    </nav>

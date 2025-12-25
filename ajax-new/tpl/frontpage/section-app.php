<?php

/**/
/**/
/* ------- SECTION APP ------- */
/**/
/**/

function mr_section_app( &$arr ) {
	$html = '';

	if( array_key_exists( 'sec_app' , $arr ) ) {

		$arr_app = $arr['sec_app'];

		$app_img = isset( $arr_app['subsec_images']['image_bg'] ) ? $arr_app['subsec_images']['image_bg'] : '';

		$app_title = isset( $arr_app['subsec_content']['title'] ) ? $arr_app['subsec_content']['title'] : '';
		$app_tagline = isset( $arr_app['subsec_content']['tagline'] ) ? $arr_app['subsec_content']['tagline'] : '';
		$app_text = isset( $arr_app['subsec_content']['text'] ) ? $arr_app['subsec_content']['text'] : '';

		$app_button_text = isset( $arr_app['subsec_button']['button_text'] ) ? $arr_app['subsec_button']['button_text'] : '';
		$app_button_link = isset( $arr_app['subsec_button']['button_link'] ) ? $arr_app['subsec_button']['button_link'] : '';

		$app_button_google_play = isset( $arr_app['subsec_shop_buttons']['button_google_play'] ) ? $arr_app['subsec_shop_buttons']['button_google_play'] : '';
		$app_google_play_link = isset( $arr_app['subsec_shop_buttons']['google_play_link'] ) ? $arr_app['subsec_shop_buttons']['google_play_link'] : '';

		$app_button_apple_store = isset( $arr_app['subsec_shop_buttons']['button_apple_store'] ) ? $arr_app['subsec_shop_buttons']['button_apple_store'] : '';
		$app_apple_store_link = isset( $arr_app['subsec_shop_buttons']['apple_store_link'] ) ? $arr_app['subsec_shop_buttons']['apple_store_link'] : '';

		$html .= '
		<section id="section_app" class="section section-app">
			<div class="animarker one"></div>
			<div class="container">
				<div class="row g-0 row-intro">
					<div class="col-title col-12">
						<h1 class="section-title">' . $app_title . '</h1>
					</div>
					<div class="col-summary col-md-8 offset-md-2">
						<div class="col-inner">
							<p>' . $app_tagline . '</p>
						</div>
					</div>
					<div class="col-image col-12">
						<div class="col-inner">
							<div class="image-cont">
								<img class="image" src="' . $app_img . '" alt="" />
							</div>
						</div>
					</div>
				</div>
				<div class="row-content row">
					<div class="col-right col-md-7 order-md-last">
						<div class="col-inner col-text">
							' . $app_text . '
						</div>
					</div>
					<div class="col-store-btns col-left col-md-5 order-md-first">
						<div class="col-inner">
							<div class="store-btns d-flex">
								<div class="store-btn google">
									<a href="' . $app_google_play_link . '"><img class="image" src="' . $app_button_google_play . '" alt="Get it on Google Play" /></a>
								</div>
								<div class="store-btn apple">
									<a href="' . $app_apple_store_link . '"><img class="image" src="' . $app_button_apple_store . '" alt="Download on the App Store" /></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>';
	}
	echo $html;
}
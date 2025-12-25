<?php

/**/
/**/
/* ------- SECTION HEADER (TOP BAR 1 & 2 + MENU + MAIN SLIDER) ------- */
/**/
/**/

function mr_section_header( &$arr ) {
	$html = '';

	if( array_key_exists( 'sec_slider_main' , $arr ) ) {

		//echo dale( $arr['sec_footer'] );
		//echo dale( $arr );

		$html .= '
		<section id="section_header" class="container-fluid section section-header d-lg-flex flex-column">
			<div class="container top-bar px-0">';

			/* ------- TOOLBAR 1 ------- */

			if( array_key_exists( 'sec_top_bar_1' , $arr ) ) {

				$arr_tb1 = $arr['sec_top_bar_1'];
				$hidden = $arr_tb1['settings']['hidden'] ?? false;
				$bg = $arr_tb1['settings']['bg'] ? ' style="background:' . $arr_tb1['settings']['bg'] . ';"' : '';

				$tb1_logos = $arr_tb1['logos'] ?? null;
				$tb1_logos_logo = $tb1_logos_link = $tb1_logos_text = $tb1_logos_class = '';

				$tb1_mc_icons = $arr_tb1['minicart_icons'] ?? null;
				$tb1_mc_icon_quantity = $tb1_mc_icon_amount = null;

				/*
				echo dale( isset( $tb1_logos[0]['text'] ) and !empty( $tb1_logos[0]['text'] ) , '444' );
				echo dale( $tb1_logos );
				*/

				if( !$hidden ) {

					$html .= '
					<div class="row g-0 tb-1">
						<div class="col-12">
							<div class="info-band d-flex justify-content-between ps-sm-3 ps-lg-0"' . $bg . '>';

								if( $tb1_logos ) {

									foreach( $tb1_logos as $key => $el ) {

										$tb1_logos_logo = $el['logo'] ?? false;
										$tb1_logos_link = $el['link'] ? 'https://www.' . $el['link'] : false;
										$tb1_logos_text = $el['text'] ?? false;
										$tb1_logos_class = $el['class'] ?? false;

										$html .= '
										<div class="d-none d-sm-flex ' . $tb1_logos_class . '">
											<a class="link" href="' . $tb1_logos_link . '">
												<span class="img-wrapper">
													<img class="image" src="' . $tb1_logos_logo . '" alt="Foto van ' . $tb1_logos_text . '" />
												</span>';
												
												if( $tb1_logos_text ) {
													$html .= '
													<span class="text d-none d-md-inline-block">
														' . $tb1_logos_text . '
													</span>';
												}

											$html .= '
											</a>
										</div>';
									}
								}

								$checkout_page_id = wc_get_page_id( 'checkout' );
								$checkout_page_url = $checkout_page_id ? get_permalink( $checkout_page_id ) : '';

								if( $tb1_mc_icons ) {
									$tb1_mc_icon_quantity = $tb1_mc_icons['quantity'] ?? 'check-square';
									$tb1_mc_icon_amount = $tb1_mc_icons['amount'] ?? 'check-square';
									$tb1_mc_icon_title = $tb1_mc_icons['title'] ?? false;
								}

								$html .= '
								<div id="mini_cart_link" class="mini-cart-link d-flex">
									<a class="mini-cart-wrapper px-2 px-md-3 px-xl-4" rel="noindex,nofollow" href="' . $checkout_page_url . '">';

										if( $tb1_mc_icon_title ) {
											$html .= '
											<span class="description me-2 d-none d-lg-inline-block">
												' . $tb1_mc_icon_title . '
											</span>';
										}

										$html .= '
										<span class="quantity">
											<span class="icon"><i class="fa-solid fa-basket-shopping"></i></span>
											<span class="text">' . WC()->cart->get_cart_contents_count() . '</span>
										</span>
										<span class="amount">
											<span class="icon"><i class="fa-solid fa-money-bill"></i></span>
											<span class="text">' . WC()->cart->get_total() . '</span>
										</span>
									</a>
								</div>
							</div>
						</div>
					</div>';
				}
			} // if( array_key_exists( 'sec_top_bar_1' , $arr ) )

				/* ------- TOOLBAR 2 ------- */

			if( array_key_exists( 'sec_top_bar_2' , $arr ) ) {

				$arr_tb2 = $arr['sec_top_bar_2'] ?? false;
				$trust_links = $arr_tb2['trust_links'] ?? false;

				$tr_class = $tr_link = $tr_alt = $tr_image = false;

				$html .= '
				<div class="row g-0 tb-2">
					<div class="col-12">
						<div class="top-bar-content d-flex justify-content-between ps-md-3 ps-lg-0">
							<div class="hamburger-button d-block d-lg-none ms-2">
								<div class="inner">
									<i class="icon open fa-solid fa-bars"></i>
									<i class="icon close fa-solid fa-x"></i>
								</div>
							</div>
							<div class="logo-main d-flex">
								<a class="link" href="' . get_bloginfo( 'url' ) . '">
									<img class="logo image" src="' . df_logo2 . '" alt="" />
								</a>
							</div>
							<div class="hours d-none d-lg-flex">
								<ul class="hours-wrapper">
									<li>Bestel voor <strong>23:59 uur</strong>, morgen gratis <strong>bezorgd</strong>.</li>
									<li><strong>Gratis Service</strong> en support met <strong>*2 jaar garantie</strong>.</li>
								</ul>
							</div>
							<div class="badges d-none d-md-flex">';

							if( $trust_links ) {
								foreach( $trust_links as $tr ) {
									$tr_class = $tr['class'] ?? false;
									$tr_link = $tr['link'] ?? false;
									$tr_alt = $tr['alt'] ?? false;
									$tr_image = $tr['logo'] ?? false;

									$html .= '
									<a class="link ' . $tr_class . '" href="' . $tr_link . '">
										<img class="image" src="' . $tr_image . '" alt="' . $tr_alt . '" />
									</a>';
								}
							}

							$html .= '
							</div>
							<div class="phone d-none d-md-flex flex-column px-3 justify-content-center">
								<p class="text">Hulp nodig?</p>
								<a class="link" href="tel:0252-823100">
									<span class="icon me-1">
										<i class="fa-solid fa-circle-phone-hangup"></i>
									</span>
									<span class="number">0252-823100</span>
								</a>
							</div>
						</div>
					</div>
				</div>';

			} // if( array_key_exists( 'sec_top_bar_2' , $arr ) )

			$html .= '
			</div>';

			/* ------- MAIN MENU ------- */

			$html .= '
			<div class="container menu main-menu cont-100pc">
				<div class="row g-0">
					<div class="col-12">
						<div class="menu-content">';
							$html .= wp_nav_menu( array(
								'menu' => 'mainMenu',
								'depth' => 5,
								'container' => false,
								'menu_class' => 'menu-wrapper d-flex flex-column flex-lg-row',
								'walker' => new MR_Nav_Menu_Main(),
								'echo' => false,
							));
						$html .= '
						</div>
					</div>
				</div>
			</div>';

			/* ------- MAIN SLIDER ------- */

			$html .= '
			<div class="container slider-main flex-fill">
				<div class="row g-0">
					<div class="col-12 columna">
						<div class="swiper">
							<div class="swiper-wrapper">
								' . mr_slider_content_loop() . '
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="nav-btn prev"></div>
			<div class="nav-btn next"></div>
		</section>';
	}

	echo $html;
}

function mr_slider_content_loop() {
	global $mr_rows;

	$html = '';

	if( array_key_exists( 'sec_slider_main' , $mr_rows ) ) {
		$arr_sec_slider_main = $mr_rows['sec_slider_main'];

		foreach( $arr_sec_slider_main['slides'] as $v ) {
			$html .= '
			<div class="swiper-slide">
				<div class="slide-inner container sec-100pc">
					<div class="row g-0">
						<div class="col-md-12 col-lg-5 offset-lg-1">
							<div class="content-wrapper">
								<div class="mini-cont">
									<img class="image d-lg-none" src="' . $v['floating_image'] . '" alt="Image: ' . $v['title'] . '" />
									<h2 class="title">' . $v['title'] . '</h2>
									' . $v['content'] . '
									<a class="button btn-header" href="' . $v['button_link'] . '">' . $v['button_text'] . '</a>
								</div>
							</div>
						</div>
						<div class="col-lg-3 offset-lg-2 d-none d-lg-block">
							<div class="image-wrapper _mx-4">
								<img class="image d-block position-absolute top-50 start-50 translate-middle" src="' . $v['floating_image'] . '" alt="Image: ' . $v['title'] . '" />
							</div>
						</div>
					</div>
				</div>
			</div>';
		}
	}

	return $html;
}

function mr_main_menu() {
	$main_menu = wp_nav_menu( array(
		'menu' => 'mainMenu',
		'depth' => 5,
		'container' => false,
		'menu_class' => 'menu-wrapper d-flex flex-column flex-lg-row',
		'walker' => new MR_Nav_Menu_Main(),
		'echo' => false,
	));

	$shop_li = '
	<a id="_mini_cart_link" class="mini-cart-link" data-izimodal-open="#ssss">
		<span class="">
			<i class="fa-solid fa-cart-shopping"></i>
			' . WC()->cart->get_cart_contents_count() . '
		</span>
		<span class="">' . WC()->cart->get_total() . '</span>
	</a>';

	$submenu = wc_get_template_html( 'cart/mini-cart.php' );
	$menu = preg_replace( "/(<a(.*)\[mr-cart-info\].*?<\/a>)/i" , $shop_li , $main_menu );

	return $menu;
}
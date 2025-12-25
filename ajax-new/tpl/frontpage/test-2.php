<?php

function mr_section_footer_test_2( &$arr ) {

	$html = '';

	if( array_key_exists( 'sec_footer' , $arr ) ) {

		// subsections
		$cl = $arr['sec_footer']['column_left'] ?? false;
		$cc = $arr['sec_footer']['column_center'] ?? false;
		$cr = $arr['sec_footer']['column_right'] ?? false;

		// Column Left
		$logo = $cl['subsec_logo']['logo_image'] ?? false;
		$logo_link = $cl['subsec_logo']['logo_link'] ? $cl['subsec_logo']['logo_link'] . ' ' : false;
		$copy_content = $cl['subsec_copyright']['content'] ?? false;
		$copy_logo = $cl['subsec_copyright']['logo'] ?? false;
		$trust_links = $cl['subsec_trust_links'] ?? false;

		// Column Center

		$menu_title = $cc['subsec_menu']['menu_title'] ?? false;
		$menu_name = $cc['subsec_menu']['menu_name'] ?? 'mainMenu';

		$subscription_title = $cc['subsec_subscription']['title'] ?? 'Inschrijven';
		$subscription_placeholder = $cc['subsec_subscription']['placeholder'] ?? 'To subscribe, enter your e-mail';
		$subscription_text = $cc['subsec_subscription']['text'] ?? false;
		$subscription_button_text = $cc['subsec_subscription']['button_text'] ?? 'Subscribe';
		$subscription_mailpoet_id = $cc['subsec_subscription']['mailpoet_id'] ?? false;
		$subscription_bg = $cc['subsec_subscription']['bg'] ?? false;

		// Column Right

		$contact = $cr['subsec_contact_data'] ?? false;

		$address_hidden = $contact['group_address']['hidden'] ?? false;
		$address_text = $contact['group_address']['text'] ?? false;
		$address_icon = $contact['group_address']['icon'] ?? false;

		$email_hidden = $contact['group_email']['hidden'] ?? false;
		$email_text = $contact['group_email']['text'] ?? false;
		$email_icon = $contact['group_email']['icon'] ?? false;

		$phone_hidden = $contact['group_phone']['hidden'] ?? false;
		$phone_number = $contact['group_phone']['number'] ?? false;
		$phone_icon = $contact['group_phone']['icon'] ?? 'hey';

		$hidden_count = $col_width = '';
		$hid = 0;

		if( $contact ) {
			foreach( $contact as $cont ) {
				$hid += ( $cont['hidden'] and $cont['hidden'] == 1 ) ?? false;
			}

			$hidden_count = $hid;
		}

		$colw = $hidden_count;
		$col_width = 12 / (3 - $hidden_count);
		$col_width = 'col-md-' . $col_width . ' mb-3 mb-md-0';

		$data_inner_class = 'inner d-lg-flex __t-444';
		$data_icon_class = '';
		$data_icon_class = 'me-lg-2';
		
		$menu_cols_width = [ 6 , 6 ];
		$menu_inner_class = 'flex-fill text-center text-lg-start';
		$menu_class = 'menu-bottom';
		$menu_title_class = 'menu-title mb-3';



		$html .= '
		<section id="sec_footer" class="sec-footer">
			<div class="container footer-top py-4 p-lg-0">
				<div class="row g-0 align-items-stretch">
					<div class="col-lg-3 mb-4 mb-md-0">
						<div class="logo-wrapper d-md-flex pe-lg-3 py-lg-5 py-md-3">
							<a class="link __pe-lg-3" href="' . get_bloginfo( 'url' ) . '">
								<img class="image" src="' . $logo . '" alt="" />
							</a>
						</div>
					</div>
					<div class="col-lg-9 ps-lg-4 ps-xl-5">
						<div class="row data-wrapper align-items-md-stretch py-lg-5 py-md-3 text-center text-lg-start">';
						if( !$address_hidden ) {
							$html .= '
							<div class="' . $col_width . '">
								<div class="' . $data_inner_class . '">
									<i class="icon fa-solid fa-' . $address_icon . ' ' . $data_icon_class . '"></i>
									<p class="text">' . $address_text . '</p>
								</div>
							</div>';
						}

						if( !$email_hidden ) {
							$html .= '
							<div class="' . $col_width . '">
								<div class="' . $data_inner_class . '">
									<i class="icon fa-solid fa-' . $email_icon . ' ' . $data_icon_class . '"></i>
									<p class="text">
										' . $email_text . '
									</p>
								</div>
							</div>';
						}

						if( !$phone_hidden ) {
							$html .= '
							<div class="' . $col_width . '">
								<div class="' . $data_inner_class . '">
									<i class="icon fa-solid fa-' . $phone_icon . ' ' . $data_icon_class . '"></i>
									<p class="text">' . $phone_number . '</p>
								</div>
							</div>';
						}
						$html .= '
						</div>
					</div>
				</div>
			</div>
			<div class="container footer-center">
				<div class="row g-0">
					<div class="col-trust col-12 d-flex justify-content-center py-4">';

					if( $trust_links ) {
						foreach( $trust_links as $tr ) {
							$html .= '
							<div class="trust-link-wrapper">
								<a class="link" href="' . $tr['link'] . '">
									<img class="image" src="' . $tr['image'] . '" alt="" />
								</a>
							</div>';
						}
					}

					$html .= '
					</div>
				</div>
			</div>
			<div class="container footer-bottom pt-5 p-lg-0">
				<div class="row g-0 align-items-stretch">
					<div class="col-lg-' . $menu_cols_width[0] . ' col-menu pb-5 pb-lg-0">
						<div class="menus-container d-sm-flex py-lg-5">
							<div class="' . $menu_inner_class . '">
								<h2 class="' . $menu_title_class . '">Learn more</h2>';

								$bottom_menu = wp_nav_menu( array(
									'menu' => 'mainMenu',
									'depth' => 1,
									'container' => false,
									'menu_class' => $menu_class,
									//'walker' => new MR_Nav_Menu_Bottom(),
									'echo' => false,
									'bs_class' => 'col',
									'link_class' => 'link',
								));

								$html .= $bottom_menu;

							$html .= '
							</div>
							<div class="' . $menu_inner_class . '">
								<h2 class="' . $menu_title_class . ' mt-4 mt-sm-0">MR-Beveiliging Support</h2>';

								$bottom_menu_2 = wp_nav_menu( array(
									'menu' => $menu_name,
									'depth' => 1,
									'container' => false,
									'menu_class' => $menu_class,
									//'walker' => new MR_Nav_Menu_Bottom(),
									'echo' => false,
									'bs_class' => 'col',
									'link_class' => 'link',
								));

								$html .= $bottom_menu_2;

							$html .= '
							</div>
						</div>
					</div>
					<div class="col-lg-' . $menu_cols_width[1] . ' col-subscription">
						<div class="inner subscription p-lg-4 py-4 text-center text-lg-start">
							<h2 class="title mb-4">' . $subscription_title . '</h2>
							<div class="subscription-form-wrapper input-group">
								<input type="text" class="form-control subscribe-email" placeholder="' . $subscription_placeholder . '">
								<button class="btn btn-outline-secondary subscribe-btn" type="button" id="button-addon2">' . $subscription_button_text . '</button>
							</div>';
							if( $subscription_text ) {
								$html .= '
								<p class="text text-center text-lg-start mt-4">' . $subscription_text . '</p>';
							}
							$html .= '
							<div class="plugin-form">
								' . do_shortcode('[mailpoet_form id="' . $subscription_mailpoet_id . '"]') . '
							</div>
							<div class="bg">
								<img class="image" src="' . $subscription_bg . '" alt="" />
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container footer-copyright">
				<div class="row g-0">
					<div class="col-12">
						<div class="inner copyright py-4 text-center">
							<p class="line mb-2">
								&copy; ' . date('Y') . ' - 
								<span class="logo-mr-beveiliging">
									<a class="link href="' . get_bloginfo( 'url' ) . '">
										<img class="image" src="' . $copy_logo . '" alt="" />
									</a>
								</span>
							</p>
							<div class="description">
								' . $copy_content . '
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>';

		echo $html;

		//echo dale( $trust_links , '444' );
	}

}
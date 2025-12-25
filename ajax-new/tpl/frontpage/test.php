<?php

/**/
/**/
/* ------- FOOTER ------- */
/**/
/**/

function mr_section_footer_test( &$arr ) {

	//global $arr;

	$html = '';

	if( array_key_exists( 'sec_footer' , $arr ) ) {

		// subsections
		$cl = $arr['sec_footer']['column_left'] ?? false;
		$cc = $arr['sec_footer']['column_center'] ?? false;
		$cr = $arr['sec_footer']['column_right'] ?? false;

		// Column Left
		$logo = $cl['subsec_logo']['logo_image'] ?? false;
		$logo_link = $cl['subsec_logo']['logo_link'] ?? false;
		$copy_content = $cl['subsec_copyright']['content'] ?? false;
		$copy_logo = $cl['subsec_copyright']['logo'] ?? false;
		$trust_links = $cl['subsec_trust_links'] ?? false;

		// Column Center

		$menu_title = $cc['subsec_menu']['menu_title'] ?? false;
		$menu_name = $cc['subsec_menu']['menu_name'] ?? 'mainMenu';

		$subscription_title = $cc['subsec_subscription']['title'] ?? 'Subscribe';
		$subscription_placeholder = $cc['subsec_subscription']['placeholder'] ?? 'To subscribe, enter your e-mail';
		$subscription_button_text = $cc['subsec_subscription']['button_text'] ?? 'Subscribe';
		$subscription_mailpoet_id = $cc['subsec_subscription']['mailpoet_id'] ?? false;

		// Column Right

		$contact = $cc['subsec_contact_data'] ?? false;

		$address_text = $contact['subsec_contact_data']['group_address']['text'] ?? false;
		$address_icon = $contact['subsec_contact_data']['group_address']['icon'] ?? false;

		$email_text = $contact['subsec_contact_data']['group_email']['text'] ?? false;
		$email_icon = $contact['subsec_contact_data']['group_email']['icon'] ?? false;

		$phone_numbers = $contact['subsec_contact_data']['group_phone']['numbers'] ?? false;
		$phone_icon = $contact['subsec_contact_data']['group_phone']['icon'] ?? false;






		$html .= '
		<section id="section_footer" class="section-footer">
		<div class="container">
			<div class="row __g-0">
				<div class="col-lg-3 col-left">
					<div class="inner text-center text-lg-start">
						<div class="logo-wrapper">
							<a class="' . $logo_link . '" href="' . get_bloginfo( 'url' ) . '">
								<img class="image" src="' . $logo . '" alt="" />
							</a>
						</div>
						<div class="description">
							' . $copy_content . '
						</div>
						<div class="copyright">
							<p>
								&copy; ' . date('Y') . ' - 
								<span class="logo-mr-beveiliging">
									<img class="image" src="' . $copy_logo . '" alt="" />
								</span>
							</p>
						</div>';

						if( $trust_links ) {
							$html .= '
							<div class="badges">
								<div class="badges d-flex justify-content-center">';

								foreach( $trust_links as $trust ) {
									$class = $trust['class'] ? $trust['class'] . ' ' : null;

									$html .= '
									<a class="' . $class . 'link p-2" href="' . $trust['link'] . '">
										<img class="image" src="' . $trust['image'] . '" alt="" />
									</a>';
								}

								$html .= '
								</div>
							</div>';
						}

						$html .= '
					</div>
				</div>
				<div class="col-lg-6 col-center">
					<div class="inner">
						<div class="menu-bottom p-3">';

						if( $menu_title ) {
							$html .= '
							<h2 class="title">'. $menu_title .'</h2>';
						}

							$html .= '
							<div class="row g-3 row-cols-1 row-cols-sm-2 __justify-content-center __text-center">';

								$bottom_menu = wp_nav_menu( array(
									'menu' => $menu_name,
									'depth' => 0,
									'container' => false,
									'menu_class' => 'menu-wrapper',
									'items_wrap'        => '%3$s',
									'walker' => new MR_Nav_Menu_Bottom(),
									'echo' => false,
									'bs_class' => 'col',
									'link_class' => 'link',
								));
								
								$html .= $bottom_menu;

							$html .= '
							</div>
						</div>
						<div class="subscription-form">
							<div class="input-group">
								<input class="form-control subscribe-email" placeholder="' . $subscription_placeholder . '" type="text" />
								<span class="input-group-btn">
									<button class="btn subscribe-btn">' . $subscription_button_text . '</button>
								</span>
							</div>';

							if( $subscription_mailpoet_id ) {
								$html .= '
								<div class="plugin-form">
									' . do_shortcode('[mailpoet_form id="' . $subscription_mailpoet_id . '"]') . '
								</div>';
							}

		/*
		$contact = $cc['subsec_contact_data'] ?? false;

		$address_text = $contact['subsec_contact_data']['group_address']['text'] ?? false;
		$address_icon = $contact['subsec_contact_data']['group_address']['icon'] ?? false;

		$email_text = $contact['subsec_contact_data']['group_email']['text'] ?? false;
		$email_icon = $contact['subsec_contact_data']['group_email']['icon'] ?? false;

		$phone_numbers = $contact['subsec_contact_data']['group_phone']['numbers'] ?? false;
		$phone_icon = $contact['subsec_contact_data']['group_phone']['icon'] ?? false;
		*/

							$html .= '
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-right">
					<div class="inner">
						<h2>' . __( 'Contact details' , 'ajaxsystems' ) . '</h2>
						<div class="data">
							' . mr_data_footer('address email phone fax') . '
						</div>
					</div>
				</div>
			</div>
		</div>
		</section>';

		echo $html;

		//echo dale( $arr['sec_footer']['column_left'] );
	}
}
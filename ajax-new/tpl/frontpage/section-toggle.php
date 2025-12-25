<?php

	/**/
	/**/
	/* ------- SECTION TOGGLE ------- */
	/**/
	/**/

function mr_section_toggle( &$arr ) {
	$html = '';

	if( array_key_exists( 'sec_toggle' , $arr ) ) {
		$sec_toggle = $arr['sec_toggle']['subsec_title_content'];

		$html .= '
		<section id="section_toggle" class="container-fluid section section-toggle">
			<div class="container">
				<h1 class="section-title">' . $sec_toggle['title'] . '</h1>
				<p class="section-subtitle">' . $sec_toggle['tagline'] . '</p>
				<div class="row g-0 items">
					<div class="col-md-10 offset-md-1">
					<div class="checkbox-container">
						<label class="switch" id="toggle_switch_wrapper">
							<input type="checkbox" id="toggle_switch" checked="checked">
							<span class="slider"></span>
							<span class="color black">Zwart</span>
							<span class="color white">Wit</span>
						</label>
					</div>
					</div>
					<div class="col-12 col-lg-10 offset-lg-1">
						<div class="swiper">
							<div class="swiper-wrapper">
								' . mr_section_toggle_loop() . '
								' . mr_section_toggle_loop( 'white' ) . '
							</div>
						</div>
					</div>
					<div class="col-12 offset-0 col-md-10 col-lg-8 offset-md-1 offset-lg-2 col-text">
						<div class="col-inner">
							' . $sec_toggle['content'] . '
						</div>
					</div>
				</div>
			</div>
		</section>';
	}

	echo $html;
}

function mr_section_toggle_loop( $color = 'black' ) {
	global $arr;

	$html = $img = $img_name = $name = $button_text = $link = '';
	$arr_sec_toggle = $subsec = array();
	$color_version = $color . '_version';

	if( is_array( $arr ) ) {
		$html .= '
		<div class="row g-0 items color-' . $color . ' swiper-slide" id="color_' . $color . '">';

		if( array_key_exists( 'sec_toggle' , $arr ) ) {
			$arr_sec_toggle = $arr['sec_toggle'];

			if( array_key_exists( 'subsec_categories' , $arr_sec_toggle ) ) {
				$subsec = $arr['sec_toggle']['subsec_categories'];

				foreach( $subsec as $v ) {
					$img = $v['images'][$color_version];
					$img_name = basename( $img, ".png" );
					$name = $v['general_data']['category_name'];
					$button_text = $v['general_data']['button_text'];
					$link = get_term_link( $v['general_data']['button_link'] );
					if(is_wp_error($link)) {
						$link = "#";
					}

					$html .= '
					<div class="col-md-4 columna item-' . $img_name . '">
						<div class="mini-cont">
							<a class="image-wrapper" href="' . $link . '">
								<img class="image" src="' . $img . '" alt="Image: ' . $name . '" />
							</a>
							<div class="content-wrapper">
								<h2 class="title">' . $name . '</h2>
								<a class="button btn-header" href="' . $link . '">' . $button_text . '</a>
							</div>
						</div>
					</div>';
				}
			}
		}

		$html .= '
		</div>';
	}

	return $html;
}
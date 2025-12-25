<?php

	/**/
	/**/
	/* ------- SECTION DESIGN ------- */
	/**/
	/**/


function mr_section_design( &$arr ) {
	$html = '';

	if( array_key_exists( 'sec_design' , $arr ) ) {

		$arr_design = $arr['sec_design'];

		$design_title = isset( $arr_design['subsec_content']['title'] ) ? $arr_design['subsec_content']['title'] : '';
		$design_tagline = isset( $arr_design['subsec_content']['tagline'] ) ? $arr_design['subsec_content']['tagline'] : '';
		$design_text = isset( $arr_design['subsec_content']['text'] ) ? $arr_design['subsec_content']['text'] : '';
		
		$design_button_text = isset( $arr_design['subsec_button']['button_text'] ) ? $arr_design['subsec_button']['button_text'] : '';
		$design_button_link = isset( $arr_design['subsec_button']['button_link'] ) ? $arr_design['subsec_button']['button_link'] : '';

		$design_img_front = isset( $arr_design['subsec_images']['image_front'] ) ? $arr_design['subsec_images']['image_front'] : '';
		$design_img_back = isset( $arr_design['subsec_images']['image_back'] ) ? $arr_design['subsec_images']['image_back'] : '';

		$html .='
		<section id="section_design" class="section section-design">
			<div class="animarker one"></div>
			<div class="end"></div>
			<div class="container sec-100pc">
				<div class="row g-0 items">
					<div class="col-lg-6 col-left columna">
						<div class="col-inner">
							<div class="wrap">
								<h1 class="section-title">' . $design_title . '</h1>
								<p class="section-subtitle">' . $design_tagline . '</p>

								<div class="image-wrap d-block d-lg-none">
									<div class="image-cont image-1">
										<img class="image" src="' . $design_img_back . '" alt="" />
									</div>
									<div class="image-cont image-2">
										<img class="image" src="' . $design_img_front . '" alt="" />
									</div>
								</div>

								<div class="text">
									' . $design_text . '
									<a class="button btn-header" href="' . $design_button_link . '">' . $design_button_text . '</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-right columna d-none d-lg-block">
						<div class="col-inner">
							<div class="wrap">
								<div class="image-cont image-1">
									<img class="image" src="' . $design_img_back . '" alt="" />
								</div>
								<div class="image-cont image-2">
									<img class="image" src="' . $design_img_front . '" alt="" />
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
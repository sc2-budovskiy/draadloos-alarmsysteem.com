<?php

/**/
/**/
/* ------- SECTION ICONS ------- */
/**/
/**/

function mr_section_slider_one( &$arr ) {
	$html = '';

	if( array_key_exists( 'sec_slider_one' , $arr ) ) {
		$html .= '
		<section id="section_slider_one" class="section-slider-one">
			<div class="container-fluid sec-100pc">
				<div class="row g-0">
					<div class="col-12 columna">
						<div class="swiper">
							<div class="swiper-wrapper">
								' . mr_sec_slider_one_loop() . '
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>';
	}

	echo $html;
}

function mr_sec_slider_one_loop() {
	global $mr_rows;
	$html = '';

	$title = $text = $image = $button_text = $button_link = '';

	if( array_key_exists( 'sec_slider_one' , $mr_rows ) ) {

		$arr_sec_slider_one = $mr_rows['sec_slider_one']['slides'] ?? null;

		if( $arr_sec_slider_one ) {
			foreach( $arr_sec_slider_one as $v ) {
				$title = isset( $v['title'] ) ? $v['title'] : '--Untitled--';
				$text = isset( $v['text'] ) ? $v['text'] : '--No text--';
				$image = isset( $v['image'] ) ? $v['image'] : '';
				$button_text = isset( $v['button_text'] ) ? $v['button_text'] : '---';
				$button_link = isset( $v['button_link'] ) ? $v['button_link'] : '#';

				$html .= '
				<div class="swiper-slide p-xs-3 p-md-0" style="background: transparent url(' . $image . ') left top no-repeat;">
					<div class="content">
						<div class="logo"></div>
						<h2 class="title">' . $title . '</h2>
						<p class="text">' . $text . '</p>
						<a class="button" href="' . $button_link . '">' . $button_text . '</a>
					</div>
				</div>';
			}
		}
	}

	return $html;
}
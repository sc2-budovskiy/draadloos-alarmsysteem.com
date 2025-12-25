<?php

	/**/
	/**/
	/* ------- SECTION ADVANTAGES ------- */
	/**/
	/**/


function mr_section_advantages( &$arr ) {
	$arr_adv = $html = '';

	if( array_key_exists( 'sec_advantages' , $arr ) ) {

		$arr_adv = $arr['sec_advantages'];

		$adv_title = isset( $arr_adv['content']['section_title'] ) ? $arr_adv['content']['section_title'] : '';
		$adv_button_text = isset( $arr_adv['content']['button_text'] ) ? $arr_adv['content']['button_text'] : '';
		$adv_button_link = isset( $arr_adv['content']['button_link'] ) ? $arr_adv['content']['button_link'] : '';
		$adv_bg = isset( $arr_adv['sec_bg'] ) ? $arr_adv['sec_bg'] : '';

		add_action( 'wp_head' , 'sec_adv_css' );

		function sec_adv_css() {
			global  $adv_bg;
			$css = '
			<style type="text/css">
			.section-advantages::before {
				background: transparent url(' . $adv_bg . ') center bottom no-repeat;
			}
			</style>
			';

			echo $css;
		}

		$html .= '
		<section id="section_advantages" class="section section-advantages">
			<div class="container sec-100pc">
				<div class="row">
					<div class="col-lg-7 col-md-12 columna column-left _t-aaa">
						<div class="col-inner">
							<div class="section-title-wrapper" id="section_title_wrapper">
								<h1 class="section-title"><span>' . $adv_title . '</span></h1>
								<a class="button" href="' . $adv_button_link . '">' . $adv_button_text . '</a>
							</div>
							<div class="nav-wrapper">
								<div class="nav-btn prev"></div>
								<div class="nav-btn next"></div>
							</div>
						</div>
					</div>
					<div class="col-12 col-lg-5 columna column-right">
						<div class="col-inner">
							' . mr_section_advantages_loop() . '
						</div>
					</div>
				</div>
			</div>
		</section>';
	}

	echo $html;
}


function mr_section_advantages_loop() {

	global $mr_rows;
	$html = $icon = $title = $text = '';
	$arr = $adv = array();

	$html = '';

	if( is_array( $mr_rows ) ) {

	$html .= '
	<div class="swiper-cont">
		<div class="swiper">
			<div class="swiper-wrapper sw align-items-md-stretch">';

			if( array_key_exists( 'sec_advantages' , $mr_rows ) ) {

				$arr = $mr_rows['sec_advantages']['tips'];

				foreach( $arr as $v ) {
					$icon = isset( $v['fa_icon'] ) ? $v['fa_icon'] : 'check-square';
					$title = isset( $v['title'] ) ? $v['title'] : '--Untitled--';
					$text = isset( $v['text'] ) ? $v['text'] : '--No text--';
					$html .= '
					<div class="swiper-slide flex-md-grow-1">
						<div class="wrap">
							<div class="image-cont">
								<i class="icon fal fa-' . $icon . '"></i>
							</div>
							<div class="mini-cont">
								<h2 class="title">' . $title . '</h2>
								<p class="text">' . $text . '</p>
							</div>
						</div>
					</div>';
				}
			}

			$html .= '
			</div>
		</div>
	</div>';
	}

	return $html;
}
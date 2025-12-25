<?php

	/**/
	/**/
	/* ------- SECTION ICONS ------- */
	/**/
	/**/

function mr_section_icons( &$arr ) {

	$html = $arr_sec_icons = null;

	if( array_key_exists( 'section_icons' , $arr ) ) {
		$arr_sec_icons = $arr['section_icons'];

		$html .= '
		<section id="section_icons_one" class="section-icons-one">
			<div class="container">
				<div class="row">';

					foreach( $arr_sec_icons as $v ) {
						$html .= '
						<div class="col-md-4 item-' . $v['fa_icon'] . '">
							<div class="col-inner">
								<i class="icon fat fa-' . $v['fa_icon'] . '"></i>
								<h2 class="title">' . $v['title'] . '</h2>
								<p class="text">' . $v['text'] . '</p>
							</div>
						</div>';
					}

				$html .= '
				</div>
			</div>
		</section>';
	}
	
	echo $html;
}
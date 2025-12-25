<?php

function mr_section_shop() {
	global $woocommerce;

	$html = $id = $mod = $otro = '';
	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 16,
		'tax_query' => array(
			array(
				'taxonomy' => 'product_cat',
				'terms'    => array(40),
				'operator' => 'IN'
			),
			array(
				'taxonomy' => 'product_visibility',
				'terms'    => array('exclude-from-search','exclude-from-catalog'),
				'operator' => 'NOT IN'
			)
		)
	);

	$loop = new WP_Query( $args );

	if ( $loop->have_posts() ) {
		$html .= '
		<section id="section_shop" class="section-shop">
			<div class="container section-top">
				<div class="row g-0">
					<div class="col-12">
						<h1 class="section-title">Ajax Componenten</h1>
						<p class="section-subtitle">Alle Ajax componenten hebben een stijlvol design en zijn beschikbaar in het zwart en wit</p>
					</div>
				</div>
				<div id="shop_row" class="row g-3 row-cols-1 row-cols-xl-4 row-cols-lg-3 row-cols-md-2 row-cols-sm-1">';

				woocommerce_product_loop_start();

				while ( $loop->have_posts() ) {
					$loop->the_post();
					$product = new WC_Product( get_the_ID() );
					$id = $product->get_id();

					$bs = carbon_get_post_meta( $id , 'slider_black' , 'complex');
					$ws = carbon_get_post_meta( $id , 'slider_white', 'complex');

					$bs1 = isset( $bs[0]['img'] ) ? $bs[0]['img'] : '';
					$bs2 = isset( $bs[1]['img'] ) ? $bs[1]['img'] : '';

					$ws1 = isset( $ws[0]['img'] ) ? $ws[0]['img'] : '';
					$ws2 = isset( $ws[1]['img'] ) ? $ws[1]['img'] : '';

					$replacements = array(
						'<bdi>' => '',
						'</bdi>' => '',
						'woocommerce-Price-amount amount' => 'amount',
						'woocommerce-Price-currencySymbol' => 'symbol',
					);

					$price = strtr( $product->get_price_html() , $replacements );

					$mod .= '
					<div class="col columna">
						<div class="inner">
							<div class="color-toggle" title="Toggle Color">
								<i class="icon fa-solid fa-toggle-off"></i>
								<i class="icon fa-solid fa-toggle-on op-none"></i>
							</div>
							<div class="img-wrapper">
								<div class="img white op-none">
									<img class="image" src="' . $ws1 . '" alt="" />
								</div>
								<div class="img black">
									<img class="image" src="' . $bs1 . '" alt="" />
								</div>
							</div>
							<div class="content-wrapper">
								<h3 class="title">' . $product->get_name() . '</h3>
								<div class="text-wrapper">
									<p class="text __t-ccc">
										' . strip_tags( $product->get_short_description() ) . '
									</p>
									<div class="footer-wrapper __t-333">
										<div class="price-wrapper __t-fff">
											<p class="price __t-999">' . $price . '</p>
										</div>
										<div class="button-wrapper __t-bbb">
											<a class="button" href="' . get_permalink( $product->get_id() ) . '">Meer</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>';
				}

				woocommerce_product_loop_end();

				$html .= $mod; // For development purposes

				$html .= '
				</div>
			</div>
		</section>
		<div style="clear: both;"></div>';
	}

	wp_reset_query();


	// For debugging
	$dbg = '
	<xmp style="background: #444; color: #f1f1f1; font: 12px/17px Lucida Console; padding: 8px; box-sizing: border-box; margin: 8px 0; width: 100%; clear: both; overflow-x: auto; height: auto;">'. print_r( $mod , true ) .'</xmp>';

	echo $html;
}
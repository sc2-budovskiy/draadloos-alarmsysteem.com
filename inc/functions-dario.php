<?php



define( 'mr_url' , get_template_directory_uri() );
define( 'mr_path' , str_replace( '\\' ,  '/' , get_template_directory() ) );

define( 'temp_dir' , '/ajax-new/' );

define( 'mr_inc' , mr_url . temp_dir . 'inc/' );
define( 'mrp_inc' , mr_path . temp_dir . 'inc/' );
define( 'mr_tpl' , mr_url . temp_dir . 'tpl/' );
define( 'mrp_tpl' , mr_path . temp_dir . 'tpl/' );
define( 'mr_lib' , mr_url . temp_dir . 'lib/' );
define( 'mr_assets' , mr_url . temp_dir . 'assets/' );

define( 'df_url' , 'https://dariofreelancer.com/marcel/cdn/' );
define( 'df_logo2' , '/wp-content/uploads/2022/03/logo-main.png' ); //draadloos logo


define( 'df_tpl' , df_url . 'tpl/' );
define( 'df_lib' , df_url . 'lib/' );
define( 'df_assets' , df_url . 'assets/' );
define( 'df_img' , df_url . 'images/' );

$mr_rows = get_fields( 4478 );

include mrp_inc . 'main-menu-walker.php';
include mrp_inc . 'bottom-menu-walker.php';
include mrp_tpl . 'frontpage/sections.php';

//add_action( 'wp_enqueue_scripts' , 'mr_enqueue_styles' , 999 );

function mr_enqueue_styles() {
	//wp_enqueue_style( 'mr-old' , mr_assets . 'css/old-store.css' , null , null , false );
	wp_enqueue_style( 'mr-fonts' , mr_assets . 'css/fonts/ajax-roboto/css/fonts.css' , null , null , false );
	wp_enqueue_style( 'mr-bootstrap' , mr_lib . 'bootstrap/css/bootstrap.min.css' , null , null , false );

/*
wp_enqueue_style('slick-style', get_template_directory_uri() . '/css/slick.css', array(), '20161214');
wp_enqueue_style('slick-theme-style', get_template_directory_uri() . '/css/slick-theme.css', array(), '20161214');
wp_enqueue_style('fancybox-style', get_template_directory_uri() . '/css/jquery.fancybox.min.css', array(), '20161214');
*/



	wp_enqueue_style( 'mr-fa' , mr_lib . 'fa/css/all.css' , null , null , false );
	wp_enqueue_style( 'mr-swiper' , mr_lib . 'swiper/css/swiper-bundle.min.css' , null , null , false );
	wp_enqueue_style( 'mr-modal' , mr_lib . 'iziModal/css/iziModal.min.css' , null , null , false );

	wp_enqueue_style( 'mr-root' , mr_assets . 'css/root.css' , null , null , false );
	wp_enqueue_style( 'mr-test' , mr_assets . 'css/base.css' , null , null , false );
	wp_enqueue_style( 'mr-button' , mr_assets . 'css/button.css' , null , null , false );
	wp_enqueue_style( 'mr-toggle' , mr_assets . 'css/toggle.css' , null , null , false );
	wp_enqueue_style( 'mr-menus' , mr_assets . 'css/menus.css' , null , null , false );
	wp_enqueue_style( 'mr-main' , mr_assets . 'css/main.css' , null , null );

	// Responsive sizes separated CSS files. For development.
	wp_enqueue_style( 'mr-mq-xxl' , mr_assets . 'css/mq-xxl.css' , null , null , false );
	wp_enqueue_style( 'mr-mq-xl' , mr_assets . 'css/mq-xl.css' , null , null , false );
	wp_enqueue_style( 'mr-mq-lg' , mr_assets . 'css/mq-lg.css' , null , null , false );
	wp_enqueue_style( 'mr-mq-md' , mr_assets . 'css/mq-md.css' , null , null , false );
	wp_enqueue_style( 'mr-mq-sm' , mr_assets . 'css/mq-sm.css' , null , null , false );
	wp_enqueue_style( 'mr-mq-xs' , mr_assets . 'css/mq-xs.css' , null , null , false );


}

function mr_enqueue_scripts() {
	//wp_enqueue_script('slick-js', mr_url . '/js/slick.min.js', array(), '20161214', true);


	wp_enqueue_script( 'js-swiper' , mr_lib . 'swiper/js/swiper-bundle.min.js' , array( 'jquery' ) , null , true );
	wp_enqueue_script( 'js-scroll' , mr_lib . 'scroll-class/scrollClass.js' , array( 'jquery' ) , null , true );
	wp_enqueue_script( 'js-bootstrap' , mr_lib . 'bootstrap/js/bootstrap.bundle.min.js' , array( 'jquery' ) , null , true );
	wp_enqueue_script( 'js-masonry' , mr_lib . 'masonry-grid/masonry-grid.js' , array( 'jquery' ) , null , false );
	wp_enqueue_script( 'js-modal' , mr_lib . 'iziModal/js/iziModal.min.js' , array( 'jquery' ) , null , true );

	wp_enqueue_script( 'js-main-header' , mr_assets . 'js/main-header.js' , array( 'jquery' ) , null , true );
	wp_enqueue_script( 'js-main-footer' , mr_assets . 'js/main.js' , array( 'jquery' ) , null , true );
}

add_action( 'admin_enqueue_scripts' , 'mr_enqueue_styles_admin' , 999 );

function mr_enqueue_styles_admin() {
	wp_enqueue_style( 'style-main-admin' , mr_assets . 'css/admin.css' , null , null , false );
}

// From https://stackoverflow.com/a/79986/762011

function mr_truncatext( $string , $width = 20 ) {
	$parts = preg_split('/([\s\n\r]+)/u', $string, null, PREG_SPLIT_DELIM_CAPTURE);
	$parts_count = count($parts);

	$length = 0;
	$last_part = 0;
	for (; $last_part < $parts_count; ++$last_part) {
		$length += strlen( $parts[$last_part] );
		if ( $length > $width ) { break; }
	}

	return implode(array_slice($parts, 0, $last_part));
}

add_action( 'admin_head' , 'mr_editor_css' );

function mr_editor_css() {
	$css = '
	<style type="text/css">

		.mr-repeater .acf-repeater > table {
		border: 0;
		border-collapse: separate;
		border-spacing: 0 15px;
		background: transparent;
		}

		.mr-repeater .acf-repeater > table .acf-row-handle {
		background: #777;
		}

		.mr-repeater .acf-repeater > table .acf-row-handle {
		background: #777;
		}

		.mr-repeater .acf-repeater.-block > table > tbody > tr > td {
		border: 1px solid #777;
		}

		.mr-repeater .acf-editor-wrap iframe {
		height: 120px !important;
		min-height: 120px !important;
		}

		.mr-repeater .acf-editor-wrap {
		border-spacing: 0;
		}

		.mr-editor-120px .acf-editor-wrap iframe {
		height: 120px !important;
		min-height: 120px !important;
		}
	</style>
	';

	echo $css;
}

//add_action( 'wp_head' , 'mr_inline_js' );

function mr_inline_js() {

$js = '
<script type="text/javascript">
	jQuery( document ).ready( function( $ ) {

	});
</script>';

return $js;

}



function mr_css_inline() {
	global $mr_rows;
	$slider = $adv = '';

	$css = '';

	if( is_array( $mr_rows ) ) {
		$css .= '
		<style type="text/css"> ';

		if( array_key_exists( 'sec_slider_main' , $mr_rows ) ) {
			$slider = $mr_rows['sec_slider_main'];
			$css .='
			.section-header::before {
				content: "";
				display: block;
				width: 100vw;
				height: 100%;
				min-height: 400px;
				position: absolute;
				left: 50%;
				top: 0;
				transform: translate(-50%, 0);
				background: #444 url(' . $slider['background_image'] . ') no-repeat;
				background-size: cover;
			}';
		}

		if( array_key_exists( 'sec_advantages' , $mr_rows ) ) {
			$adv = $mr_rows['sec_advantages'];
			$css .='
			.section-advantages::before {
				content: "";
				display: block;
				background: #5c4b42;
				background: transparent url(' . $adv['sec_bg'] . ') center bottom no-repeat;
				background-size: cover;
				width: 100vw;
				__height: 100%;
				position: absolute;
				left: 50%;
				top: 0;
				transform: translate(-50%, 0);
			}';
		}

		$css .= '
		</style>';
	}

	echo $css;
}

//add_filter('wp_nav_menu_items', 'new_nav_menu_items', 10, 2);

function new_nav_menu_items( $items , $args ) {
	if( is_page_template( 'frontpage-new.php' ) && $args->menu == 2 ) {
		$shop_item = '
		<li class="mini-cart">
			<a class="" href="#">
				<span class="">
					<i class="fa-solid fa-cart-shopping"></i>
					' . WC()->cart->get_cart_contents_count() . '
				</span>
				<span class="">' . WC()->cart->get_total() . '</span>
			</a>
		</li>';

		$items = str_replace( '[mr-cart-info]' , $shop_item , $items );
	}

	return $items;
}

function mr_footer_phones( $icon = '' ) {
	$phone_array = carbon_get_theme_option( 'phone' );
	$phone_array = isset( $phone_array ) ? $phone_array : null;
	$phone_array_fallback = '023-2050100';
	$icon = $icon ? '<i class="icon fa-solid fa-' . $icon . '"></i>' : '';
	$phone_arr = array();
	$phones = '';

	if( $phone_array ) {
		$phone_arr = explode( "\r\n" , $phone_array );
		$description = count( $phone_arr ) == 1 ? 'Telefoonnummer:' : 'Telefoonnummers:';

		$phones .= '
		<li class="item phone">
			<span class="description">
				' . $icon . $description . '
			</span>
			<ul class="phones-wrapper">';

			foreach( $phone_arr as $p ) {
				$sanitized_phone = preg_replace( '/[^0-9]/' , '' , $p );
				$phones .= '
				<li class="phone">
					<a href="tel:' . $sanitized_phone . '">' . $p . '</a>
				</li>';
			}

			$phones .= '
			</ul>
		</li>';
	} else {
		$phones .= '
		<li class="phone-fbck">
			<a href="tel:' . $phone_array_fallback . '">' . $phone_array_fallback . '</a>
		</li>';
	}

	return $phones;
}

function mr_data_footer( $arg = null ) {

	$html = $item = '';

	$data = explode( ' ' , $arg );

	$html .= '
	<ul class="data-wrapper">';

	foreach( $data as $d ) {

		if( $item = carbon_get_theme_option( $d ) ) {

			switch( $d ) {
				case 'address':
					$html .= '
					<li class="item ' . $d . '">
						<span class="description">
							<i class="icon fa-solid fa-location-dot"></i>
							Adres: 
						</span>
						<span class="data">
							' . $item . '
						</span>
					</li>';
				break;

				case 'phone':
					$html .= mr_footer_phones( $icon = 'phone' );
				break;

				case 'email':
					$html .= '
					<li class="item ' . $d . '">
						<span class="description">
							<i class="icon fa-solid fa-envelope"></i>
							'. __( 'E-mail' , 'ajaxsystems' ) .': 
						</span>
						<span class="data">
							<a href="mailto:' . $item . '">' . $item . '</a>
						</span>
					</li>';
				break;

				case 'fax':
					$html .= '
					<li class="item ' . $d . '">
						<span class="description">
							<i class="icon fa-solid fa-fax"></i>
							'. __( 'Fax Number' , 'ajaxsystems' ) .': 
						</span>
						<span class="data">
							<a href="tel:' . $item . '">' . $item . '</a>
						</span>
					</li>';
				break;

				default:
					$html .= '
					<li class="item ' . $d . '">
						<span class="description">
							<i class="icon fa-solid fa-check"></i>
							'. __( 'Contact:' , 'ajaxsystems' ) .' 
						</span>
						<span class="data">
							<a href="tel:' . $item . '">' . $item . '</a>
						</span>
					</li>';
				break;
			}
		}
	}

	$html .= '
	</ul>';

	return $html;
}

function __mr_main_menu() {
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

	/*
	$menu = str_replace( '[mr-cart-info]' , $shop_li , $main_menu );
	$menu = preg_replace( "/(<a(.*)\[mr-cart-info\].*?<\/a>)/i" , $shop_li , $main_menu );
	//$menu = preg_replace( "/(<ul class=\"sub-menu\">\n(.*)\[mr-mini-cart\].*?<\/li>\n<\/ul>\n<\/li>)/i" , $submenu , $menu );
	$menu = preg_replace( "/(<a(.*)\[mr-mini-cart\].*?<\/a>)/i" , $submenu , $menu );
	*/
	$menu = preg_replace( "/(<a(.*)\[mr-cart-info\].*?<\/a>)/i" , $shop_li , $main_menu );


	// (<a(.*)\[mr-cart-info\].*?<\/a>)
	// (<a(.*)\[mr-mini-cart\].*?<\/a>)

	return $menu;
}

function mr_bottom_menu() {
	$menu = wp_nav_menu( array(
		'menu' => 'bottomMenu',
		'depth' => 1,
		'container' => false,
		'menu_class' => 'menu-wrapper',
		'items_wrap'        => '%3$s',
		'walker' => new MR_Nav_Menu_Bottom(),
		'bs_class' => 'col',
		'link_class' => 'link',
		'echo' => false,
	));

	return $menu;
}

function mr_minicart() {

	$checkout_page_id = wc_get_page_id( 'checkout' );
	$checkout_page_url = $checkout_page_id ? get_permalink( $checkout_page_id ) : '';

	$link = '
	<a class="mini-cart-wrapper px-2 px-md-3 px-xl-4" rel="noindex,nofollow" href="' . $checkout_page_url . '">
		<span class="description me-2 d-none d-lg-inline-block">
			Winkelwagen:
		</span>
		<span class="quantity">
			<span class="icon"><i class="fa-solid fa-basket-shopping"></i></span>
			<span class="text">' . WC()->cart->get_cart_contents_count() . '</span>
		</span>
		<span class="amount">
			<span class="icon"><i class="fa-solid fa-money-bill"></i></span>
			<span class="text">' . WC()->cart->get_total() . '</span>
		</span>
	</a>';

	return $link;
}

function __mr_slider_content_loop() {
	global $mr_rows;

	$html = '';

	if( is_array( $mr_rows ) ) {
		if( array_key_exists( 'sec_slider_main' , $mr_rows ) ) {
			$arr = $mr_rows['sec_slider_main'];

			foreach( $arr['slides'] as $v ) {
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
	}

	return $html;
}

function mr_section_icons_loop() {
	global $mr_rows;
	$html = '';

	if( is_array( $mr_rows ) ) {

		if( array_key_exists( 'section_icons' , $mr_rows ) ) {
			$arr = $mr_rows['section_icons'];

			foreach( $arr as $v ) {
				$html .= '
				<div class="col-md-4 item-' . $v['fa_icon'] . '">
					<div class="col-inner">
						<i class="icon fat fa-' . $v['fa_icon'] . '"></i>
						<h2 class="title">' . $v['title'] . '</h2>
						<p class="text">' . $v['text'] . '</p>
					</div>
				</div>';
			}
		}
	}

	return $html;
}

function __mr_section_toggle_loop( $color = 'black' ) {
	global $mr_rows;

	$html = $img = $img_name = $name = $button_text = $link = '';
	$arr = $subsec = array();
	$color_version = $color . '_version';

	if( is_array( $mr_rows ) ) {
		$html .= '
		<div class="row g-0 items color-' . $color . ' swiper-slide" id="color_' . $color . '">';

		if( array_key_exists( 'sec_toggle' , $mr_rows ) ) {
			$arr = $mr_rows['sec_toggle'];

			if( array_key_exists( 'subsec_categories' , $arr ) ) {
				$subsec = $mr_rows['sec_toggle']['subsec_categories'];

				foreach( $subsec as $v ) {
					$img = $v['images'][$color_version];
					$img_name = basename( $img, ".png" );
					$name = $v['general_data']['category_name'];
					$button_text = $v['general_data']['button_text'];
					$link = get_term_link( $v['general_data']['button_link'] );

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

function __mr_section_advantages_loop() {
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

function mr_section_design_loop() {
	global $mr_rows;
	$html = '';

	if( is_array( $mr_rows ) ) {

		if( array_key_exists( 'section_icons' , $mr_rows ) ) {
			$arr = $mr_rows['section_icons'];

			foreach( $arr as $v ) {
				$html .= '
				<div class="col-md-4 item-' . $v['fa_icon'] . '">
					<div class="col-inner">
						<i class="icon fat fa-' . $v['fa_icon'] . '"></i>
						<h2 class="title">' . $v['title'] . '</h2>
						<p class="text">' . $v['text'] . '</p>
					</div>
				</div>';
			}
		}
	}

	return $html;
}

function __mr_sec_slider_one_loop() {
	global $mr_rows;
	$html = '';

	$title = $text = $image = $button_text = $button_link = '';

	if( is_array( $mr_rows ) ) {

		if( array_key_exists( 'sec_slider_one' , $mr_rows ) ) {

			$arr = $mr_rows['sec_slider_one']['slides'] ? $mr_rows['sec_slider_one']['slides'] : null;

			if( $arr ) {
				foreach( $arr as $v ) {
					$title = isset( $v['title'] ) ? $v['title'] : '--Untitled--';
					$text = isset( $v['text'] ) ? $v['text'] : '--No text--';
					$image = isset( $v['image'] ) ? $v['image'] : '';
					$button_text = isset( $v['button_text'] ) ? $v['button_text'] : '---';
					$button_link = isset( $v['button_link'] ) ? $v['button_link'] : '#';

					$html .= '
					<div class="swiper-slide" style="background: transparent url(' . $image . ') left top no-repeat;">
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
	}

	return $html;
}

function mr_section_shop_loop() {
	global $woocommerce;

	$html = $id = $mod = $otro = '';
	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 16,
		'tax_query' => array(
			array(
				'taxonomy' => 'product_cat',
				'terms'    => array(39),
				'operator' => 'NOT IN'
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



	return $html;
}

function dale( $var = '' , $bg = '222' ) {
	if ( ( isset( $_GET['screen'] ) and $_GET['screen'] == 'dario' ) and $var ) {
		return '
		<xmp style="background: #' . $bg . '; color: #f1f1f1; font: 12px/17px Lucida Console; padding: 8px; box-sizing: border-box; margin: 8px 0; width: 100%; clear: both; overflow-x: auto; height: auto;">'. print_r( $var , true ) .'</xmp>';
	}

	return false;
}
<?php

/*
Template Name: Front Page New
*/

remove_action('wp_enqueue_scripts', 'add_scripts_method' );
remove_action('wp_enqueue_scripts', 'add_styles_method' );
add_action( 'wp_enqueue_scripts' , 'mr_enqueue_scripts' , 100 );
add_action( 'wp_enqueue_scripts' , 'mr_enqueue_styles' , 100 );
add_action( 'wp_head' , 'mr_css_inline' , 200 );

get_header('new');

$arr = $mr_rows;

if( is_array( $arr ) ) {

	if( !isset( $_GET['screen'] ) or ( isset( $_GET['screen'] ) and $_GET['screen'] != 'dario' ) ) {
		mr_section_header( $arr );
		mr_section_icons( $arr );
		mr_section_toggle( $arr );
		mr_section_advantages( $arr );
		mr_section_design( $arr );
		mr_section_app( $arr );
		mr_section_shop();
		mr_section_slider_one( $arr );
		mr_section_footer( $arr );
	}

	if( isset( $_GET['screen'] ) and $_GET['screen'] == 'dario' ) {

		//mr_section_footer_test_2( $arr );

		/*
		*/
		$arr_tb2 = $arr['sec_top_bar_2'] ?? false;
		$trust_links = $arr_tb2['trust_links'] ?? false;

		echo dale( $trust_links );
	}
}
?>

<?php get_footer( 'new' ); ?>
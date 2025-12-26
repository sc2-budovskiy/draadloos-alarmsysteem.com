<?php

include 'inc/functions-dario.php';

// Define some Globals
DEFINE('THEME', get_template_directory_uri());
DEFINE('IMG', THEME.'/img');
DEFINE('CSS', THEME.'/css');
DEFINE('JS', THEME.'/js');
DEFINE('WP', get_bloginfo('wpurl'));
DEFINE('SITE', get_bloginfo('url'));

add_action( 'after_setup_theme', 'woocommerce_support' );
function woocommerce_support() {
	add_theme_support( 'woocommerce' );
}

remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);
add_action( 'custom_woocommerce_payment', 'woocommerce_checkout_payment', 20 );

// Register Custom Navigation Walker
require_once('wp_bootstrap_navwalker.php');



/*Подключение стилей*/
add_action('wp_enqueue_scripts', 'add_styles_method');

function add_styles_method()
{
    /*Бутстрап*/
    wp_enqueue_style('bootstrap-style', get_template_directory_uri() . '/css/bootstrap.min.css', array(), '20161214');
    /*Бутстрап Select*/
    wp_enqueue_style('bootstrap-select-style', get_template_directory_uri() . '/css/bootstrap-select.min.css', array(), '20161214');
    /*Slick слайдер*/
    wp_enqueue_style('slick-style', get_template_directory_uri() . '/css/slick.css', array(), '20161214');
    /*Slick слайдер тема*/
    wp_enqueue_style('slick-theme-style', get_template_directory_uri() . '/css/slick-theme.css', array(), '20161214');
    /*Unite галлерея*/
    //wp_enqueue_style('unite-gallery-style', get_template_directory_uri() . '/css/unite-gallery.css', array(), '20161214', true);
    /*Range slider ползунок*/
    //wp_enqueue_style('rangeslider-style', get_template_directory_uri() . '/css/rangeslider.css', array(), '20161214', true);
    if(is_front_page()) {
		/*Fancybox*/
		wp_enqueue_style('fancybox-style', get_template_directory_uri() . '/css/jquery.fancybox.min.css', array(), '20161214');
	}
    /*mCustomScrollbar*/
    //wp_enqueue_style('mCustomScrollbar-style', get_template_directory_uri() . '/css/jquery.mCustomScrollbar.min.css', array(), '20161214', true);
    /*WOWjs*/
    wp_enqueue_style('animate-style', get_template_directory_uri() . '/css/animate.css', array(), '20161214');
    if(is_product()) {
		/*Zoom image plugin*/
		wp_enqueue_style('MagnifierRentgen-style', get_template_directory_uri() . '/css/jQuery.MagnifierRentgen.min.css', array(), '20161214');
    }
	/*Главный стиль*/
    wp_enqueue_style('main-style', get_template_directory_uri() . '/css/app.css', array(), '20231130');
    wp_enqueue_style('theme-style', get_stylesheet_uri() , array(), '20161214', true);
}
/*Подключение скриптов*/
add_action('wp_enqueue_scripts', 'add_scripts_method');
function add_scripts_method()
{
	//fix for jquery
	wp_deregister_script( 'jquery-core' );
	wp_deregister_script( 'jquery' );
	wp_enqueue_script('jquery-core', 'https://code.jquery.com/jquery-1.12.4.min.js', array(), null, false);
	wp_register_script( 'jquery', false, array('jquery-core'), null, false );
	wp_deregister_script('jquery-ui-core');
	wp_register_script('jquery-ui-core', ('https://code.jquery.com/ui/1.12.1/jquery-ui.min.js'), false, null, false);
	wp_enqueue_script('jquery-ui-core');
	wp_add_inline_script('jquery-ui-core', '$.widget.bridge(\'uitooltip\', $.ui.tooltip);');
	
    //wp_enqueue_script('jquery-js', get_template_directory_uri() . '/js/jquery.min.js', array(), '20161214', false);
    /*Библиотека для Select OMG ебанатство, раньше не нужно было*/
    wp_enqueue_script('popper-js', get_template_directory_uri() . '/js/popper.min.js', array(), '20161214', true);
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/js/bootstrap.min.js', array(), '20161214', true);
    /*Бутстрап Select*/
    wp_enqueue_script('bootstrap-select-js', get_template_directory_uri() . '/js/bootstrap-select.min.js', array(), '20161214', true);
    /*Slick слайдер*/
    wp_enqueue_script('slick-js', get_template_directory_uri() . '/js/slick.min.js', array(), '20161214', true);
    /*Выходит ли элемент за границы экрана*/
    //wp_enqueue_script('offscreen-js', get_template_directory_uri() . '/js/jquery.offscreen.js', array(), '20161214', true);
    /*Маска ввода*/
    //wp_enqueue_script('maskedinput-js', get_template_directory_uri() . '/js/jquery.maskedinput.min.js', array(), '20161214', true);
    /*Unite галлерея*/
    //wp_enqueue_script('unitegallery-js', get_template_directory_uri() . '/js/unitegallery.min.js', array(), '20161214', true);
    /*Unite галлерея тема*/
    //wp_enqueue_script('ug-theme-compact-js', get_template_directory_uri() . '/js/ug-theme-compact.js', array(), '20161214', true);
    /*Range slider ползунок*/
    //wp_enqueue_script('rangeslider-js', get_template_directory_uri() . '/js/rangeslider.min.js', array(), '20161214', true);
    if(is_front_page()) {
		/*Fancybox*/
		wp_enqueue_script('fancybox-js', get_template_directory_uri() . '/js/jquery.fancybox.min.js', array(), '20161214', true);
	}
    /*mCustomScrollbar*/
    //wp_enqueue_script('mCustomScrollbar-js', get_template_directory_uri() . '/js/jquery.mCustomScrollbar.js', array(), '20161214', true);
    /*WOWjs*/
    wp_enqueue_script('wow-js', get_template_directory_uri() . '/js/wow.min.js', array(), '20161214', true);
    if(is_product()) {
		/*Zoom image plugin*/
		wp_enqueue_script('MagnifierRentgen-js', get_template_directory_uri() . '/js/jQuery.MagnifierRentgen.min.js', array(), '20161214', true);
    }
	/*Главный скрипт*/
   // wp_enqueue_script('main-js', get_template_directory_uri() . '/js/app.js', array(), '20161214', true);

    /*Определение AJAX URL для запросов*/
    wp_enqueue_script('ajax-script', THEME . '/js/app.js', array(), '20231130');
    wp_localize_script('ajax-script', 'ajax_object',
        array(
            'url' => admin_url('admin-ajax.php'),
            'template_dir' => THEME
        ));
    /*END Определение AJAX URL для запросов*/
}

function get_page_id_by_title($title) {
    $page = get_page_by_title($title);
    return $page->ID;
}

/*Дополнительный параметр для страницы Заказа page-order*/
add_action('init','order_register_param');
function order_register_param() {
    //session_start();
    global $wp;
    $wp->add_query_var('product_id');
}

function theme_setup() {

    register_nav_menus( array(
        'main_menu' => 'mainMenu',
        'bottom_menu' => 'bottomMenu',
    ));
    /*Thumbnail for Post*/
    add_theme_support('post-thumbnails');

    /*Logo*/
    add_theme_support('custom-logo', array(
        'flex-width' => true,
    ));
	
	$args = array(
		'default-image' => get_template_directory_uri() . '/img/logo.png',
	);
	add_theme_support( 'custom-header', $args );
	
	//register sidebar
	if ( function_exists('register_sidebar') )
	{
		register_sidebar( array(
			'id'            => 'contact-form',
			'name'			=> 'Contact Form',
			'before_widget' => '<div id="%1$s" class="cf-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<label>',
			'after_title'   => '</label>',
		) );
		register_sidebar( array(
			'id'            => 'contact-form-catalog',
			'name'			=> 'Contact Form Catalog',
			'before_widget' => '<div id="%1$s" class="cf-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<label>',
			'after_title'   => '</label>',
		) );
	}
}

add_action( 'after_setup_theme', 'theme_setup' );

/*Текст в выпадающем меню с Иконками, без этого будут только иконки Плагин Nav Menu Images*/
function md_nmi_custom_content( $content, $item_id, $original_content ) {
    $content = '<span class="page-title">' . $original_content . '</span>' . $content;
    return $content;
}
add_filter( 'nmi_menu_item_content', 'md_nmi_custom_content', 10, 3 );
/*END Текст в выпадающем меню с Иконками, без этого будут только иконки Плагин Nav Menu Images*/

/*
 * "Хлебные крошки" для WordPress
 * версия: 2017.01.21
 * лицензия: MIT
*/
function custom_breadcrumbs()
{
    /* === ОПЦИИ === */
    $text['home'] = 'Главная'; // текст ссылки "Главная"
    $text['category'] = '%s'; // текст для страницы рубрики
    $text['search'] = 'Результаты поиска по запросу "%s"'; // текст для страницы с результатами поиска
    $text['tag'] = 'Записи с тегом "%s"'; // текст для страницы тега
    $text['author'] = 'Статьи автора %s'; // текст для страницы автора
    $text['404'] = 'Ошибка 404'; // текст для страницы 404
    $text['page'] = 'Страница %s'; // текст 'Страница N'
    $text['cpage'] = 'Страница комментариев %s'; // текст 'Страница комментариев N'

    $wrap_before = '<div class="breadcrumbs" itemscope itemtype="http://schema.org/BreadcrumbList">'; // открывающий тег обертки
    $wrap_after = '</div><!-- .breadcrumbs -->'; // закрывающий тег обертки
    $sep = '/'; // разделитель между "крошками"
    $sep_before = '<span class="sep">'; // тег перед разделителем
    $sep_after = '</span>'; // тег после разделителя
    $show_home_link = 1; // 1 - показывать ссылку "Главная", 0 - не показывать
    $show_on_home = 0; // 1 - показывать "хлебные крошки" на главной странице, 0 - не показывать
    $show_current = 1; // 1 - показывать название текущей страницы, 0 - не показывать
    $before = '<span class="current">'; // тег перед текущей "крошкой"
    $after = '</span>'; // тег после текущей "крошки"
    /* === КОНЕЦ ОПЦИЙ === */

    global $post;
    $home_url = home_url('/');
    $link_before = '<span itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">';
    $link_after = '</span>';
    $link_attr = ' itemprop="item"';
    $link_in_before = '<span itemprop="name">';
    $link_in_after = '</span>';
    $link = $link_before . '<a href="%1$s"' . $link_attr . '>' . $link_in_before . '%2$s' . $link_in_after . '</a>' . $link_after;
    $frontpage_id = get_option('page_on_front');
    $parent_id = ($post) ? $post->post_parent : '';
    $sep = ' ' . $sep_before . $sep . $sep_after . ' ';
    $home_link = $link_before . '<a href="' . $home_url . '"' . $link_attr . ' class="home">' . $link_in_before . $text['home'] . $link_in_after . '</a>' . $link_after;

    if (is_home() || is_front_page()) {

        if ($show_on_home) echo $wrap_before . $home_link . $wrap_after;

    } else {

        echo $wrap_before;
        if ($show_home_link) echo $home_link;

        if (is_category()) {
            $cat = get_category(get_query_var('cat'), false);
            if ($cat->parent != 0) {
                $cats = get_category_parents($cat->parent, TRUE, $sep);
                $cats = preg_replace("#^(.+)$sep$#", "$1", $cats);
                $cats = preg_replace('#<a([^>]+)>([^<]+)<\/a>#', $link_before . '<a$1' . $link_attr . '>' . $link_in_before . '$2' . $link_in_after . '</a>' . $link_after, $cats);
                if ($show_home_link) echo $sep;
                echo $cats;
            }
            if (get_query_var('paged')) {
                $cat = $cat->cat_ID;
                echo $sep . sprintf($link, get_category_link($cat), get_cat_name($cat)) . $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
            } else {
                if ($show_current) echo $sep . $before . sprintf($text['category'], single_cat_title('', false)) . $after;
            }

        } elseif (is_search()) {
            if (have_posts()) {
                if ($show_home_link && $show_current) echo $sep;
                if ($show_current) echo $before . sprintf($text['search'], get_search_query()) . $after;
            } else {
                if ($show_home_link) echo $sep;
                echo $before . sprintf($text['search'], get_search_query()) . $after;
            }

        } elseif (is_day()) {
            if ($show_home_link) echo $sep;
            echo sprintf($link, get_year_link(get_the_time('Y')), get_the_time('Y')) . $sep;
            echo sprintf($link, get_month_link(get_the_time('Y'), get_the_time('m')), get_the_time('F'));
            if ($show_current) echo $sep . $before . get_the_time('d') . $after;

        } elseif (is_month()) {
            if ($show_home_link) echo $sep;
            echo sprintf($link, get_year_link(get_the_time('Y')), get_the_time('Y'));
            if ($show_current) echo $sep . $before . get_the_time('F') . $after;

        } elseif (is_year()) {
            if ($show_home_link && $show_current) echo $sep;
            if ($show_current) echo $before . get_the_time('Y') . $after;

        } elseif (is_single() && !is_attachment()) {
            if ($show_home_link) echo $sep;
            if (get_post_type() != 'post') {
                $post_type = get_post_type_object(get_post_type());
                $slug = $post_type->rewrite;
                printf($link, $home_url . $slug['slug'] . '/', $post_type->labels->singular_name);
                if ($show_current) echo $sep . $before . get_the_title() . $after;
            } else {
                $cat = get_the_category();
                $cat = $cat[0];
                $cats = get_category_parents($cat, TRUE, $sep);
                if (!$show_current || get_query_var('cpage')) $cats = preg_replace("#^(.+)$sep$#", "$1", $cats);
                $cats = preg_replace('#<a([^>]+)>([^<]+)<\/a>#', $link_before . '<a$1' . $link_attr . '>' . $link_in_before . '$2' . $link_in_after . '</a>' . $link_after, $cats);
                echo $cats;
                if (get_query_var('cpage')) {
                    echo $sep . sprintf($link, get_permalink(), get_the_title()) . $sep . $before . sprintf($text['cpage'], get_query_var('cpage')) . $after;
                } else {
                    if ($show_current) echo $before . get_the_title() . $after;
                }
            }

            // custom post type
        } elseif (!is_single() && !is_page() && get_post_type() != 'post' && !is_404()) {
            $post_type = get_post_type_object(get_post_type());
            if (get_query_var('paged')) {
                echo $sep . sprintf($link, get_post_type_archive_link($post_type->name), $post_type->label) . $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
            } else {
                if ($show_current) echo $sep . $before . $post_type->label . $after;
            }

        } elseif (is_attachment()) {
            if ($show_home_link) echo $sep;
            $parent = get_post($parent_id);
            $cat = get_the_category($parent->ID);
            $cat = $cat[0];
            if ($cat) {
                $cats = get_category_parents($cat, TRUE, $sep);
                $cats = preg_replace('#<a([^>]+)>([^<]+)<\/a>#', $link_before . '<a$1' . $link_attr . '>' . $link_in_before . '$2' . $link_in_after . '</a>' . $link_after, $cats);
                echo $cats;
            }
            printf($link, get_permalink($parent), $parent->post_title);
            if ($show_current) echo $sep . $before . get_the_title() . $after;

        } elseif (is_page() && !$parent_id) {
            if ($show_current) echo $sep . $before . get_the_title() . $after;

        } elseif (is_page() && $parent_id) {
            if ($show_home_link) echo $sep;
            if ($parent_id != $frontpage_id) {
                $breadcrumbs = array();
                while ($parent_id) {
                    $page = get_page($parent_id);
                    if ($parent_id != $frontpage_id) {
                        $breadcrumbs[] = sprintf($link, get_permalink($page->ID), get_the_title($page->ID));
                    }
                    $parent_id = $page->post_parent;
                }
                $breadcrumbs = array_reverse($breadcrumbs);
                for ($i = 0; $i < count($breadcrumbs); $i++) {
                    echo $breadcrumbs[$i];
                    if ($i != count($breadcrumbs) - 1) echo $sep;
                }
            }
            if ($show_current) echo $sep . $before . get_the_title() . $after;
        } elseif (is_tag()) {
            if (get_query_var('paged')) {
                $tag_id = get_queried_object_id();
                $tag = get_tag($tag_id);
                echo $sep . sprintf($link, get_tag_link($tag_id), $tag->name) . $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
            } else {
                if ($show_current) echo $sep . $before . sprintf($text['tag'], single_tag_title('', false)) . $after;
            }
        } elseif (is_author()) {
            global $author;
            $author = get_userdata($author);
            if (get_query_var('paged')) {
                if ($show_home_link) echo $sep;
                echo sprintf($link, get_author_posts_url($author->ID), $author->display_name) . $sep . $before . sprintf($text['page'], get_query_var('paged')) . $after;
            } else {
                if ($show_home_link && $show_current) echo $sep;
                if ($show_current) echo $before . sprintf($text['author'], $author->display_name) . $after;
            }

        } elseif (is_404()) {
            if ($show_home_link && $show_current) echo $sep;
            if ($show_current) echo $before . $text['404'] . $after;

        } elseif (has_post_format() && !is_singular()) {
            if ($show_home_link) echo $sep;
            echo get_post_format_string(get_post_format());
        }
        echo $wrap_after;
    }
} // end of dimox_breadcrumbs()

/*Cut text*/
function content_excerpt($args = '')
{
    global $post;
    $default = array(
        'maxchar' => 350, // количество символов.
        'text' => '',  // какой текст обрезать (по умолчанию post_excerpt, если нет post_content.
        // Если есть тег <!--more-->, то maxchar игнорируется и берется все до <!--more--> вместе с HTML
        'save_format' => false, // Сохранять перенос строк или нет. Если в параметр указать теги, то они НЕ будут вырезаться: пр. '<strong><a>'
        'more_text' => 'Читать дальше...', // текст ссылки читать дальше
        'echo' => false, // выводить на экран или возвращать (return) для обработки.
    );
    if (is_array($args))
        $rgs = $args;
    else
        parse_str($args, $rgs);
    $args = array_merge($default, $rgs);
    extract($args);
    if (!$text) {
        $text = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
        $text = preg_replace('~\[[^\]]+\]~', '', $text); // убираем шоткоды, например:[singlepic id=3]
        // $text = strip_shortcodes( $text ); // или можно так обрезать шоткоды, так будет вырезан шоткод и конструкция текста внутри него
        // и только те шоткоды которые зарегистрированы в WordPress. И эта операция быстрая, но она в десятки раз дольше предыдущей
        // (хотя там очень маленькие цифры в пределах одной секунды на 50000 повторений)
        // для тега <!--more-->
        if (!$post->post_excerpt && strpos($post->post_content, '<!--more-->')) {
            preg_match('~(.*)<!--more-->~s', $text, $match);
            $text = trim($match[1]);
            $text = str_replace("\r", '', $text);
            $text = preg_replace("~\n\n+~s", "</p><p>", $text);
            $more_text = $more_text ? '<a class="kexc_moretext" href="' . get_permalink($post->ID) . '#more-' . $post->ID . '">' . $more_text . '</a>' : '';
            $text = '<p>' . str_replace("\n", '<br />', $text) . ' ' . $more_text . '</p>';
            if ($echo)
                return print $text;
            return $text;
        } elseif (!$post->post_excerpt)
            $text = strip_tags($text, $save_format);
    }
    // Обрезаем
    if (mb_strlen($text) > $maxchar) {
        $text = mb_substr($text, 0, $maxchar);
        $text = preg_replace('@(.*)\s[^\s]*$@s', '\\1 ...', $text); // убираем последнее слово, оно 99% неполное
    }
    // Сохраняем переносы строк. Упрощенный аналог wpautop()
    if ($save_format) {
        $text = str_replace("\r", '', $text);
        $text = preg_replace("~\n\n+~", "</p><p>", $text);
        $text = "<p>" . str_replace("\n", "<br />", trim($text)) . "</p>";
    }
    //$out = preg_replace('@\*[a-z0-9-_]{0,15}\*@', '', $out); // удалить *some_name-1* - фильтр смайлов
    if ($echo) return print $text;
    return $text;
}

remove_action('wp_head', 'wp_oembed_add_discovery_links');

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

//Поля постов
//require_once('inc/post-types.php');
// поля страницы и записей - загружаем через хук Carbon Fields
add_action('carbon_fields_register_fields', function() {
    require_once('inc/pages-fields.php');
    // поля страницы настроек
    require_once('inc/settings-fields.php');
});

/*add_filter('wpcf7_form_elements', function($content) {
    $content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*)<\/\1>/i', '\2', $content);
    return $content;
});*/

/**
 * Remove the breadcrumbs 
 */
add_action( 'init', 'woo_remove_wc_breadcrumbs' );
function woo_remove_wc_breadcrumbs() {
    remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0 );
}

function disable_woo_commerce_sidebar() {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10); 
}
add_action('init', 'disable_woo_commerce_sidebar');

add_action('init','remove_ordering');
function remove_ordering() {
    remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
}

add_action('init','remove_result_count');
function remove_result_count() {
    remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
}

add_filter( 'woocommerce_terms_is_checked_default', '__return_true' );

add_action('after_setup_theme', 'dev_load_theme_textdomain');
function dev_load_theme_textdomain() {
	load_theme_textdomain('ajaxsystems', get_template_directory());
}

add_action( 'woocommerce_product_query', 'prefix_custom_pre_get_posts_query' );
/**
 * Hide Product Cateories from targetted pages in WooCommerce
 * @link https://gist.github.com/stuartduff/bd149e81d80291a16d4d3968e68eb9f8#file-wc-exclude-product-category-from-shop-page-php
 *
 */
function prefix_custom_pre_get_posts_query( $q ) {
	
	if( is_shop() || is_page('shop') ) { // set conditions here
	    $tax_query = (array) $q->get( 'tax_query' );
	
	    $tax_query[] = array(
	           'taxonomy' => 'product_cat',
	           'terms'    => array( 17 ), // set product categories here
	           'operator' => 'IN'
	    );
	
	    $q->set( 'tax_query', $tax_query );
	}
}

/**
 * Change number of products that are displayed per page (shop page)
 */
add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 20 );

function new_loop_shop_per_page( $cols ) {
  // $cols contains the current number of products per page based on the value stored on Options -> Reading
  // Return the number of products you wanna show per page.
  $cols = 100;
  return $cols;
}

add_filter( 'wc_price', 'filter_function_name_9680', 10, 4 );
function filter_function_name_9680( $return, $price, $args, $unformatted_price ){
	$sep = wc_get_price_decimal_separator();
	$return = str_replace($sep . "00<", $sep . "-<", $return);

	return $return;
}

function set_price_for_feed( $post_id ) {
    $post_type = get_post_type($post_id);
    // If this is just a revision, do nothing.
    if ( wp_is_post_revision( $post_id )|| "product" != $post_type  ) {
        return;
    }
	
	if($_POST) {
		//gtin
		if(!($_POST["_gtin"] ?? null)) {
			$base = "8057457612937";
			$idLength = mb_strlen(strval($post_id), "UTF-8");
			$newVal = mb_substr($base, 0, -$idLength, "UTF-8") . $post_id;
			$_POST["_gtin"] = $newVal;
		}
	
		//price for feed
		$price = 0;
		$rate = 1;
		if(($_POST["_tax_status"] ?? '') == "taxable" && isset($_POST["_tax_class"]))
		{
			$ratesArray = WC_Tax::get_rates($_POST["_tax_class"]);
			if(!empty($ratesArray))
			{
				$rates = reset($ratesArray);
			}
			if(($rates["rate"] ?? 0) && $rates["rate"] > 0)
			{
				$rate = 1 + floatval($rates["rate"]) / 100;
			}
		}
		$addonsPrice = 0;
		if(isset($_POST['product_addon_option_price']) && !empty($_POST['product_addon_option_price']))
		{
			foreach($_POST['product_addon_option_price'] as $optPrices) {
				if(isset($optPrices[0]) && $optPrices[0] > 0) {
					$addonsPrice += floatval($optPrices[0]);
				}
			}
		}
		$productPrice = 0;
		if ( isset( $_POST['_sale_price'] ) && $_POST['_sale_price'] > 0 ) {
			$productPrice = floatval($_POST['_sale_price']);
		}
		elseif ( isset( $_POST['_regular_price'] ) && $_POST['_regular_price'] > 0 ) {
			$productPrice = floatval($_POST['_regular_price']);
		}
		$price = ($productPrice + $addonsPrice) * $rate;
		if($price > 0)
		{
			$_POST['_price_for_feed'] = sprintf("%.2f", round($price, 2) );
		}
	}
}
add_action( 'save_post', 'set_price_for_feed' );

function action_woocommerce_load_shipping_methods() {
    if(!is_admin()) {
	    if ( ! session_id() && ! headers_sent() ) {
		    session_start();
	    }
	    if(WC()->session ?? null) {
		    WC()->session->__unset( 'delivery_labels' );
	    }
        elseif($_SESSION["delivery_labels"] ?? null) {
		    unset($_SESSION["delivery_labels"]);
	    }
    }
}
add_action( 'woocommerce_load_shipping_methods', 'action_woocommerce_load_shipping_methods');
function change_deilvery_label( $label, $method ) {
	$noDateShippingId = "free_shipping:4";
	$label = $method->get_label();
	if ( 'free_shipping' === $method->method_id && $method->id != $noDateShippingId && WC()->customer->get_shipping_country() == "NL")
	{
		$postData = $_REQUEST["post_data"] ?? '';
		parse_str($postData, $data);
		$date = get_shipping_method_delivery_date($method->id, (($data["h_deliverydate"] ?? null) ? strtotime($data["h_deliverydate"]) : null));
		$days = array('Zondag', 'Maandag', 'Dinsdag', 'Woensdag', 'Donderdag', 'Vrijdag', 'Zaterdag');
		$dayOfWeek = date('w', strtotime($date));
		$label = $days[$dayOfWeek] . (strpos($label, "22:00") !== false ? "avond" : "") . " " . $label;
		$deliveryLabels = WC()->session->get('delivery_labels') ?? array();
		if($deliveryLabels[$method->id] ?? null) {
			unset($deliveryLabels[$method->id]);
		}
		if(in_array($label, $deliveryLabels))
		{
			$oldDate = strtotime($date);
			$date = get_shipping_method_delivery_date($method->id, $oldDate, true);
			$dayOfWeek = date('w', strtotime($date));
			$origLabel = $method->get_label();
			$label = $days[$dayOfWeek] . (strpos($label, "22:00") !== false ? "avond" : "") . " " . $origLabel;
		}
		$deliveryLabels[$method->id] = $label;
		WC()->session->set('delivery_labels', $deliveryLabels);
		if($method->id == WC()->session->get( 'chosen_shipping_methods' )[0]) {
			WC()->session->set( 'custom_deliverydate', $data["h_deliverydate"] ?? null );
			WC()->session->set( 'user_deliverydate', date("j-n-Y", strtotime($date)) );
		}
	}
	else {
		if($method->id == WC()->session->get( 'chosen_shipping_methods' )[0] || WC()->customer->get_shipping_country() != "NL") {
			WC()->session->__unset( 'custom_deliverydate' );
			WC()->session->__unset( 'user_deliverydate' );
		}
		if(WC()->customer->get_shipping_country() != "NL")
		{
			WC()->session->__unset( 'delivery_labels' );
		}
	}

	return $label;
}
add_filter( 'woocommerce_cart_shipping_method_full_label', 'change_deilvery_label', 10, 2 );

add_action('woocommerce_checkout_update_order_review', 'checkout_update_refresh_shipping_methods', 10, 1);
function checkout_update_refresh_shipping_methods( $post_data ) {
	$packages = WC()->cart->get_shipping_packages();
	foreach ($packages as $package_key => $package ) {
		WC()->session->set( 'shipping_for_package_' . $package_key, false ); // Or true
	}
}
add_filter( 'woocommerce_package_rates' , 'my_sort_shipping_methods', 10, 2 );
function my_sort_shipping_methods( $rates, $package ) {
	if ( empty( $rates ) ) return;
	if ( ! is_array( $rates ) ) return;

	if(WC()->session && WC()->session->get('delivery_dates')) {
		uasort( $rates, function ( $a, $b ) {
			if ( $a->method_id == "service_point_shipping_method" ) {
				return 1;
			} elseif ( $b->method_id == "service_point_shipping_method" ) {
				return - 1;
			}
			$delivery_dates = WC()->session->get( 'delivery_dates' ) ?? [];
			$date1 = $delivery_dates[ $a->id ] ?? null;
			$date2 = $delivery_dates[ $b->id ] ?? null;
			if ( ! $date1 || ! $date2 ) {
				return 0;
			}
			//sort if the same day too
			if ( $date1 == $date2 ) {
				if ( strpos( $a->get_label(), "22:00" ) !== false ) {
					return 1;
				}
			}

			return strtotime( $date1 ) - strtotime( $date2 );
		} );
	}

	return $rates;
}

function get_shipping_method_delivery_date($methodId, $curDate=null, $getNextDay=false) {
	$options = get_option( 'delivery_settings' );
	//delivery date settings
	$ddSettings = array();
	$eveningDeliveryId = "free_shipping:6";
	$nextDayDeliveryId = "free_shipping:7";
	$nextDayEveningDeliveryId = "free_shipping:8";
	$servicePointDeliveryId = "service_point_shipping_method:9";
	//
	$ddSettings[0] = array();
	$ddSettings[0]["cat_slug"] = array();
	$ddSettings[0]["shipping_ids"] = array($eveningDeliveryId, $nextDayEveningDeliveryId);
	$ddSettings[0]["same_day_cut_off"] = ($options[0]["same_day_cut_off"] ?? -1) >= 0 ? intval($options[0]["same_day_cut_off"]) : 11;
	$ddSettings[0]["next_day_cut_off"] = ($options[0]["next_day_cut_off"] ?? -1) >= 0 ? intval($options[0]["next_day_cut_off"]) : 24;
	$ddSettings[0]["weekdays"] = array(1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5);
	$ddSettings[0]["order_weekdays"] = array(1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6);
	//
	$ddSettings[1] = array();
	$ddSettings[1]["cat_slug"] = array();
	$ddSettings[1]["shipping_ids"] = array($nextDayDeliveryId);
	$ddSettings[1]["same_day_cut_off"] = ($options[1]["same_day_cut_off"] ?? -1) >= 0 ? intval($options[1]["same_day_cut_off"]) : 0;
	$ddSettings[1]["next_day_cut_off"] = ($options[1]["next_day_cut_off"] ?? -1) >= 0 ? intval($options[1]["next_day_cut_off"]) : 11;
	$ddSettings[1]["weekdays"] = array(1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6);
	$ddSettings[1]["order_weekdays"] = array(1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6);
	
	$siteDate = current_time( 'timestamp' );
	$hours = date("H", $siteDate);
	$diff = null;
	if(!$curDate)
	{
		$curDate = $siteDate;
	}
	elseif(strtotime(date("d.m.Y", $curDate)) > strtotime(date("d.m.Y", $siteDate)))
	{
		$hours = 0;
		$timeDiff = strtotime(date("d.m.Y", $siteDate)) - strtotime(date("d.m.Y", $curDate));
	}
	$dayOfWeek = date("w", $curDate);
	$w = null;
	$date = null;
	$catArray = array();
	//get the product categories from the  cart
	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
		$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
		if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
			$categories = get_the_terms($_product->get_id(), 'product_cat');
			foreach($categories as $category) {
				$catArray[$category->term_id] = $category->slug;
			}
		}
	}
	//find needed settings
	$sIndex = 0;
	foreach($ddSettings as $ind => $settings) {
		$catFound = false;
		if(!empty($settings["cat_slug"])) {
			foreach($catArray as $catSlug)
			{
				if(in_array($catSlug, $settings["cat_slug"])) {
					$catFound = true;
					break;
				}
			}
		}
		if($catFound || empty($settings["cat_slug"]))
		{
			if(empty($settings["shipping_ids"]) || in_array($methodId, $settings["shipping_ids"]))
			{
				$sIndex = $ind;
			}
		}
	}
	
	$w = $dayOfWeek;
	if(!$getNextDay)
	{
		$w = calcWeekDay($w, $diff, $ddSettings[$sIndex]["weekdays"], $hours, $ddSettings[$sIndex]["same_day_cut_off"], $ddSettings[$sIndex]["next_day_cut_off"], $ddSettings[$sIndex]["order_weekdays"]);
	}
	else
	{
		$w = getClosestWeekDay($w, $ddSettings[$sIndex]["weekdays"]);
	}
	
	$addDays = $w - $dayOfWeek;
	if($addDays < 0)
	{
		$addDays += 7;
	}
	
	if(!$addDays)
	{
		$date = date("d.m.Y", $curDate);
	}
	else {
		$date = date("d.m.Y", strtotime("+" . $addDays . " day", $curDate));
	}
	
	//add holidays
	$firstDate = "03.01.2020";
	/*if(in_array($eveningDeliveryId, $ddSettings[$sIndex]["shipping_ids"]) || in_array($nextDayEveningDeliveryId, $ddSettings[$sIndex]["shipping_ids"])) {
		$firstDate = "30.12.2019";
	}*/
	if(strtotime($date) < strtotime($firstDate)) {
		$date = $firstDate;
	}
	
	return $date;
}
function calcWeekDay($w, $diff, $weekdays, $hours, $sameDayCutOff, $nexDayCutOff, $orderWeekdays) {
	//check cut-off params
	if($diff === null || $diff < 0)
	{
		$subDiff = 0;
		if($diff < 0)
		{
			$subDiff = $diff + 1;
		}
		if(!isset($orderWeekdays[$w]))
		{
			$hours = 0;
		}
		if($sameDayCutOff > $hours) {
			$diff = 0;
		}
        elseif($nexDayCutOff > $hours || $sameDayCutOff > 0) {
			$diff = 1;
		}
		else {
			$diff = 2;
		}
		if($subDiff < 0)
		{
			$diff += $subDiff;
			if($diff < 0)
			{
				$diff = 0;
			}
		}

	}
	$hours = 0;

	if(empty($weekdays)) {
		return ($w + $diff <= 7 ? $w + $diff : $w + $diff - 7);
	}

	if(!isset($weekdays[$w])) {
		$w = ($w + 1 <= 7 ? $w + 1 : $w + 1 - 7);
		$w = calcWeekDay($w, $diff, $weekdays, $hours, $sameDayCutOff, $nexDayCutOff, $orderWeekdays);
	}
	else {
		$oldW = $w;
		$oldD = $diff;
		$w = ($w + $diff <= 7 ? $w + $diff : $w + $diff - 7);
		for($i = 0; $i < $oldD; $i++) {
			if(isset($orderWeekdays[$oldW + $i])) {
				$diff--;
			}
		}
		if(!isset($weekdays[$w]) || $diff > 0) {
			$w = calcWeekDay($w, $diff, $weekdays, $hours, $sameDayCutOff, $nexDayCutOff, $orderWeekdays);
		}
	}

	return $w;
}
function getClosestWeekDay($w, $weekdays)
{
	if(!empty($weekdays))
	{
		do
		{
			$w = ($w + 1 <= 7 ? $w + 1 : $w + 1 - 7);
		}
		while(!isset($weekdays[$w]));
	}
	return $w;
}

add_filter( 'woocommerce_checkout_create_order', 'change_delivery_date', 10, 1 );
function change_delivery_date($order) {
	$newDate = ($_POST['user_deliverydate'] ?? null) ? sanitize_text_field( $_POST['user_deliverydate'] ) : sanitize_text_field( WC()->session->get( 'user_deliverydate' ) ?? '' );
	if($newDate) {
		$_POST["h_deliverydate"] = $newDate;
		
		$months = array("January","February","March","April","May","June","July","August","September","October","November","December");
		$monthsDutch = array("januari","februari","maart","april","mei","juni","juli","augustus","september","oktober","november","december");
		$_POST["e_deliverydate"] = str_replace($months, $monthsDutch, date("d F, Y", strtotime($newDate)));
	}
	
	return $order;
}

//Register Settings Function
function theme_settings_delivery(){
    register_setting( 'delivery_settings', 'delivery_settings' );
}

//Add settings to page menu
function add_settings_delivery() {
    add_menu_page( __( 'Order Delivery Time' ), __( 'Order Delivery Time' ), 'manage_options', 'delivery_settings', 'theme_settings_page_delivery');
}

//Add Actions
add_action( 'admin_init', 'theme_settings_delivery' );
add_action( 'admin_menu', 'add_settings_delivery' );

//Start Setting Page
function theme_settings_page_delivery() {

    if ( ! isset( $_REQUEST['updated'] ) )
        $_REQUEST['updated'] = false;

    ?>

    <div>
        <div id="icon-options-general"></div>
        <h2 id="title"><?php _e( 'Order Delivery Settings' ) //your admin panel title ?></h2>
        <?php
        //show saved options message
        if ( false !== $_REQUEST['updated'] ) : ?>
            <div><p><strong><?php _e( 'Options saved' ); ?></strong></p></div>
        <?php endif; ?>

        <form method="post" action="options.php">
            <?php settings_fields( 'delivery_settings' ); ?>
            <?php $options = get_option( 'delivery_settings' ); ?>
            <h3>Evening Delivery</h3>
			<table>
                <tr valign="top">
                    <th scope="row"><?php _e( 'Same Day Cut-off Time' ); ?></th>
                    <td><input id="delivery_settings[0][same_day_cut_off]" type="text" size="2" name="delivery_settings[0][same_day_cut_off]" value="<?php esc_attr_e( $options[0]['same_day_cut_off'] ); ?>" />
                    </td>
                </tr>
				<tr valign="top">
                    <th scope="row"><?php _e( 'Next Day Cut-off Time' ); ?></th>
                    <td><input id="delivery_settings[0][next_day_cut_off]" type="text" size="2" name="delivery_settings[0][next_day_cut_off]" value="<?php esc_attr_e( $options[0]['next_day_cut_off'] ); ?>" />
                    </td>
                </tr>
            </table>
			<h3>Day Delivery</h3>
			<table>
                <tr valign="top">
                    <th scope="row"><?php _e( 'Same Day Cut-off Time' ); ?></th>
                    <td><input id="delivery_settings[1][same_day_cut_off]" type="text" size="2" name="delivery_settings[1][same_day_cut_off]" value="<?php esc_attr_e( $options[1]['same_day_cut_off'] ); ?>" />
                    </td>
                </tr>
				<tr valign="top">
                    <th scope="row"><?php _e( 'Next Day Cut-off Time' ); ?></th>
                    <td><input id="delivery_settings[1][next_day_cut_off]" type="text" size="2" name="delivery_settings[1][next_day_cut_off]" value="<?php esc_attr_e( $options[1]['next_day_cut_off'] ); ?>" />
                    </td>
                </tr>
            </table>
			
            <p><input name="submit" id="submit" value="Save Changes" type="submit"></p>
        </form>

    </div>

    <?php
}

//remove category label from title
add_filter( 'get_the_archive_title', function( $title ){
	return preg_replace('~^[^:]+: ~', '', $title );
});

add_action( 'template_redirect', 'remove_coupons' );
function remove_coupons() {
	if(isset($_GET["delete_coupon"]))
	{
		WC()->cart->remove_coupons();
		wp_safe_redirect(wc_get_checkout_url());
		exit();
	}
}

function remove_yoast_meta_title_untranslated ( $myfilter ) {
	$curLang = function_exists("pll_current_language") ? pll_current_language("slug") : "nl";
    if (is_product() && $curLang != "nl" ) {
        return get_the_title() . " — " . get_bloginfo("name");
    }
    return $myfilter;
}
add_filter( 'wpseo_title', 'remove_yoast_meta_title_untranslated' );
function remove_yoast_meta_description_untranslated ( $myfilter ) {
	$curLang = function_exists("pll_current_language") ? pll_current_language("slug") : "nl";
    if (is_product() && $curLang != "nl" ) {
        return strip_tags(get_the_excerpt());
    }
    return $myfilter;
}
add_filter( 'wpseo_metadesc', 'remove_yoast_meta_description_untranslated' );

function mysite_woocommerce_order_delivery( $order_id = null ) {
	if(!$order_id)
	{
		$order_id = intval($_GET["order_id"] ?? 0);
	}
	if(isset($_GET["delivery_export"]) && $order_id > 0 && current_user_can("administrator")) {
		$order = wc_get_order( $order_id );
		$order_data = $order->get_data();
		$deliveryApiKey = "8UJXwgZU9BZrM921s0K1dwebYqmt35HcZqawHaqR";
		$deliveryClientId = 81;
		$params = array();
		$params["client_id"] = $deliveryClientId;
		$params["title"] = $order->get_order_number();
		$params["delivery_date"] = date("Y-m-d H:i:s");
		$fields = http_build_query($params);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://api.aendelivery.nl/deliveries');
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('X-API-Key: ' . $deliveryApiKey));
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		curl_close($ch);
		$res = json_decode($response, true);
		//print_r($res);
		$deliveryId = intval($res["inserted_id"] ?? 0);
		if($deliveryId > 0) {
			$addressField = $order_data['shipping']['address_1'];
			if(trim($order_data['shipping']['address_2']))
			{
				$addressField .= " " . $order_data['shipping']['address_2'];
			}
			$address = explode(" ", str_replace(",", " ", $addressField));
			$address1 = "";
			$address2 = "";
			foreach($address as $ind => $adr){
				if($ind < count($address) - 1) {
					$address1 .= " " . $adr;
				}
				else {
					$address2 = $adr;
				}
			}
			$params = array();
			$params["delivery_id"] = $deliveryId;
			$params["parcel_title"] = $order->get_order_number();
			$params["length"] = 20;
			$params["width"] = 17;
			$params["height"] = 6;
			$params["weight"] = 2;
			$params["parcel_type"] = 7;
			$params["parcel_pickup_street"] = "Sluis";
			$params["parcel_pickup_number"] = 23;
			$params["parcel_pickup_postal_code"] = "2376AS";
			$params["parcel_pickup_city"] = "Nieuwe Wetering";
			$params["parcel_pickup_country"] = "Nederland";
			$params["parcel_pickup_contact"] = "Marcel Randshuizen";
			$params["parcel_pickup_phone"] = "0232050100";
			$params["parcel_pickup_company"] = "Mr-Beveiliging";
			$params["parcel_delivery_street"] = trim($address1);
			$params["parcel_delivery_number"] = trim($address2);
			$params["parcel_delivery_postal_code"] = str_replace(" ", "", $order_data['shipping']['postcode']);
			$params["parcel_delivery_city"] = $order_data['shipping']['city'];
			$params["parcel_delivery_country"] = WC()->countries->countries[$order_data['shipping']['country']];
			$params["parcel_delivery_contact"] = $order_data['shipping']['first_name'] . " " . $order_data['shipping']['last_name'];
			$params["parcel_delivery_phone"] = preg_replace('/\D/', '', $order_data['billing']['phone']);
			$params["parcel_comment"] = "";
			if($order_data['shipping']['company']) {
				$params["parcel_delivery_company"] = $order_data['shipping']['company'];
			}
			$params["parcel_delivery_email"] = $order_data['billing']['email'];
			$params["parcel_duplicate"] = "Enkel pakket";
			$params["status"] = 2;
			$fields = http_build_query($params);
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, 'https://api.aendelivery.nl/parcels');
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('X-API-Key: ' . $deliveryApiKey));
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$response = curl_exec($ch);
			curl_close($ch);
			$res = json_decode($response, true);
			wp_safe_redirect($_SERVER["HTTP_REFERER"]);
			exit();
		}
	}
}
add_action( 'template_redirect', 'mysite_woocommerce_order_delivery', 10, 1 );

add_filter( 'woocommerce_admin_order_actions', 'add_custom_delivery_export', 100, 2 );
function add_custom_delivery_export( $actions, $order ) {
	if ( $order->has_status( array( 'processing' ) ) ) {
		$action_slug = "aendelivery";
		// Set the action button
		$actions[$action_slug] = array(
			'url'       => home_url() . "/?delivery_export&order_id=" . $order->get_id(),
			'name'      => __( 'Export to a&delivery', 'woocommerce' ),
			'action'    => $action_slug,
		);
	}

	return $actions;
}
// Set Here the WooCommerce icon for your action button
add_action( 'admin_head', 'add_custom_order_status_actions_button_css' );
function add_custom_order_status_actions_button_css() {
	$action_slug = "aendelivery"; // The key slug defined for your action button
	echo '<style>.wc-action-button-'.$action_slug.'::after { font-family: woocommerce !important; content: "\e029" !important; }</style>';
}

// Add an aendelivery export button only for shop_order post type (order edit pages)
add_action( 'add_meta_boxes', 'add_meta_boxes_aen' );
function add_meta_boxes_aen()
{
    add_meta_box( 'aen_meta_box', __( 'Export to a&delivery', 'woocommerce' ),
        'aen_metabox_content', 'shop_order', 'normal', 'default');
}
function aen_metabox_content(){
    $post_id = isset($_GET['post']) ? $_GET['post'] : false;
    if(! $post_id ) return; // Exit

	$order = wc_get_order( $post_id );
	if(!empty($order))
	{
		if ( $order->has_status( array( 'processing' ) ) ) {
			echo "<p><a class='button' href='" . home_url() . "/?delivery_export&order_id=" . $order->get_id() . "'>" . __( 'Export to a&delivery', 'woocommerce' ) . "</a></p>";
		}
		else {
			echo "<p>Export works for 'processing' orders.</p>";
		}
	}
}

/*Серверная сторона AJAX запроса добавление в Корзину из Wizard*/
add_action('wp_ajax_nopriv_wizard_add_to_cart', 'wizard_add_to_cart');
add_action('wp_ajax_wizard_add_to_cart', 'wizard_add_to_cart'); // For logged in users
function wizard_add_to_cart()
{
    if (isset($_POST['data'])) {
        $products = $_POST['data'];
        $result = array();
        foreach ($products as $product) {
            $wc_product = wc_get_product($product['id']);
            if ($wc_product) {
                $quantity = 1;
                if ($product['count']) {
                    $quantity = $product['count'];
                }

                $variation_id = 0;
                if ($product['addon_name']) {
                    $variation_id = $product['addon_name'];
                }

                $color = 'Wit';
                if ($product['addon_value'] == 'zwart-1') {
                    $color = 'Zwart';
                }
                if ($product['addon_value'] == 'wit-2') {
                    $color = 'Wit';
                }
                $return = WC()->cart->add_to_cart($wc_product->get_id(), $quantity/*, $variation_id, $variation*/);
                if ($return) {
                    WC()->cart->cart_contents[$return]["addons"][0]['name'] = 'Kleur';
                    WC()->cart->cart_contents[$return]["addons"][0]['value'] = $color;
                    WC()->cart->set_session();
                }
                array_push($result, $return);
            }
        }
        echo(json_encode($result));
    } else {
        echo 'fail';
    }
    wp_die();
}

/*Серверная сторона AJAX запроса очистка Корзины из Сheckout*/
add_action('wp_ajax_nopriv_empty_cart', 'empty_cart');
add_action('wp_ajax_empty_cart', 'empty_cart'); // For logged in users
function empty_cart()
{
    if (isset($_POST['data'])) {
        $data = $_POST['data'];
        WC()->cart->empty_cart();
        /*Общие суммы*/
        $result['cart_subtotal'] = sprintf("%01.2f", WC()->cart->subtotal_ex_tax);
        $result['cart_total'] = sprintf("%01.2f", WC()->cart->total);
        $result['cart_taxes_total'] = sprintf("%01.2f", $result['cart_total'] - $result['cart_subtotal']);
        $result['cart_total_count'] = WC()->cart->get_cart_contents_count();
        echo(json_encode($result));
    } else {
        echo 'fail';
    }
    wp_die();
}

/**/
/**/
/* ------- Modifications by Dario ------- */
/**/
/**/

// To delete when the product price number font malformation problem is solved

add_action( 'wp_head' , 'mr_temp_css' , 500 );

function mr_temp_css() {
	$css = '
	<style type="text/css">
	.catalogPageSection1 .item .priceWrapper .price .amount bdi {
		font-family: MontserratBold;
		font-size: 28px;
		line-height: 30px;
	}
	</style>
	';

	echo $css;
}


/**
 * Fix missing featured image nonce caused by Carbon Fields plugin
 *
 * Carbon Fields calls wp_enqueue_media() without the post argument,
 * which can cause wp.media.view.settings.post.nonce to be undefined.
 * This fix ensures the nonce is always available for the featured image AJAX call.
 *
 * @see wp-includes/js/media-editor.js - wp.media.featuredImage.set()
 * @see wp-admin/includes/ajax-actions.php - wp_ajax_get_post_thumbnail_html()
 */
add_action('admin_footer-post.php', 'fix_featured_image_nonce');
add_action('admin_footer-post-new.php', 'fix_featured_image_nonce');
function fix_featured_image_nonce() {
      global $post;
      if (!$post) return;
      ?>
      <script>
      (function($) {
          // Fix 1: Ensure nonce is set (Carbon Fields removes it)
          if (typeof wp !== 'undefined' && wp.media && wp.media.view && wp.media.view.settings && wp.media.view.settings.post) {
              if (!wp.media.view.settings.post.nonce) {
                  wp.media.view.settings.post.nonce = '<?php echo wp_create_nonce('update-post_' . $post->ID); ?>';
              }
          }

          // Fix 2: Ensure featured image selection is properly handled
          $(document).on('click', '.media-modal .media-button-select', function() {
              var $modal = $(this).closest('.media-modal');
              var title = $modal.find('.media-frame-title h1').text();

              // Only handle Featured Image modal
              if (title === 'Featured image' || title === 'Uitgelichte afbeelding') {
                  setTimeout(function() {
                      var frame = wp.media.featuredImage.frame();
                      if (frame && frame.state()) {
                          var selection = frame.state().get('selection');
                          if (selection && selection.length) {
                              var attachment = selection.first();
                              if (attachment && attachment.id) {
                                  wp.media.featuredImage.set(attachment.id);
                              }
                          }
                      }
                  }, 100);
              }
          });
      })(jQuery);
      </script>
      <?php
  }

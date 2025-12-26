<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

/*Home page*/
Container::make('post_meta', __('Content', 'mmpris-admin'))
    ->where('post_type', '=', 'page')
    ->where('post_template', '=', 'page-main.php')
    ->add_fields(array(
        Field::make('complex', 'slider_top', __('Top Slider', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('slides', 'mmpris-admin'), 'singular_name' => __('slide', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('image', 'background', __('Slide', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
                Field::make('text', 'title', __('Slide title', 'mmpris-admin')),
				Field::make('textarea', 'subtitle', __('Subtitle', 'mmpris-admin')),
				Field::make('text', 'video', __('Video', 'mmpris-admin')),
            )),
        Field::make('complex', 'slider_addon', __('Info items', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('items', 'mmpris-admin'), 'singular_name' => __('item', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('text', 'title', __('Title', 'mmpris-admin')),
                Field::make('image', 'image', __('Image', 'mmpris-admin'))->set_value_type( 'url' ),
                Field::make('text', 'text', __('Text', 'mmpris-admin'))->set_required(1),
            )),
		Field::make('text', 'new_systems_title', __('New security systems title', 'mmpris-admin')),
		Field::make('complex', 'slider_black', __('Black Color Slider', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('slides', 'mmpris-admin'), 'singular_name' => __('slide', 'mmpris-admin')))
			->add_fields(array(
                Field::make('image', 'img', __('Slide', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
            )),
		Field::make('complex', 'slider_white', __('White Color Slider', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('slides', 'mmpris-admin'), 'singular_name' => __('slide', 'mmpris-admin')))
			->add_fields(array(
                Field::make('image', 'img', __('Slide', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
            )),
		Field::make('rich_text', 'below_slider', __('Text Below Slider', 'mmpris-admin')),
        Field::make('text', 'advantages_title', __('Advantages Title', 'mmpris-admin')),
        Field::make('complex', 'advantages', __('Advantages Items', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('items', 'mmpris-admin'), 'singular_name' => __('item', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('image', 'icon', __('Icon', 'mmpris-admin'))->set_value_type( 'url' ),
                Field::make('text', 'title', __('Title', 'mmpris-admin'))->set_required(1),
				Field::make('textarea', 'text', __('Text', 'mmpris-admin')),
            )),
		Field::make('complex', 'jeweller_info', __('Jeweller Info', 'mmpris-admin'))
			->add_fields(array(
                Field::make('textarea', 'text', __('Item', 'mmpris-admin'))->set_required(1)
            )),
		Field::make('text', 'jewellery_title', __('Jewellery Technology Title', 'mmpris-admin')),
		Field::make('rich_text', 'jewellery_text', __('Jewellery Technology Text', 'mmpris-admin')),
        Field::make('text', 'jewellery_video', __('Jewellery Technology Video', 'mmpris-admin')),
		Field::make('complex', 'slider_design', __('Stylish Design Slider', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('slides', 'mmpris-admin'), 'singular_name' => __('slide', 'mmpris-admin')))
			->add_fields(array(
                Field::make('image', 'img', __('Slide', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
            )),
		Field::make('rich_text', 'design_text', __('Stylish Design Text', 'mmpris-admin')),
		Field::make('complex', 'other_advantages', __('Other advantages', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('items', 'mmpris-admin'), 'singular_name' => __('item', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('text', 'title', __('Title', 'mmpris-admin')),
                Field::make('image', 'icon', __('Icon', 'mmpris-admin'))->set_value_type( 'url' ),
                Field::make('textarea', 'text', __('Text', 'mmpris-admin'))->set_required(1),
            )),
		Field::make('textarea', 'app_subtitle', __('Ajax App Subtitle', 'mmpris-admin')),
		Field::make('rich_text', 'app_text', __('Ajax App Text', 'mmpris-admin')),
		Field::make('complex', 'awards_slider', __('Awards Slider', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('items', 'mmpris-admin'), 'singular_name' => __('item', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('image', 'img', __('Image', 'mmpris-admin'))->set_value_type( 'url' ),
                Field::make('text', 'title', __('Title', 'mmpris-admin'))->set_required(1),
				Field::make('text', 'subtitle', __('Subtitle', 'mmpris-admin')),
				Field::make('textarea', 'text', __('Text', 'mmpris-admin')),
            )),
    ));
	
Container::make('post_meta', __('Content', 'mmpris-admin'))
    ->where('post_type', '=', 'product')
    ->add_fields(array(
        Field::make('complex', 'slider_black', __('Black Color Slider', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('slides', 'mmpris-admin'), 'singular_name' => __('slide', 'mmpris-admin')))
			->add_fields(array(
                Field::make('image', 'img', __('Slide', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
            )),
		Field::make('complex', 'slider_white', __('White Color Slider', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('slides', 'mmpris-admin'), 'singular_name' => __('slide', 'mmpris-admin')))
			->add_fields(array(
                Field::make('image', 'img', __('Slide', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
            )),
		Field::make('rich_text', 'advantages', __('Advantages', 'mmpris-admin')),
		Field::make('file', 'manual', __('Manual', 'mmpris-admin'))->set_value_type( 'url' ),
		Field::make('complex', 'tech_specs', __('Tech specs', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('specs', 'mmpris-admin'), 'singular_name' => __('spec', 'mmpris-admin')))
			->add_fields(array(
                Field::make('text', 'label', __('Label', 'mmpris-admin'))->set_required(1),
				Field::make('text', 'spec_value', __('Value', 'mmpris-admin')),
            )),
		Field::make('complex', 'components', __('Components', 'mmpris-admin'))
			->setup_labels(array('plural_name' => __('components', 'mmpris-admin'), 'singular_name' => __('component', 'mmpris-admin')))
			->add_fields(array(
                Field::make('image', 'icon', __('Icon', 'mmpris-admin'))->set_required(1)->set_value_type( 'url' ),
				Field::make('text', 'title', __('Title', 'mmpris-admin')),
            )),
		Field::make('text', 'gtin', __('Gtin', 'mmpris-admin')),
		Field::make('text', 'price_for_feed', __('Price for feed', 'mmpris-admin')),
		Field::make('text', 'brand', __('Brand', 'mmpris-admin'))->set_default_value('ajax'),
    ));






/*Installation page*/
Container::make('post_meta', __('Content', 'mmpris-admin'))
    ->where('post_type', '=', 'page')
    ->where('post_template', '=', 'page-install.php')
    ->add_fields(array(
        Field::make('text', 'installation_title', __('Title at the top', 'mmpris-admin')),
        Field::make('image', 'installation_image_top', __('Image at the top', 'mmpris-admin')),
        Field::make('image', 'installation_image_man', __('Image man at the top', 'mmpris-admin')),
        Field::make('rich_text', 'installation_text_below_image', __('Text below image', 'mmpris-admin')),
        Field::make('text', 'installation_info_block_text', __('Info block text', 'mmpris-admin')),
        Field::make('complex', 'installation_items', __('Items image and picture', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('Items', 'mmpris-admin'), 'singular_name' => __('Item', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('image', 'image', __('Item image', 'mmpris-admin')),
                Field::make('rich_text', 'text', __('Item text', 'mmpris-admin')),
            )),
        Field::make('complex', 'installation_notes', __('Notes at the bottom of the page', 'mmpris-admin'))
            ->setup_labels(array('plural_name' => __('Notes', 'mmpris-admin'), 'singular_name' => __('Note', 'mmpris-admin')))
            ->add_fields(array(
                Field::make('text', 'text', __('Note text', 'mmpris-admin')),
            )),
		Field::make( 'association', 'product', __( 'Product' ) )
		->set_types( array(
			array(
				'type'      => 'post',
				'post_type' => 'product',
			)
		) ),
    ));

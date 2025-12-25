<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

$fieldsArray = array(
            Field::make('text', 'address', __('Address','mmpris-admin')),
            Field::make('text', 'schedule', __('Working Hours','mmpris-admin')),
			Field::make('text', 'email', __('Email','mmpris-admin')),
            Field::make('text', 'fax', __('Fax','mmpris-admin')),
            Field::make('textarea', 'phone', __('Phone Numbers','mmpris-admin')),
			//Field::make('text', 'hot_news', __('Hot News','mmpris-admin')),
			Field::make('checkbox', 'show_vac', __('Show vacation message','mmpris-admin')),
			Field::make('textarea', 'vac_message', __('Vacation message','mmpris-admin')),
    );

if(function_exists("pll_languages_list"))
{
	$langList = pll_languages_list(array('fields'=>'slug'));
	if(!empty($langList))
	{
		foreach($langList as $lang)
		{
			$fieldsArray[] = Field::make('text', 'hot_news_' . $lang, __('Hot News (' . strtoupper($lang) . ")",'mmpris-admin'));
		}
	}
}

Container::make('theme_options', 'Theme Options')
		->add_tab(__('Contacts','mmpris-admin'),$fieldsArray);

<?php
/*
Plugin Name: Google Language Translator
Plugin URI: http://www.studio88design.com/plugins/google-language-translator
Version: 3.0.5
Description: The MOST SIMPLE Google Translator plugin.  This plugin adds Google Translator to your website by using a single shortcode, [google-translator]. Settings include: layout style, hide/show specific languages, hide/show Google toolbar, and hide/show Google branding. Add the shortcode to pages, posts, and widgets.
Author: Rob Myrick
Author URI: http://www.studio88design.com/
*/

register_activation_hook( __FILE__, 'glt_activate' );

include( plugin_dir_path( __FILE__ ) . 'glt_activate.php');

include( plugin_dir_path( __FILE__ ) . 'glt_scripts.php');

include( plugin_dir_path( __FILE__ ) . 'glt_widget.php');

include( plugin_dir_path( __FILE__ ) . 'glt_settings_display.php');

include( plugin_dir_path( __FILE__ ) . 'glt_settings_init.php');

include( plugin_dir_path( __FILE__ ) . 'glt_horizontal.php');

include( plugin_dir_path( __FILE__ ) . 'glt_vertical.php');

function load_css() {
    include( plugin_dir_path( __FILE__ ) . 'glt_css.php');
}
add_action('wp_head','load_css');
add_action('admin_head','load_css');

function google_translator_shortcode() {
    if (get_option('googlelanguagetranslator_display')=='Vertical'){
    return googlelanguagetranslator_vertical();
    }

    elseif(get_option('googlelanguagetranslator_display')=='Horizontal'){
    return googlelanguagetranslator_horizontal();
    }
  
}

add_shortcode( 'google-translator', 'google_translator_shortcode');

add_filter('widget_text', 'do_shortcode');

// Functions for frontend display

function googlelanguagetranslator_included_languages() {
  if ( get_option('googlelanguagetranslator_language_option')=='specific') { 
	   $get_language_choices = get_option ('language_display_settings');
	     //print_r($get_language_choices);
	      
	     foreach ($get_language_choices as $key=>$value) {
	           if($value == 1) {
				  $items[] = $key;
	            }
			}
	     $comma_separated = implode(",",array_values($items));
	
	if ( get_option('googlelanguagetranslator_display') == 'Vertical') {
	     $lang = 'includedLanguages:\''.$comma_separated.'\',';
	     return $lang;
	} elseif ( get_option('googlelanguagetranslator_display') == 'Horizontal') {
	     $lang = 'includedLanguages:\''.$comma_separated.'\',';
	     return $lang;
    } 
  }
}

function analytics() {
  if ( get_option('googlelanguagetranslator_analytics') == 1 ) {
	$analytics_id = get_option('googlelanguagetranslator_analytics_id');
	$analytics = 'gaTrack: true, gaId: \''.$analytics_id.'\'';
	return $analytics;
  }
}

?>
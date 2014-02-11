<?php

    function scripts($hook_suffix) {
      global $p;
        if ($p == $hook_suffix) {
          wp_enqueue_script( 'my-admin-script', plugins_url('/admin.js',__FILE__), array('jquery'));
	      wp_enqueue_script( 'my-flag-script', plugins_url('/flags.js',__FILE__), array('jquery'));
	      wp_register_style( 'style.css', plugins_url('css/style.css', __FILE__) );
          wp_enqueue_style( 'style.css' );	
        }
      }

    function flags() {
          wp_enqueue_script( 'flags', plugins_url('/flags.js',__FILE__), array('jquery'));
          wp_register_style( 'style.css', plugins_url('css/style.css', __FILE__) );
          wp_enqueue_style( 'style.css' );	
    }
    add_action('init', 'flags');
  
    function page_layout (){
      global $p;
    
      add_action( 'admin_enqueue_scripts', 'scripts');
  
      $p = add_options_page('Google Language Translator', 'Google Language Translator', 'manage_options', 'google_language_translator', 'page_layout_cb');
    }	
    add_action('admin_menu', 'page_layout');

?>
<?php

    function scripts($hook_suffix) {
      global $p;
        if ($p == $hook_suffix) {
          wp_enqueue_script( 'my-admin-script', plugins_url('/admin.js',__FILE__), array('jquery'));
	      wp_enqueue_script( 'my-flag-script', plugins_url('/flags.js',__FILE__), array('jquery'));
          wp_enqueue_script( 'my-toolbar-script', plugins_url('/toolbar.js',__FILE__), array('jquery'));
		  wp_enqueue_script( 'my-load-toolbar-script', plugins_url('/load-toolbar.js',__FILE__), array('jquery'));
		  wp_register_style( 'toolbar.css', plugins_url('css/toolbar.css', __FILE__) );
		  wp_register_style( 'bootstrap-icons.css', plugins_url('css/bootstrap-icons.css', __FILE__) );
	      wp_register_style( 'style.css', plugins_url('css/style.css', __FILE__) );
          wp_enqueue_style( 'style.css' );	
		  wp_enqueue_style( 'toolbar.css' );
		  wp_enqueue_style( 'bootstrap-icons.css' );
        }
      }

    function flags() {
          wp_enqueue_script( 'flags', plugins_url('/flags.js',__FILE__), array('jquery'));
          wp_enqueue_script( 'my-toolbar-script', plugins_url('/toolbar.js',__FILE__), array('jquery'));
	      wp_enqueue_script( 'my-load-toolbar-script', plugins_url('/load-toolbar.js',__FILE__), array('jquery'));
	      wp_register_style( 'toolbar.css', plugins_url('css/toolbar.css', __FILE__) );
		  wp_register_style( 'bootstrap-icons.css', plugins_url('css/bootstrap-icons.css', __FILE__) );
          wp_register_style( 'style.css', plugins_url('css/style.css', __FILE__) );
          wp_enqueue_style( 'style.css' );	
	      wp_enqueue_style( 'toolbar.css' );
		  wp_enqueue_style( 'bootstrap-icons.css' );
    }
    
    if (!is_admin()) {
      add_action('init', 'flags');
	}
  
    function page_layout (){
      global $p;
    
      add_action( 'admin_enqueue_scripts', 'scripts');
  
      $p = add_options_page('Google Language Translator', 'Google Language Translator', 'manage_options', 'google_language_translator', 'page_layout_cb');
    }	
    add_action('admin_menu', 'page_layout');

?>
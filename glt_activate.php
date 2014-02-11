<?php

    function glt_activate() {
        add_option('googlelanguagetranslator_active', 1); 
        add_option('googlelanguagetranslator_language','en'); 
        add_option('googlelanguagetranslator_language_option','all'); 
        add_option('language_display_settings',array ('en' => 1));
        add_option('googlelanguagetranslator_flags','show_flags');
        add_option('flag_display_settings',array ('flag-en' => 1)); 
        add_option('googlelanguagetranslator_translatebox','yes'); 
        add_option('googlelanguagetranslator_display','Vertical'); 
        add_option('googlelanguagetranslator_toolbar','Yes'); 
        add_option('googlelanguagetranslator_showbranding','Yes'); 
        add_option('googlelanguagetranslator_flags_alignment','flags_left');   
        add_option('googlelanguagetranslator_analytics',1);
        add_option('googlelanguagetranslator_analytics_id','');  
        add_option('googlelanguagetranslator_css','');
        add_option('googlelanguagetranslator_manage_translations',0);
        add_option('googlelanguagetranslator_multilanguage',0);
    } 

?>
<?php
/*
Plugin Name: kosProplu
Plugin URI: https://geniuscourses.com/
Description: First Plugin
Version: 1.0
Author: KOSTASV
Author URI: https://geniuscourses.com/
Licence: GLPv2 or later
Text Domain: kosproplu
*/

if(!defined('ABSPATH')){
    die;
}

class kosproplu {

    static function activation(){
        flush_rewrite_rules();
    }

    static function deactivation(){
        flush_rewrite_rules();
    }
}

if(class_exists('kosproplu')){

    $kosproplu = new kosproplu();

}

register_activation_hook(__FILE__, array($kosproplu, 'activation') );
register_deactivation_hook(__FILE__, array($kosproplu, 'deactivation') );
<?php
/*
Plugin Name: kosProperty
Plugin URI: https://geniuscourses.com/
Description: First Plugin
Version: 1.0
Author: KOSTASV
Author URI: https://geniuscourses.com/
Licence: GLPv2 or later
Text Domain: kosproperty
*/

if(!defined('ABSPATH')){
    die;
}

define('KOSPROPERTY_PATH', plugin_dir_path(__FILE__));

if(!class_exists('kosPropertyCpt')){
    require KOSPROPERTY_PATH . 'inc/cpt.php';
}

class kosproperty {

    static function activation(){
        flush_rewrite_rules();
    }

    static function deactivation(){
        flush_rewrite_rules();
    }
}

if(class_exists('kosproperty')){

    $kosproperty = new kosproperty();
}

register_activation_hook(__FILE__, array($kosproperty, 'activation') );
register_deactivation_hook(__FILE__, array($kosproperty, 'deactivation') );
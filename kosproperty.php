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
Domain Path: /lang
*/

if(!defined('ABSPATH')){
    die;
}

define('KOSPROPERTY_PATH', plugin_dir_path(__FILE__));

if(!class_exists('kosPropertyCpt')){
    require KOSPROPERTY_PATH . 'inc/class-kospropertycpt.php';
}

if(!class_exists('Gamajo_Template_Loader')){
    require KOSPROPERTY_PATH . 'inc/class-gamajo-template-loader.php';
}

if(!class_exists('kosProperty_Template_Loader')){
    require KOSPROPERTY_PATH . 'inc/class-kosproperty-template-loader.php';
}

class kosProperty {

    function register(){
        add_action('admin_enqueue_scripts',[$this, 'enqueue_admin']);
        add_action('wp_enqueue_scripts',[$this, 'enqueue_front']);
        
        add_action('plugins_loaded',[$this, 'load_text_domain']);
    }

    function load_text_domain(){
        load_plugin_textdomain('kosproperty', false, dirname(plugin_basename(__FILE__)).'/lang');
    }

    public function enqueue_admin(){
        wp_enqueue_style('kosproperty_style_admin', plugins_url('/assets/css/admin/style.css', __FILE__));
        wp_enqueue_script('kosproperty_script_admin', plugins_url('/assets/js/admin/scripts.js', __FILE__), array('jquery'),'1.0',true);
    }

    public function enqueue_front(){
        wp_enqueue_style('kosproperty_style', plugins_url('/assets/css/front/style.css', __FILE__));
        wp_enqueue_script('kosproperty_script', plugins_url('/assets/js/front/scripts.js', __FILE__), array('jquery'),'1.0',true);
    }

    static function activation(){
        flush_rewrite_rules();
    }

    static function deactivation(){
        flush_rewrite_rules();
    }
}

if(class_exists('kosProperty')){

    $kosproperty = new kosProperty();
    $kosproperty->register();
}

register_activation_hook(__FILE__, array($kosproperty, 'activation') );
register_deactivation_hook(__FILE__, array($kosproperty, 'deactivation') );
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

class kosproperty {

    public function register(){
        add_action('init', [$this, 'custom_post_type']);
    }

    public function custom_post_type(){
        register_post_type('property',
        array(
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'properties'),
            'label' => 'Property',
            'supports' => array('title', 'editor', 'thumbnail')
        ));
        register_post_type('agent',
        array(
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'agents'),
            'label' => 'Agents',
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' =>true
        ));
    }

    static function activation(){
        flush_rewrite_rules();
    }

    static function deactivation(){
        flush_rewrite_rules();
    }
}

if(class_exists('kosproperty')){

    $kosproperty = new kosproperty();
    $kosproperty->register();

}

register_activation_hook(__FILE__, array($kosproperty, 'activation') );
register_deactivation_hook(__FILE__, array($kosproperty, 'deactivation') );
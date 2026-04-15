<?php

if(!class_exists('kosPropertyCpt')){

    class kosPropertyCpt{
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

            $labels = array(
            'name'              => esc_html_x( 'Locations', 'taxonomy general name', 'kosproperty' ),
            'singular_name'     => esc_html_x( 'Location', 'taxonomy singular name', 'kosproperty' ),
            'search_items'      => esc_html__( 'Search Locations', 'kosproperty' ),
            'all_items'         => esc_html__( 'All Locations', 'kosproperty' ),
            'parent_item'       => esc_html__( 'Parent Location', 'kosproperty' ),
            'parent_item_colon' => esc_html__( 'Parent Location:', 'kosproperty' ),
            'edit_item'         => esc_html__( 'Edit Location', 'kosproperty' ),
            'update_item'       => esc_html__( 'Update Location', 'kosproperty' ),
            'add_new_item'      => esc_html__( 'Add New Location', 'kosproperty' ),
            'new_item_name'     => esc_html__( 'New Location Name', 'kosproperty' ),
            'menu_name'         => esc_html__( 'Location', 'kosproperty' ),
        );

            $args = array(
                'hierarchical' => true,
                'show_ui'=>true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'properties/location'),
                'labels' => $labels,
            );

            register_taxonomy('location','property',$args);
            
            unset($args);
            unset($labels);

            $labels = array(
            'name'              => esc_html_x( 'Types', 'taxonomy general name', 'kosproperty' ),
            'singular_name'     => esc_html_x( 'Type', 'taxonomy singular name', 'kosproperty' ),
            'search_items'      => esc_html__( 'Search Types', 'kosproperty' ),
            'all_items'         => esc_html__( 'All Types', 'kosproperty' ),
            'parent_item'       => esc_html__( 'Parent Type', 'kosproperty' ),
            'parent_item_colon' => esc_html__( 'Parent Type:', 'kosproperty' ),
            'edit_item'         => esc_html__( 'Edit Type', 'kosproperty' ),
            'update_item'       => esc_html__( 'Update Type', 'kosproperty' ),
            'add_new_item'      => esc_html__( 'Add New Type', 'kosproperty' ),
            'new_item_name'     => esc_html__( 'New Type Name', 'kosproperty' ),
            'menu_name'         => esc_html__( 'Type', 'kosproperty' ),
        );

            $args = array(
                'hierarchical' => true,
                'show_ui'=>true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'properties/type'),
                'labels' => $labels,
            );

            register_taxonomy('property-type','property',$args);
        }

    }
}
if(class_exists('kosPropertyCpt')){

    $kosPropertyCpt = new kosPropertyCpt();
    $kosPropertyCpt -> register();
}
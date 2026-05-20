<?php
get_header(); ?>

<?php $kosProperty_Template->get_template_part('partials/filter'); ?>

<div class="wrapper archive_property">
    <?php 



    if(!empty($_POST['submit'])){
        
        $args = array(
            'post_type'=>'property',
            'posts_per_page' => -1,
            'meta_query' => array('relation'=>'AND'),
            'tax_query' => array('relation'=>'AND'),
        );

        if(isset($_POST['kosproperty_type']) && $_POST['kosproperty_type'] !=''){
            array_push($args['meta_query'],array(
                'key' => 'kosproperty_type',
                'value' => esc_attr($_POST['kosproperty_type']),
            ));
        }

        if(isset($_POST['kosproperty_price']) && $_POST['kosproperty_price'] !=''){
            array_push($args['meta_query'],array(
                'key' => 'kosproperty_price',
                'value' => esc_attr($_POST['kosproperty_price']),
                'type' => 'numeric',
                'compare' => '<=',
            ));
        }

        if(isset($_POST['kosproperty_agent']) && $_POST['kosproperty_agent'] !=''){
            array_push($args['meta_query'],array(
                'key' => 'kosproperty_agent',
                'value' => esc_attr($_POST['kosproperty_agent']),
            ));
        }

        if(isset($_POST['kosproperty_property-type']) && $_POST['kosproperty_property-type'] != ''){
            array_push($args['tax_query'],array(
                'taxonomy' => 'property-type',
                'terms' => $_POST['kosproperty_property-type'],
            ));
        }

        if(isset($_POST['kosproperty_location']) && $_POST['kosproperty_location'] != ''){
            array_push($args['tax_query'],array(
                'taxonomy' => 'location',
                'terms' => $_POST['kosproperty_location'],
            ));
        }

        $properties = new WP_Query($args);

        if ( $properties->have_posts() ) {

            // Load posts loop.
            while ( $properties->have_posts() ) {
                $properties->the_post(); 
            
                $kosProperty_Template->get_template_part('partials/content');
            
            }
        } else {
            echo '<p>'.esc_html__('No Properties','kosproperty').'</p>';
        }

    } else {

        if ( have_posts() ) {

            // Load posts loop.
            while ( have_posts() ) {
                the_post(); 
            
                $kosProperty_Template->get_template_part('partials/content');
            
            }
        
        //Pagination
        posts_nav_link();

        
        } else {
            echo '<p>'.esc_html__('No Properties','kosproperty').'</p>';
        }
    }
    ?>
</div>

<?php
get_footer();
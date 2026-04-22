<?php
get_header(); ?>

<div class="wrapper archive_property">
    <?php

    if(have_posts()){
        
        while(have_posts()){
            the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php if(get_the_post_thumbnail(get_the_ID(), 'large')) {
                    get_the_post_thumbnail(get_the_ID(), 'large');
                } ?>
                <h2><?php the_title(); ?></h2>
                <div class="description"><?php the_excerpt(); ?></div>
                <div class="property_info">
                    <span class="location"><?php esc_html_e('Location:', 'kosproperty'); 
                    $locations = get_the_terms(get_the_ID(), 'location');

                    foreach($locations as $location){
                        echo $location->name;
                    }

                    ?> </span>
                    <span class="type"><?php esc_html_e('Type:', 'kosproperty'); 
                    $types = get_the_terms(get_the_ID(), 'property-type');

                    foreach($types as $type){
                        echo " ".esc_html($type->name);
                    }
                    
                    ?> </span>
                    <span class="price"><?php esc_html_e('Price:', 'kosproperty'); echo ' '.get_post_meta(get_the_ID(), 'kosproperty_price',true); ?> </span>
                    <span class="offer"><?php esc_html_e('Offer:', 'kosproperty'); echo ' '.get_post_meta(get_the_ID(), 'kosproperty_offer',true); ?> </span>
                    <span class="agent"><?php esc_html_e('Agent:', 'kosproperty'); 
                    $agent_id = get_post_meta(get_the_ID(), 'kosproperty_agent', true);
                    $agent = get_post($agent_id);
                    
                    echo " ".esc_html($agent->post_title);
                    ?> </span>
                </div>
            </article>
        <?php }

    //Pagination
    posts_nav_link();

    } else {
        echo '<p>'.esc_html__('No Properties', 'kosproperty').'</p>';
    }
    ?>
</div>

<?php
get_footer();
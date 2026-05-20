<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if(get_the_post_thumbnail(get_the_ID(),'large')) {
        echo get_the_post_thumbnail(get_the_ID(),'large');
    } ?>
    <h2><?php the_title(); ?></h2>
    <div class="description"><?php the_excerpt(); ?></div>
    <div class="property_info">
        <?php
        $locations = get_the_terms(get_the_ID(),'location');

        if(!empty($locations)){
             ?>
            <span class="location"><?php esc_html_e('Location:','kosproperty'); 
        
            foreach($locations as $location){
                echo " ".$location->name;
            } ?>
            </span>
        <?php } ?> 
        <span class="type"><?php esc_html_e('Type:','kosproperty'); 
        $types = get_the_terms(get_the_ID(),'property-type');

        foreach($types as $type){
            echo " ".esc_html($type->name);
        }
        ?> </span>
        <span class="price"><?php esc_html_e('Price:','kosproperty'); echo ' '.esc_html(get_post_meta(get_the_ID(),'kosproperty_price', true));?> </span>
        <span class="offer"><?php esc_html_e('Offer:','kosproperty'); echo ' '.esc_html(get_post_meta(get_the_ID(),'kosproperty_type', true));?> </span>
        <span class="agent"><?php esc_html_e('Agent:','kosproperty'); 
        
        $agent_id = get_post_meta(get_the_ID(),'kosproperty_agent', true);
        $agent = get_post($agent_id);

        echo " ".esc_html($agent->post_title);
        ?> </span>
    </div>
    <a href="<?php the_permalink(); ?>">Open This Property</a><br>
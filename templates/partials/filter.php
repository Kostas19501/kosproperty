<div class="wrapper filter_form">
    <?php $kosProperty = new kosProperty(); ?>

    <?php $options = get_option('kosproperty_settings_options');
    
    if(isset($options['filter_title'])){ echo esc_html($options['filter_title']); }
    
    ?>

    <form method="post" action="<?php get_post_type_archive_link('property'); ?>">
        <select name="kosproperty_location">
            <option value="">Select Location</option>
            <?php echo $kosProperty->get_terms_hierarchical('location', $_POST['kosproperty_location']); ?>
        </select>

        <select name="kosproperty_property-type">
            <option value="">Select Type</option>
            <?php echo $kosProperty->get_terms_hierarchical('property-type', $_POST['kosproperty_property-type']); ?>
        </select>

        <input type="text" placeholder="Maximum Price" name="kosproperty_price" value="<?php  if(isset($_POST['kosproperty_price'])){echo esc_attr($_POST['kosproperty_price']);} ?>" />
        <select name="kosproperty_type">
            <option value="">Select Offer</option>
            <option value="sale" <?php  if(isset($_POST['kosproperty_type']) and $_POST['kosproperty_type'] == 'sale') { echo 'selected'; } ?>>For Sale</option>
            <option value="rent" <?php  if(isset($_POST['kosproperty_type']) and $_POST['kosproperty_type'] == 'rent') { echo 'selected'; } ?>>For Rent</option>
            <option value="sold" <?php  if(isset($_POST['kosproperty_type']) and $_POST['kosproperty_type'] == 'sold') { echo 'selected'; } ?>>Sold</option>
        </select>
        <select name="kosproperty_agent">
            <option value="">Select Agent</option>
            <?php
            $agents = get_posts(array('post_type'=>'agent','numberposts'=>-1));

            $selected = '';
            if(isset($_POST['kosproperty_agent'])){
                $agent_id = $_POST['kosproperty_agent'];
            }

            foreach($agents as $agent){
                echo '<option value="'.$agent->ID.'" '.selected($agent->ID, $agent_id,false).' >'.$agent->post_title.'</option>';
            }
            ?>
        </select>
        <input type="submit" name="submit" value="Filter" />
    </form>
</div>
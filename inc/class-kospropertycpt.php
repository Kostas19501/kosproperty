<?php
if(!class_exists('kosPropertyCpt')){

    class kosPropertyCpt{

        public function register(){
            add_action('init',[$this,'custom_post_type']);

            add_action('add_meta_boxes',[$this,'add_meta_box_property']);
            add_action('save_post',[$this,'save_matabox'],10,2);

            add_action('manage_property_posts_columns', [$this,'custom_colums_for_property']);
            add_action('manage_property_posts_custom_column', [$this,'custom_property_columns_data'],10,2);
            add_filter('manage_edit-property_sortable_columns', [$this,'custom_property_columns_sort']);
            add_action('pre_get_posts',[$this,'custom_property_order']);
        
        }

        public function add_meta_box_property(){
            add_meta_box(
                'kosproperty_settings',
                'Property Settings',
                [$this, 'metabox_property_html'],
                'property',
                'normal',
                'default'
            );
        }

        public function save_matabox($post_id,$post){

            if(!isset($_POST['_kosproperty']) || !wp_verify_nonce($_POST['_kosproperty'], 'kospropertyfields')){
                return $post_id;
            }

            if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE){
                return $post_id;
            }

            if($post->post_type != 'property'){
                return $post_id;
            }

            $post_type = get_post_type_object($post->post_type);
            if(!current_user_can($post_type->cap->edit_post,$post_id)){
                return $post_id;
            }
            
            if(is_null($_POST['kosproperty_price'])){
                delete_post_meta($post_id,'kosproperty_price');
            } else {
                update_post_meta($post_id,'kosproperty_price', sanitize_text_field(intval($_POST['kosproperty_price'])));
            }

            if(is_null($_POST['kosproperty_period'])){
                delete_post_meta($post_id,'kosproperty_period');
            } else {
                update_post_meta($post_id,'kosproperty_period', sanitize_text_field($_POST['kosproperty_period']));
            }

            if(is_null($_POST['kosproperty_type'])){
                delete_post_meta($post_id,'kosproperty_type');
            } else {
                update_post_meta($post_id,'kosproperty_type', sanitize_text_field($_POST['kosproperty_type']));
            }

            if(is_null($_POST['kosproperty_agent'])){
                delete_post_meta($post_id,'kosproperty_agent');
            } else {
                update_post_meta($post_id,'kosproperty_agent', sanitize_text_field($_POST['kosproperty_agent']));
            }

            return $post_id;
        }

        public function metabox_property_html($post){
            $price = get_post_meta($post->ID, 'kosproperty_price', true);
            $period = get_post_meta($post->ID, 'kosproperty_period', true);
            $type = get_post_meta($post->ID, 'kosproperty_type', true);
            $agent_meta = get_post_meta($post->ID, 'kosproperty_agent', true);

            wp_nonce_field('kospropertyfields','_kosproperty');

            echo '
            <p>
                <label for="kosproperty_price">'.esc_html__('Price','kosproperty').'</label>
                <input type="number" id="kosproperty_price" name="kosproperty_price" value="'.esc_attr($price).'">
            </p>

            <p>
                <label for="kosproperty_period">'.esc_html__('Period','kosproperty').'</label>
                <input type="text" id="kosproperty_period" name="kosproperty_period" value="'.esc_attr($period).'">
            </p>

            <p>
                <label for="kosproperty_type">'.esc_html__('Type','kosproperty').'</label>
                <select id="kosproperty_type" name="kosproperty_type">
                    <option value="">Select Type</option>
                    <option value="sale" '.selected('sale',$type,false).'>'.esc_html__('For Sale','kosproperty').'</option>
                    <option value="rent" '.selected('rent',$type,false).'>'.esc_html__('For Rent','kosproperty').'</option>
                    <option value="sold" '.selected('sold',$type,false).'>'.esc_html__('Sold','kosproperty').'</option>
                </select>
            </p>
            ';

            $agents = get_posts(array('post_type'=>'agent','numberposts'=>-1));
            
            if($agents){
                echo '<p>
                <label for="kosproperty_agent">'.esc_html__('Agents','kosproperty').'</label>
                <select id="kosproperty_agent" name="kosproperty_agent">
                    <option value="">'.esc_html__('Select Agent','kosproperty').'</option>';

                foreach($agents as $agent){ ?>
                    <option value="<?php echo esc_html($agent->ID); ?>" <?php if($agent->ID == $agent_meta){echo 'selected'; } ?>><?php echo esc_html($agent->post_title) ?></option>
                <?php }

                echo '</select>
                </p>';
            }
        }

        public function custom_post_type(){

            register_post_type('property',
            array(
                'public' => true,
                'has_archive' => true,
                'rewrite' => ['slug'=>'properties'],
                'label' => esc_html__('Property','kosproperty'),
                'supports' => array('title','editor','thumbnail'),
            ));
            register_post_type('agent',
            array(
                'public' => true,
                'has_archive' => true,
                'rewrite' => ['slug'=>'agents'],
                'label' => esc_html__('Agents','kosproperty'),
                'supports' => array('title','editor','thumbnail'),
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
                'show_ui' => true,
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
                'all_items'         => esc_html__( 'All Typens', 'kosproperty' ),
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
                'show_ui' => true,
                'show_admin_column' => true,
                'query_var' => true,
                'rewrite' => array('slug'=>'properties/type'),
                'labels' => $labels,
            );

            register_taxonomy('property-type','property',$args);
        }

        public function custom_colums_for_property($columns){

            $title = $columns['title'];
            $date = $columns['date'];
            $location = $columns['taxonomy-location'];
            $type = $columns['taxonomy-property-type'];


            $columns['title'] = $title;
            $columns['date'] = $date;
            $columns['taxonomy-location'] = $location;
            $columns['taxonomy-property-type'] = $type;
            $columns['price'] = esc_html__('Price','kosproperty');
            $columns['offer'] = esc_html__('Offer','kosproperty');
            $columns['agent'] = esc_html__('Agent','kosproperty');


            return $columns;
    
        }

        public function custom_property_columns_data($column,$post_id){

            $price = get_post_meta($post_id,'kosproperty_price',true);
            $offer = get_post_meta($post_id,'kosproperty_type',true);
            $agent_id = get_post_meta($post_id,'kosproperty_agent',true);
            if($agent_id){
                $agent = get_the_title($agent_id);
            } else {
                $agent = 'No Agent';
            }
            

            switch($column){
                case 'price':
                    echo esc_html($price);
                    break;
                case 'offer':
                    echo $offer;
                    break;
                case 'agent':
                    echo $agent;
                    break;
            }

        }

        public function custom_property_columns_sort($columns){

            $columns['price'] = 'price';
            $columns['offer'] = 'offer';
            //$columns['agent'] = 'agent';

            return $columns;

        }

        public function custom_property_order($query){

            if(!is_admin()){
                return;
            }
            $orderby = $query->get('orderby');

            if('price' ==  $orderby){
                $query->set('meta_key','kosproperty_price');
                $query->set('orderby','meta_value_num');
            }
            if('offer' ==  $orderby){
                $query->set('meta_key','kosproperty_type');
                $query->set('orderby','meta_value');
            }
        }

    }
}
if(class_exists('kosPropertyCpt')){
    $kosPropertyCpt = new kosPropertyCpt();
    $kosPropertyCpt->register();
}
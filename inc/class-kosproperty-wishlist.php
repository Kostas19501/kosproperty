<?php 

class kosPropoerty_Wishlist {

    function register(){
        add_action('wp_ajax_kosproperty_add_wishlist',[$this,'kosproperty_add_wishlist']);
        add_action('wp_ajax_kosproperty_remove_wishlist',[$this,'kosproperty_remove_wishlist']);
    }

    public function kosproperty_add_wishlist(){

        //kos_user_id
        //kos_property_id

        if(isset($_POST['kos_property_id']) && isset($_POST['kos_user_id'])){
            $property_id = intval($_POST['kos_property_id']);
            $user_id = intval($_POST['kos_user_id']);

            if($property_id > 0 && $user_id > 0) {
                if(add_user_meta($user_id, 'kosproperty_wishlist_properties', $property_id)){
                     esc_html_e('Succeesful ladded to wishlist','kosproperty');
                } else {
                    esc_html_e('Failed','kosproperty');
                }
            }

        }

        wp_die();
    }


    public function kosproperty_remove_wishlist(){

        if(isset($_POST['kos_property_id']) && isset($_POST['kos_user_id'])){
            $property_id = intval($_POST['kos_property_id']);
            $user_id = intval($_POST['kos_user_id']);

            if($property_id > 0 && $user_id > 0) {
                if(delete_user_meta($user_id, 'kosproperty_wishlist_properties', $property_id)){
                     echo 3; //Success
                } else {
                    echo 2; //Failed
                }
            } else {
                echo 1; //Bad
            }

        } else {
            echo 1; //Bad
        }

        wp_die();
    }

    public function kosproperty_in_wishlist($user_id, $property_id){
        global $wpdb;
        $result = $wpdb->get_results("SELECT * FROM $wpdb->usermeta WHERE meta_key='kosproperty_wishlist_properties' AND meta_value=".$property_id." AND user_id=".$user_id);
        if(isset($result[0]->meta_value) && $result[0]->meta_value == $property_id){
            return true;
        } else {
            return false;
        }
    }
}
$kosPropoerty_Wishlist = new kosPropoerty_Wishlist();
$kosPropoerty_Wishlist->register();
<?php

class kosProperty_Template_Loader extends Gamajo_Template_Loader {

    protected $filter_prefix = 'kosproperty';

    protected $theme_template_directory = 'kosproperty';

    protected $plugin_directory = KOSPROPERTY_PATH;

    protected $plugin_template_director = 'templates';

    public $templates;

    public function register(){
        add_filter('template_include', [$this,'kosproperties_templates']);

        $this->templates = array(
            'tpl/template-addproperty.php' => 'Add Property',
            // 'tpl/template-listproperty.php' => 'List Personal Properties',
            // 'tpl/template-wishlist.php' => 'Template Wishlist',
        );
        add_filter('theme_page_templates',[$this,'custom_template']);
        add_filter('template_include', [$this,'load_template']);
    }

    public function load_template($template){

        global $post;

        $template_name = get_post_meta($post->ID,'_wp_page_template',true);

        
        if($template_name && $this->templates[$template_name] ) {
            $file = KOSPROPERTY_PATH . $template_name;
            if(file_exists($file)){
                return $file;
            }
        }
        

        return $template;
    }

    public function custom_template($templates){

        $templates = array_merge($templates,  $this->templates);

        return $templates;

    }
    public function kosproperties_templates($template){

        if(is_post_type_archive('property')){
            $theme_files = ['archive-property.php','kosproperty/archive-property.php'];
            $exist = locate_template($theme_files, false);
            if($exist != ''){
                return $exist;
            } else {
                return plugin_dir_path(__DIR__).'templates/archive-property.php';
            }
        } elseif(is_post_type_archive('agent')){
            $theme_files = ['archive-agent.php','kosproperty/archive-agent.php'];
            $exist = locate_template($theme_files, false);
            if($exist != ''){
                return $exist;
            } else {
                return plugin_dir_path(__DIR__).'templates/archive-agent.php';
            }
        } elseif(is_singular('property')){
            $theme_files = ['single-property.php','kosproperty/single-property.php'];
            $exist = locate_template($theme_files, false);
            if($exist != ''){
                return $exist;
            } else {
                return plugin_dir_path(__DIR__).'templates/single-property.php';
            }
        } elseif(is_singular('agent')){
            $theme_files = ['single-agent.php','kosproperty/single-agent.php'];
            $exist = locate_template($theme_files, false);
            if($exist != ''){
                return $exist;
            } else {
                return plugin_dir_path(__DIR__).'templates/single-agent.php';
            }
        }

        return $template;
    }
}

$kosProperty_Template = new kosProperty_Template_Loader();
$kosProperty_Template->register();
<?php defined( 'ABSPATH' ) or die( 'You have no right to access this file' );
/**
Plugin Name: Spot
Description: Cool plugin for add new spots into your website
Author: MrFail
License: GPLv2 or later
version: 1.0
Text Domain: Spot
*/

class SpotPlugin
{
    private $name = 'Spot';
	private $slug = 'spot';
    private $css = '/assets/css/style.css';
    private $js = '/assets/js/scripts.js';

    /**
    * init plugin, add all actions here.
    */
    public function __construct()
    {
        add_action('init', array($this,'registerCustomPost') );
        add_action( 'add_meta_boxes', array($this,'registerMetaboxes') );
        add_action( 'save_post', array( $this, 'saveMetaboxesData') );
        add_action( 'admin_enqueue_scripts', array( $this, 'registerAssets' ) );

        

            // Example of register route
            // TODO: Create 2 classes for this shit , first for register all routes and second class will be callback
            // dunno how to do that, i have some idea ,but i need to check for see if it's ok or not ...
            // https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/
        // add_action( 'rest_api_init', function () {
        //         register_rest_route( 'myroutes', '/menu', array(
        //         'methods' => 'GET',
        //         'callback' => 'get_menu',
        //     ) );
        // } );
        register_uninstall_hook(__FILE__, 'SpotPlugin::uninstallPlugin');
    }

    /**
    * Static method for unistall plugin.
    */
    public static function uninstallPlugin()
    {
        if( self::userAccess() && self::adminReffer() ) {
            // TODO: Delete all posts type 'spot'
        }
    }

    /**
    * Method for check current user access lvl.
    *
    * @return bool.
    */
    public static function userAccess()
    {
        return ( current_user_can( 'activate_plugins' ) ) ? true : false;
    }

    /**
    * Method for check request reffer.
    *
    * @return bool return bool or break script execution.
    */
    public static function adminReffer()
    {       
        $plugin = isset( $_REQUEST['plugin'] ) ? $_REQUEST['plugin'] : '';
        check_admin_referer( "bulk-plugins" );

        return true;
    }

    /**
    * Method for register custom post.
    *
    * @param WP_Post $post Current post object.
    */
    public function registerCustomPost()
    {
    	$labels =  array(
			'name'               => 'Spots',
			'singular_name'      => 'Spot',
            'add_new'            => _x( 'Add New', 'Spot', 'Spot' ),
            'add_new_item'       => _x( 'Add New Spot', 'Spot' ),
		);

        $arguments =  array(
            'label'       => "Spot",
            'labels'      => $labels,
            'description' => '',
            'public'      => true,
            'has_archive' => true,
            'publicly_queryable'  => false,
            'exclude_from_search' => true,
            'menu_position'       => 5,
            'menu_icon'           => 'dashicons-location', 
            'supports'            => array('title','editor','thumbnail'),
            'taxonomies'          => array('category'),
            'rewrite'             => array( 'slug' => 'book' ),
        );

		register_post_type( $this->slug, $arguments);
    }

    /**
    * Register meta boxes content.
    */
    public function registerMetaboxes() 
    {
        add_meta_box( 'address', _x( 'Address', 'Spot' ), array( $this, 'addressView'), $this->slug );
        add_meta_box( 'gallery', _x( 'Images', 'Spot' ), array( $this, 'galleryView'), $this->slug );
    }

    /**
    * Save meta box content.
    *
    * @param int $post_id Post ID
    */
    public function saveMetaboxesData( $post_id ) 
    {
        global $post;

        if( is_null($post) || $post->post_type != $this->slug ) {
            return;
        }

        update_post_meta( $post_id, 'gallery', $_POST['gallery']);
        update_post_meta( $post_id, 'web_address', $_POST['web_address']);
        update_post_meta( $post_id, 'phone', $_POST['phone']);
        update_post_meta( $post_id, 'email', $_POST['email']);
        update_post_meta( $post_id, 'address', $_POST['address']);
        update_post_meta( $post_id, 'latitude', $_POST['latitude']);
        update_post_meta( $post_id, 'longitude', $_POST['longitude']);
    }

    /**
    * Register assets for this plugin.
    */
    public function registerAssets() 
    {
        wp_enqueue_media();
        wp_enqueue_script('media-upload');
        wp_enqueue_style( $this->slug . '-css', plugin_dir_url( __FILE__ ) . $this->css );
        wp_enqueue_script( $this->slug . '-js', plugin_dir_url( __FILE__ ) . $this->js );
    }

    /**
    * Meta box display callback.
    *
    * @param WP_Post $post Current post object.
    */
    public function addressView( $post ) 
    {
        // wp_nonce_field();
        $web_address = get_post_meta( $post->ID, 'web_address', true );
        $phone = get_post_meta( $post->ID, 'phone', true );
        $email = get_post_meta( $post->ID, 'email', true );

        $address = get_post_meta( $post->ID, 'address', true );
        $latitude = get_post_meta( $post->ID, 'latitude', true );
        $longitude = get_post_meta( $post->ID, 'longitude', true );

        include __DIR__ . '/metaboxes/views/address.php';
    }

    /**
    * Meta box display callback.
    *
    * @param WP_Post $post Current post object.
    */
    public function galleryView( $post )
    {
        $mediaURL = esc_url( get_upload_iframe_src( 'image', $post->ID ) );
        $gallery = get_post_meta( $post->ID, 'gallery', true );

        if( $gallery ) {
            $IDs = explode(',', $gallery);

            $images = array();

            foreach ($IDs as $id ) {
                $thumbnail = wp_get_attachment_image_src( $id, 'thumbnail' );

                $images[] = (object)array(
                    'id' => $id,
                    'url' => $thumbnail[0]
                );
            }
        }
        
        include __DIR__ . '/metaboxes/views/gallery.php';
    }

    /**
    * Debug method.
    *
    * @param array|string|int|object $data data for debug.
    * @param bool $die stop execution of script.    
    */
    private function debug( $data, $die = FALSE )
    {
        echo "<pre>";
        print_r($data);
        echo "</pre>";

        if( $die )
            die();
    }
}

new SpotPlugin();
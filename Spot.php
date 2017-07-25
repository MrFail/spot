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

        register_uninstall_hook(__FILE__, 'SpotPlugin::uninstallPlugin');
    }

    public static function uninstallPlugin()
    {
        if( self::userAccess() && self::adminReffer() ) {
            // Delete all posts type 'spot'
        }
    }

    public static function userAccess()
    {
        return ( current_user_can( 'activate_plugins' ) ) ? true : false;
    }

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
        add_meta_box( 'spot-address', _x( 'Address', 'Spot' ), array( $this, 'addressView'), $this->slug );
        add_meta_box( 'spot-gallery', _x( 'Images', 'Spot' ), array( $this, 'galleryView'), $this->slug );
    }

    /**
    * Save meta box content.
    *
    * @param int $post_id Post ID
    */
    public function saveMetaboxesData( $post_id ) 
    {
        // Save logic goes here. Don't forget to include nonce checks!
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
        wp_nonce_field();

        include __DIR__ . '/metaboxes/views/address.php';
    }

    /**
    * Meta box display callback.
    *
    * @param WP_Post $post Current post object.
    */
    public function galleryView( $post )
    {
        wp_nonce_field();

        $uploadLink = esc_url( get_upload_iframe_src( 'image', $post->ID ) );
        $imageID = get_post_meta( $post->ID, '_your_img_id', true );
        $images = wp_get_attachment_image_src( $imageID, 'full' );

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
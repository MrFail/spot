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
    private $taxonomy = 'spot_category';
    private $css = '/assets/css/style.css';
    private $js = '/assets/js/scripts.js';
    private $metaboxes = array(
        'gallery',
        'web_address',
        'phone',
        'email',
        'address',
        'latitude',
        'longitude'
    );

    /**
    * init plugin, add all actions here.
    */
    public function __construct()
    {
        spl_autoload_register( array( $this, 'autoloader') );
        add_action('init', array($this,'registerCustomPost') );
        add_action( 'add_meta_boxes', array($this,'registerMetaboxes') );
        add_action( 'save_post', array( $this, 'saveMetaboxesData') );
        add_action( 'admin_enqueue_scripts', array( $this, 'registerAssets' ) );
        add_action( 'rest_api_init', array( $this, 'registerRoutes' ) );
        add_action( 'init', array( $this, 'registerCustomTaxonomy'), 0 );

        // add_action('create_' . $this->taxonomy,  array( $this, 'addCategory'), 10, 2);
        add_action( $this->taxonomy . "_add_form_fields",  array( $this, 'featureMetabox'), 10, 2 );
        add_action( $this->taxonomy . "_edit_form_fields", array( $this, 'featureMetabox'), 10, 2);
        add_action( "edit_" . $this->taxonomy,  array( $this, 'saveFeatureImage'), 10, 2 );

        register_uninstall_hook(__FILE__, 'SpotPlugin::uninstallPlugin');
    }

    /**
    * Autoloader for all classes in plugin
    */
    public static function autoloader( $class_name )
    {
        include 'inc/' . $class_name . '.php';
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
            // 'taxonomies'          => array('category'),
            'rewrite'             => array( 'slug' => 'book' ),
        );

		register_post_type( $this->slug, $arguments);
    }

    public function registerCustomTaxonomy() 
    {
        $labels = array(
            'name'              => _x( 'Categories', 'taxonomy general name' ),
            'singular_name'     => _x( 'Category', 'taxonomy singular name' ),
            'search_items'      => __( 'Search Categories' ),
            'all_items'         => __( 'All Categories' ),
            'parent_item'       => __( 'Parent Category' ),
            'parent_item_colon' => __( 'Parent Category:' ),
            'edit_item'         => __( 'Edit Category' ),
            'update_item'       => __( 'Update Category' ),
            'add_new_item'      => __( 'Add New Category' ),
            'new_item_name'     => __( 'New Category Name' ),
            'menu_name'         => __( 'Categories' ),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'categories' ),
        );

        register_taxonomy( $this->taxonomy, array( 'spot' ), $args );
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

        foreach ($this->metaboxes as $value) {
            if( isset($_POST[$value]) ) {
                update_post_meta( $post_id, $value, $_POST[$value]);
            }
        }
    }

    public function addCategory ($term_id, $taxonomy_term_id)
    {
        // wp_insert_term( 'feature_image', $this->taxonomy, $_POST['feature_image'] );
    }

    /**
    * Save meta box content.
    *
    * @param int $term_id Taxonomy ID
    */
    public function saveFeatureImage( $id )
    {
        echo "<pre>";
        print_r($_POST);
        echo "</pre>";
        // die();
        // update_post_meta( $term_id, 'image', $_POST['image']);


        update_option( $this->taxonomy . "_$id", array('image' => $_POST['feature_image']) );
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
        $data = array();

        foreach( $this->metaboxes as $value ) {
            $data[$value] = get_post_meta( $post->ID, $value, true );
        }

        extract($data);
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
    * Meta box display callback.
    *
    * @param WP_Taxonomy $taxonomy Current taxonomy object.
    */
    public function featureMetabox( $taxonomy )
    {
        $mediaURL = esc_url( get_upload_iframe_src( 'image', $taxonomy->ID ) );
        $meta = get_option( $this->taxonomy . "_" . $taxonomy->term_id );

        $id = $meta['image'];

        if( $id ) {
            $thumbnail = wp_get_attachment_image_src( $id, 'thumbnail' );

            $image = (object)array(
                'id' => $id,
                'url' => $thumbnail[0]
            );
        } 

        include __DIR__ . '/metaboxes/views/feature_image.php';
    }

    /**
     * Method for register all REST Routes
     */
    public function registerRoutes() {
        // add routes here
        $handler = new Handler();
        $routes = new Routes();

        // $args = array( 'page' => array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
        $routes->get("spots/page/(?P<page>\d+)",/* $args, */array($handler, 'getAllSpots') );

        // $args = array( 'id' => array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
        $routes->get("spot/(?P<id>\d+)", /*$args, */array( $handler, 'getSpotById') );

        // $args = array( 'id' => array( 'default' => 1, 'sanitize_callback' => 'absint' ) );
        $routes->get("spot/categories", /*$args,*/ array( $handler, 'getCategories'));
    }
}

new SpotPlugin();
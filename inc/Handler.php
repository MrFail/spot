<?php

/**
* 
*/
class Handler
{
	private $wpdb;
	private $post_type = 'spot';
	private $taxonomy = 'spot_category';

	public function __construct()
	{
		global $wpdb;

		$this->wpdb = $wpdb;
	}
	private function reOrderMeta( $meta )
	{
		$arrayMeta = array('gallery','web_address','phone,email','address','latitude','longitude');

		$return = array();

		foreach ( $arrayMeta as $value ) {
			$return[$value] = $meta[$value][0];
		}

		return $return;
	}
	public function getAllSpots( $request )
	{
		$page = $request['page'] ? $request['page'] : 1;
		$perPage = $request['per_page'] ? $request['per_page'] : 10;
		// TODO: add what conditions u need
		// post_per_page
		// order_by

		$args = array(
			'posts_per_page' => $perPage,
			'post_type'      => $this->post_type,
			'paged'          => $page,
			'post_status'    => 'publish'
		);

		$spots = get_posts( $args );

		return array( 'page' => $page, 'per_page' => $perPage, 'spots' => $spots);
	}
	public function getSpotById( $request )
	{
		$id = $request['id'] ? $request['id'] : 1;

		$post = get_post($id, ARRAY_A);
		$meta = $this->reOrderMeta( get_post_meta($id) );

        if( $meta['gallery'] ) {
            $IDs = explode(',', $meta['gallery']);

            $images = array();

            foreach ($IDs as $id ) {
                $thumbnail = wp_get_attachment_image_src( $id, 'thumbnail' );
                $images[] = array(
                    'url' => $thumbnail[0]
                );
            }
        }
		$meta['gallery'] = $images;

		$spots = array_merge($post,$meta);

		return $spots;
	}
	public function getCategories( $request )
	{
		$page = $request['page'] ? $request['page'] : 1;
		$perPage = $request['per_page'] ? $request['per_page'] : 10;

		$categories = get_terms( array(
		    'taxonomy' => $this->taxonomy,
		    'hide_empty' => false
		) );

		$categories = array_map( function( $category ){
			$category->id = $category->term_id;

			unset( $category->term_id );
			unset( $category->term_group );
			unset( $category->taxonomy );
			unset( $category->filter );
			unset( $category->parent );
			unset( $category->count );
			unset( $category->term_taxonomy_id );

			return $category;
		}, $categories);
	
		return array( 'page' => $page, 'per_page' => $perPage, 'categories' => $categories);
	}
}
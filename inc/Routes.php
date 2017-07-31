<?php

/**
* This is class for all REST/API ROUTES
*/
class Routes
{
	private $namespace = 'api/';
	private $version = 'v1';

	
	function __construct()
	{
		# code...
	}

	private function registerRoute( $route, $method, $callback )
	{
		$arguments = array(
			'methods'  => $method, 
			'callback' => $callback
		);
		register_rest_route( $this->namespace . $this->version , $route, $arguments );
	}
	public function get( $route, $callback )
	{
		$this->registerRoute( $route, 'get', $callback );
	}

	public function post( $route, $callback )
	{
		$this->registerRoute( $route, 'post', $callback );
	}
}
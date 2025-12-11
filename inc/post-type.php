<?php

// Our custom post type function
function create_posttype() {
  
    register_post_type( 'project',
    // CPT Options
        array(
            'labels' => array(
                'name' => __( 'Projects' ),
                'singular_name' => __( 'Projects' )
            ),
            'public' => true,
            'query_var' => true,
            'with_front' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'project'),
            'show_in_rest' => true,
			'supports'           => array( 'title', 'editor', 'thumbnail' ),
  
        )
    );

    register_taxonomy('projects', 'project', array(
	    // Hierarchical taxonomy (like categories)
	    'hierarchical' => true,
	    // This array of options controls the labels displayed in the WordPress Admin UI
	    'labels' => array(
	      'menu_name' => __( 'Project category' ),
	    ),
	    // Control the slugs used for this taxonomy
	    'rewrite' => array(
	      'slug' => 'projects', // This controls the base slug that will display before each term
	    ),
	    'hierarchical'      => true,
	    'labels'            => array( 'name' => __( 'Project category' ) ),
	    'show_ui'           => true,
	    'show_admin_column' => true,
	    'query_var'         => true,
  	));

}
// Hooking up our function to theme setup
add_action( 'init', 'create_posttype' );
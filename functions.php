<?php
/**
 * sarfati functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package sarfati
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function sarfati_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on sarfati, use a find and replace
		* to change 'sarfati' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'sarfati', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'sarfati' ),
			'menu-footer-1' => esc_html__( 'Footer 1', 'sarfati' ),
			'menu-footer-2' => esc_html__( 'Footer 2', 'sarfati' ),
			'menu-footer-3' => esc_html__( 'Footer 3', 'sarfati' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'sarfati_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'sarfati_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function sarfati_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sarfati_content_width', 640 );
}
add_action( 'after_setup_theme', 'sarfati_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function sarfati_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'sarfati' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'sarfati' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'sarfati_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function sarfati_scripts() {
	wp_enqueue_style( 'sarfati-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'sarfati-style', 'rtl', 'replace' );

	wp_enqueue_style( 'sarfati-google-fonts', 'https://fonts.googleapis.com/css?family=Heebo:500,400,700,900,300', false );
	wp_enqueue_style( 'sarfati-swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css', array(), _S_VERSION );
	wp_enqueue_style( 'sarfati-fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css', array(), _S_VERSION );
	wp_enqueue_style( 'sarfati-slick', get_template_directory_uri() . '/libs/slick.css', array(), _S_VERSION );
	wp_enqueue_style( 'sarfati-filter-blog', get_template_directory_uri() . '/css/filter-blog.css', array(), _S_VERSION );
	// wp_enqueue_style( 'sarfati-slick', '//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), _S_VERSION );
	wp_enqueue_style( 'sarfati-select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css', array(), _S_VERSION );
	wp_enqueue_script( 'sarfati-swiper', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', array('jquery-core'), _S_VERSION, true );
	wp_enqueue_script( 'sarfati-fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js', array('jquery-core'), _S_VERSION, true );
	wp_enqueue_script( 'sarfati-select2', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js', array('jquery-core'), _S_VERSION, true );
	// wp_enqueue_script( 'sarfati-slick', '//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery-core'), _S_VERSION, true );
	wp_enqueue_script( 'sarfati-slick', get_template_directory_uri() . '/libs/slick.min.js', array('jquery-core'), _S_VERSION, true );

	if( is_front_page() ){
		wp_enqueue_style( 'sarfati-fullPage', 'https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.11/fullpage.css', array(), _S_VERSION );
		wp_enqueue_script( 'sarfati-fullPage', 'https://cdnjs.cloudflare.com/ajax/libs/fullPage.js/4.0.11/fullpage.min.js', array('jquery-core'), _S_VERSION, true );
	} 

	wp_enqueue_script( 'sarfati-navigation', get_template_directory_uri() . '/js/navigation.js', array('jquery-core'), _S_VERSION, true );
	wp_enqueue_script( 'fmda-cookie', get_template_directory_uri() . '/js/jquery.cookie.min.js', array(), '20151215', true );
	wp_enqueue_script( 'sarfati-app', get_template_directory_uri() . '/js/app.js', array('jquery'), _S_VERSION, true );

	// wp_enqueue_script( 'sarfati-vimeo', 'https://player.vimeo.com/api/player.js', array('jquery-core'), _S_VERSION, true );
	// wp_enqueue_script( 'sarfati-youtube', 'https://www.youtube.com/iframe_api', array('jquery-core'), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	
}
add_action( 'wp_enqueue_scripts', 'sarfati_scripts' );

function enqueue_ajax_filter_blog_scripts() {
    wp_enqueue_script('ajax-filter-blog', get_template_directory_uri() . '/js/ajax-filter-blog.js', ['jquery'], null, true);
    wp_localize_script('ajax-filter-blog', 'ajax_filter_params', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_filter_blog_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/sarfati-customizer.php';
require get_template_directory() . '/inc/walker.php';

/**
 * Project PostType.
 */
require get_template_directory() . '/inc/post-type.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


function sarfati_prefix_category_title( $title ) {
    if ( is_category() ) {
        $title = single_cat_title( '', false );
    }

    if ( is_tax() ) {
        $title = single_term_title( '', false );
    }

    // if ( is_archive() ) {
    //     $title = the_archive_title( '', false );
    // }
    return $title;
}
add_filter( 'get_the_archive_title', 'sarfati_prefix_category_title' );



add_filter( 'nav_menu_link_attributes', 'sarfati_add_data_atts_to_nav', 10, 4 );
    function sarfati_add_data_atts_to_nav( $atts, $item, $args ) {
		$image = get_field('image', $item);
		// $imageParent = get_field('image', $item->menu_item_parent);
		if( $image ) {
			$atts['data-image'] = $image;
			
		} 
		// elseif ($imageParent) {
		// 	$atts['data-image'] = $imageParent;
		// }
    return $atts;
}

add_filter('wp_nav_menu_objects', 'sarfati_wp_nav_menu_objects', 10, 2);
function sarfati_wp_nav_menu_objects( $items, $args ) {
	foreach( $items as &$item ) {
		$item->title .= '<svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line></g></svg>';	
	}
	return $items;
}



function prefix_add_button_after_menu_item_children( $item_output, $item, $depth, $args ) {
    if ( $args->theme_location == 'primary' ) {

        if ( in_array( 'menu-item-has-children', $item->classes ) ) {
            $item_output = str_replace( $args->link_after . '</a>', $args->link_after . '</a><button class="sub-menu-toggle" aria-expanded="false" aria-pressed="false"><span class="screen-reader-text">' . _x( 'open dropdown menu', 'verb: open the menu', 'text-domain' ) . '</span></button>', $item_output );
        }
    }

    return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'prefix_add_button_after_menu_item_children', 10, 4 );



// hook into wpcf7_before_send_mail
add_action( 'wpcf7_before_send_mail', 'cf7dynamicnotifications'); // Hooking into wpcf7_before_send_mail

function cf7dynamicnotifications($contact_form) // Create our function to be used in the above hook
{
   $submission = WPCF7_Submission::get_instance(); // Create instance of WPCF7_Submission class
   $data = $submission->get_posted_data(); // Get all of the submitted form data
   $file = WP_CONTENT_DIR.'/themes/sarfati/bmby-log.log';


   if( $data['menu-217'][0] == 'שרות דיירים לפני אכלוס' ) { // If General option is selected
      $recipient_email = 'service@s-sarfati.co.il';
   }
   else if($data['menu-217'][0] == 'בדק ואחריות') { // else if Media option is selected
      $recipient_email = 'bedek@s-sarfati.co.il';
   }
   else if($data['menu-217'][0] == 'שינויי דיירים') { // else if Jobs option is selected
      $recipient_email = 'Design@s-sarfati.co.il';
   }
   else if($data['menu-217'][0] == 'התחדשות עירונית' || $data['tag_name'] == 'התחדשות עירונית') { // else if Jobs option is selected
      $recipient_email = 'urban@s-sarfati.co.il';
   }
   else if($data['menu-217'][0] == 'מניבים' || $data['tag_name'] == 'מניבים') { // else if Jobs option is selected
      $recipient_email = 'menivim@s-sarfati.co.il';
   }
   else if($data['menu-217'][0] == 'קריירה') { // else if Jobs option is selected
      $recipient_email = 'desk@s-sarfati.co.il';
   }
   else if($data['menu-217'][0] == 'אחר' || $data['tag_name'] == 'כללי') { // else if Jobs option is selected
      $recipient_email = 'desk@s-sarfati.co.il';
   }
   else { // If no dropdown option is selected
      $recipient_email = 'desk@s-sarfati.co.il';
   }
   // set the email address to recipient
   $mailProp = $contact_form->get_properties('mail');
   $mailProp['mail']['recipient'] = $recipient_email;

   file_put_contents($file,$posted_data['menu-217'], FILE_APPEND);
   file_put_contents($file,$recipient_email, FILE_APPEND);

   // update the form properties
   $contact_form->set_properties(array('mail' => $mailProp['mail']));
}


// define the URL where data should be submitted, this constant can be stored in your `wp-config.php` file
function action_wpcf7_mail_sent( $contact_form ) { 
    // you can limit this script to certains forms, just change the IDs (111,222,333) and uncomment line 10 and 47
    // if (in_array($WPCF7_ContactForm->id(), [111,222,333])) {

        $wpcf7      = WPCF7_ContactForm::get_current();
        $submission = WPCF7_Submission::get_instance();
        $file = WP_CONTENT_DIR.'/themes/sarfati/bmby-log.log';

        file_put_contents($file,'test', FILE_APPEND);

        if ($submission) {
            $data = $submission->get_posted_data();
            $url = $submission->get_meta( 'url' ); // url where the submit come from
            $postId = url_to_postid($url); // from the url we get the post ID
            $postType = get_post_type($postId); // from post ID we get the post type
            $title = get_the_title($postId); // and the title
            file_put_contents($file,'test2', FILE_APPEND);


		if ( $data['menu-217'] ) {

			$projectID = '';
			$mediaTitle = '';
			$true = 0;
			file_put_contents($file,'test3', FILE_APPEND);


			if ( ($data['menu-217'][0] == 'פרויקט – צרפתי PARK&SEE – בת ים') || ($data['menu-217'][0] == 'צרפתי SEA&PARK' )) { 
				$projectID = '9987';
				$mediaTitle = 'Site_Park_Ayam_BY';
				$true = 1;
			} else if ( ($data['menu-217'][0] == 'פרויקט – צרפתי GARDEN – גן יבנה' ) || ($data['menu-217'][0] == 'צרפתי GARDEN' )) {
				$projectID = '9872';
				$mediaTitle = 'Site_Garden_GY';
				$true = 1;
			} else if ( ($data['menu-217'][0] == 'פרויקט – צרפתי שכונת הפארק באר שבע' ) || ($data['menu-217'][0] == 'צרפתי בפארק')) {
				$projectID = '9954';
				$mediaTitle = 'Site_Hapark_BS';
				$true = 1;
			} else if ( ($data['menu-217'][0] == 'פרויקט – צרפתי נאות הדרים באר שבע' ) || ($data['menu-217'][0] == 'פרויקט – צרפתי GARDEN – גן יבנה' )) {
				$projectID = '9726';
				$mediaTitle = 'Site_Neot_hadarim_BS';
				$true = 1;
			} else if ( ($data['menu-217'][0] == 'פרויקט – לוריא' ) || ($data['menu-217'][0] == 'לוריא' )) {
				$projectID = '11172';
				$mediaTitle = 'site_luria_jeru';
				$true = 1;
			}

			$Password = 'zxc09022023';
			if ( ($data['menu-217'][0] == 'פרויקט – לוריא' ) || ($data['menu-217'][0] == 'לוריא' )) {
				$Password = 'qaz271124';
			}

			

			file_put_contents($file,$data['menu-217'][0], FILE_APPEND);
			file_put_contents($file,$true, FILE_APPEND);
			file_put_contents($file,'projectID:' . $projectID, FILE_APPEND);
			file_put_contents($file,$mediaTitle, FILE_APPEND);


			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://www.bmby.com/shared/AddClient/index.php");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, true);

			

			if( $true == 1 ){

				file_put_contents($file,'test4', FILE_APPEND);

				$fields = [
				    'ProjectID' => $projectID,
				    'Password' => $Password,
				    'Fname' => $data['text-348'],
				    'Email' => $data['email-802'],
				    'Phone' => $data['tel-755'],
				    "MediaTitle" => $mediaTitle,
				    "AllowedMail" => 0,
				    'IP' => $_SERVER['REMOTE_ADDR'],
				];

				curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
				$output = curl_exec($ch);
				$handler->fields['output'] = $output;
				file_put_contents($file, $fields, FILE_APPEND);
				file_put_contents($file, $output, FILE_APPEND);
				curl_close ($ch);
				
			}

			
		} else {
			$projectID = '';
			$mediaTitle = '';
			$true = 0;
			file_put_contents($file,'single_project', FILE_APPEND);
			file_put_contents($file,$data['dynamictext-592'], FILE_APPEND);


			if ( $data['dynamictext-592'] == 'צרפתי SEA&PARK' || $data['tag_name'] == 'בת-ים' ) { 
				$projectID = '9987';
				$mediaTitle = 'Site_Park_Ayam_BY';
				$true = 1;
			} else if ( $data['dynamictext-592'] == 'צרפתי GARDEN' ) {
				$projectID = '9872';
				$mediaTitle = 'Site_Garden_GY';
				$true = 1;
			} else if ( $data['dynamictext-592'] == 'צרפתי בפארק' || $data['tag_name'] == 'באר שבע') {
				$projectID = '9954';
				$mediaTitle = 'Site_Hapark_BS';
				$true = 1;
			} else if ( $data['dynamictext-592'] == 'צרפתי בנאות הדרים' ) {
				$projectID = '9726';
				$mediaTitle = 'Site_Neot_hadarim_BS';
				$true = 1;
			} else if ( $data['dynamictext-592'] == 'לוריא' || $data['tag_name'] == 'ירושלים') {
				$projectID = '11172';
				$mediaTitle = 'site_luria_jeru';
				$true = 1;
			}

			$Password = 'zxc09022023';
			if ($data['dynamictext-592'] == 'לוריא' || $data['tag_name'] == 'ירושלים' ) {
				$Password = 'qaz271124';
			}


			file_put_contents($file,$data['dynamictext-592'], FILE_APPEND);
			file_put_contents($file,$true, FILE_APPEND);
			file_put_contents($file,'projectID:' . $projectID, FILE_APPEND);
			file_put_contents($file,$mediaTitle, FILE_APPEND);


			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://www.bmby.com/shared/AddClient/index.php");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, true);

			

			if( $true == 1 ){

				file_put_contents($file,'test4', FILE_APPEND);

				$fields = [
				    'ProjectID' => $projectID,
				    'Password' => $Password,
				    'Fname' => $data['text-348'],
				    'Email' => $data['email-802'],
				    'Phone' => $data['tel-755'],
				    "MediaTitle" => $mediaTitle,
				    "AllowedMail" => 0,
				    'IP' => $_SERVER['REMOTE_ADDR'],
				];

				curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
				$output = curl_exec($ch);
				$handler->fields['output'] = $output;
				file_put_contents($file, $fields, FILE_APPEND);
				file_put_contents($file, $output, FILE_APPEND);
				curl_close ($ch);
				
			}
		}

    }

}

add_action( 'wpcf7_mail_sent', 'action_wpcf7_mail_sent'); 

add_filter('body_class','detect_browser');

function detect_browser($classes) {
	global $is_lynx, $is_gecko, $is_IE, $is_opera, $is_NS4, $is_safari, $is_chrome, $is_iphone;
	if($is_opera) $classes[] = 'opera';
	elseif($is_safari) $classes[] = 'safari';
	elseif($is_chrome) $classes[] = 'chrome';
	elseif($is_IE) $classes[] = 'ie';

	return $classes;
}


	add_filter( 'previous_post_link', 'change_prev_attributes' );
add_filter( 'next_post_link', 'change_next_attributes' );
function change_prev_attributes( $format ){

    $format = str_replace(
        'rel="prev"',
        'rel="next"',
        $format
    );

    return $format;
}
function change_next_attributes( $format ){

    $format = str_replace(
        'rel="next"',
        'rel="prev"',
        $format
    );

    return $format;
}


add_filter('wpcf7_autop_or_not', '__return_false');

function filter_posts() {
    $tag_ids = isset($_POST['filter_data']) ? $_POST['filter_data'] : [];
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : [];
    $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;

    $posts_per_page = get_option('posts_per_page');

    $args = array(
        'post_status' => 'publish',
        'tag__in' => $tag_ids,
        'category__in' => $category_id,
        'posts_per_page' => $posts_per_page,
        'paged' => $paged,
    );

    $blogs = new WP_Query($args);

    if ($blogs->have_posts()) :
        $post_count = 0;
        $total_posts = $blogs->post_count;
        while ($blogs->have_posts()) :
            $blogs->the_post();
            $post_count++;
            get_template_part('template-parts/content', 'post');
            if (($post_count == 2 && $total_posts > 2) || ($total_posts <= 2 && $post_count == $total_posts)) {
                include('inc/banner-blog.php');
            }
        endwhile;

        echo '<div class="pagination-posts ajax-btns">';
        echo paginate_links(array(
            'total'    => $blogs->max_num_pages,
            'current'  => $paged,
            'format'   => '?paged=%#%', // Формируем корректный URL
            'base'     => esc_url(home_url('/blog/')) . '%_%', // Делаем base правильным
        ));
        echo '</div>';

        wp_reset_postdata();
    endif;

    die();
}

add_action('wp_ajax_filter_posts', 'filter_posts');
add_action('wp_ajax_nopriv_filter_posts', 'filter_posts');


function CF7_get_post_tag($tag) {
    if (is_singular('post')) {
        // Get the first tag of the current post
        $tags = get_the_tags();
        if ($tags && !is_wp_error($tags)) {
            return $tags[0]->name; // Return the name of the first tag
        } else {
        	return 'כללי'; // Return the name of the first tag
        }
    }
    return ''; // Return an empty string if no tags are found
}
add_shortcode('CF7_get_post_tag', 'CF7_get_post_tag');

/**
 * Collect schema blocks (single textarea + repeater) from a post/term/options.
 * Accepts:
 * - $context = ['post_id' => (int)]             // for singular
 * - $context = ['term'    => (WP_Term|int)]     // for taxonomy archives
 * - $context = ['global'  => true]              // for options
 */
function _schema_collect_from_acf( array $context ): array {
    if ( ! function_exists('get_field') ) return [];

    $schemas = [];

    // Singular (posts, pages, CPTs)
    if ( isset($context['post_id']) ) {
        $pid = (int) $context['post_id'];
        $single = get_field('schema_jsonld', $pid);
        if ( $single ) $schemas[] = $single;

        if ( have_rows('schema_blocks', $pid) ) {
            while ( have_rows('schema_blocks', $pid) ) {
                the_row();
                $blk = get_sub_field('jsonld_block');
                if ( $blk ) $schemas[] = $blk;
            }
        }
    }

    // Term (e.g., project_category)
    if ( isset($context['term']) ) {
        $term = $context['term'];
        // ACF supports WP_Term directly or "term_{$id}"
        $single = get_field('schema_jsonld', $term);
        if ( $single ) $schemas[] = $single;

        if ( have_rows('schema_blocks', $term) ) {
            while ( have_rows('schema_blocks', $term) ) {
                the_row();
                $blk = get_sub_field('jsonld_block');
                if ( $blk ) $schemas[] = $blk;
            }
        }
    }

    // Global (options)
    if ( ! empty($context['global']) ) {
        $global = get_field('global_schema_jsonld', 'option');
        if ( $global ) $schemas[] = $global;
    }

    return $schemas;
}

/**
 * Echo JSON-LD safely to <head>.
 * - If content already includes <script>, print as-is
 * - If content is raw JSON, validate then wrap
 */
function _schema_echo_blocks( array $blocks ): void {
    if ( empty($blocks) ) return;

    foreach ( $blocks as $raw ) {
        if ( ! $raw ) continue;
        $raw = trim($raw);

        // Already wrapped
        if ( stripos($raw, '<script') !== false ) {
            echo $raw . "\n";
            continue;
        }

        // Raw JSON → validate + wrap
        $decoded = json_decode($raw);
        if ( json_last_error() === JSON_ERROR_NONE ) {
            echo '<script type="application/ld+json">'
               . wp_json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
               . "</script>\n";
        } else {
            if ( defined('WP_DEBUG') && WP_DEBUG ) {
                error_log('Invalid Schema JSON on: ' . home_url( add_query_arg([]) ));
            }
        }
    }
}

/**
 * Main hook: prints schema for
 * - Single Post/Page/Project (CPT)
 * - Taxonomy archive (project_category)
 * - Global (options)
 */
add_action('wp_head', function () {
    if ( is_admin() ) return;

    $all = [];

    // 1) Singular: post, page, project (CPT)
    if ( is_singular() ) {
        $all = array_merge( $all, _schema_collect_from_acf([
            'post_id' => get_queried_object_id(),
        ]));
    }

    // 2) Taxonomy archive: project_category (and you can add more here if needed)
    if ( is_tax('projects') ) {
        $term = get_queried_object(); // WP_Term
        if ( $term && isset($term->term_id) ) {
            $all = array_merge( $all, _schema_collect_from_acf([
                'term' => $term,
            ]));
        }
    }

    // 3) Global schema (optional)
    $all = array_merge( $all, _schema_collect_from_acf(['global' => true]) );

    _schema_echo_blocks( $all );
}, 1);

add_filter( 'wpseo_breadcrumb_links', function( $links ) {
    foreach ( $links as $key => $link ) {
        if ( isset($link['text']) && $link['text'] === 'Projects' ) {
            unset($links[$key]);
        }
    }
    // Reindex array to fix skipped key issues
    return array_values($links);
});
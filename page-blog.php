<?php
/**
 * Template Name: Blog Page
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sarfati
 */

get_header();
?>

    <main class="container">
        <?php
            $string =  get_the_title();
            $words = explode(" ", $string ); 
            $last_two_word = implode(' ',array_splice($words, -1 )); 
            $except_last_two = implode(' ', $words);
            $page_title = $except_last_two.' <strong>'.$last_two_word.'</strong>'; 
        ?>
        <header class="page-header">
                                            <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
                <h1 class="page-title"><?php echo $page_title; ?></h1>
                <?php if( get_field( 'description' ) ){ ?>
                    <div class="archive-description"><?php the_field( 'description' ); ?></div>
                <?php } ?>

        </header>
        <?php if(get_field( 'select_category')) {
            $id = get_field('select_category'); ?>
            <filter id="filter_blog" class="page-filter" data-category-id="<?=json_encode($id); ?>" role="tablist" aria-label="מסנן קטגוריות">
                <?php
                    $post_ids = get_posts([
                        'cat' => $id,
                        'fields' => 'ids',
                        'posts_per_page' => -1,
                    ]);

                    if ($post_ids) {
                        $tags = wp_get_object_terms($post_ids, 'post_tag', ['orderby' => 'name', 'order' => 'ASC']);
                        if($tags) {
                            $tags = array_unique($tags, SORT_REGULAR);
                            $tab_count = 0;
                            echo '<a href="/blog/" class="tag-item link-item">כל הכתבות</a>';
                            foreach ($tags as $tag) { $tab_count++; ?>
                                <div role="tab" aria-controls="panel<?php echo $tab_count; ?>" aria-selected="false" tabindex="0" class="tag-item" data-tag-id="<?php echo $tag->term_id; ?>"><?php echo $tag->name; ?></div>
                            <?php }
                        }
                    }
                ?>
            </filter>
        <?php } ?>
        <?php 
        	$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
			$posts_per_page = get_option('posts_per_page');
            $args = array( 
                'post_type' => 'post',
                'posts_per_page' => $posts_per_page,
				'paged' => $paged,
            );

            if( get_field( 'select_category' ) ){

                $id = get_field( 'select_category' );
                $args['tax_query'] = array(array(
                        'taxonomy'  => 'category',
                        'field'     => 'id',
                        'terms'     => $id
                    ));
            }

            $blogs = new WP_Query( $args );
            if ( $blogs->have_posts() ) { ?>
                <div id="posts-container" class="post-grid">
                    <?php
                        /* Start the Loop */
                        $post_count = 0;
                        $total_posts = $blogs->post_count;
                        while ( $blogs->have_posts() ) : $blogs->the_post();
                            $post_count++;
                            get_template_part( 'template-parts/content', 'post' );
                            if ( ($post_count == 2 && $total_posts > 2) || ($total_posts <= 2 && $post_count == $total_posts) ) {
                                include ( 'inc/banner-blog.php' );
                            }
                        endwhile; ?>
					<div class="pagination-posts">
						<?php echo paginate_links(array(
							'total' => $blogs->max_num_pages,
						)); ?>
					</div>
                </div>
            <?php } ?>
    </main>
<?php
get_footer();

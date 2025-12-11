<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package sarfati
 */

get_header();
?>

	<main id="primary" class="container">

		<?php
		while ( have_posts() ) :
			the_post(); ?>
			<div class="single-post__inner">				
				<header class="page-header">
                                                                                                    <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
					<h1 class="page-title"><?php the_title(); ?></h1>

				</header>

				<div class="single-post__content entry-content">
                    <div class="single-post__content-area">
                        <div class="single-post__content-meta">
                            <?php if( get_field( 'author' ) ) echo the_field( 'author' ) . '<span>/</span>'; ?>
                            <?php if( get_field( 'date' ) ) { ?>
                            <data><?php the_field( 'date' ); ?></date>
                                <?php } ?>

                        </div>
                        <div class="single-post__content-text">
                            <?=get_field( 'content' );?>
                            <div class="single-post__shared">
                                <span><?php echo __( 'שתפו את הכתבה', 'sarfati' ); ?></span>
                                <ul>
                                    <li><a target="_blank" href="https://wa.me/?text=<?=get_the_permalink();?>"><img src="<?=get_template_directory_uri();?>/img/post-shared/whatsapp.svg" alt="whatsapp"></a></li>
                                    <li><a target="_blank" href="mailto:?subject=<?=get_the_title();?>&body=<?=get_the_title();?> - <?=get_the_permalink();?>"><img src="<?=get_template_directory_uri();?>/img/post-shared/mail.svg" alt="mail"></a></li>
                                    <li><a target="_blank" href="https://www.twitter.com/share?url=<?=get_the_permalink();?>"><img src="<?=get_template_directory_uri();?>/img/post-shared/twitter.svg" alt="twitter"></a></li>
                                    <li><a target="_blank" href="https://www.linkedin.com/sharing/share-offsite/?url=<?=get_the_permalink();?>"><img src="<?=get_template_directory_uri();?>/img/post-shared/linkedin.svg" alt="linkedin"></a></li>
                                    <li><a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?=get_the_permalink();?>"><img src="<?=get_template_directory_uri();?>/img/post-shared/facebook.svg" alt="facebook"></a></li>
                                </ul>
                            </div>
                            <?php
                            $tags = get_the_tags();
                            if ($tags) {
                                echo '<div class="single-post__content-tags"><span>'. __( 'תגיות :', 'sarfati' ) .'</span><ul class="post-tags">';
                                foreach ($tags as $tag) {
                                    echo '<li><a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a></li>';
                                }
                                echo '</ul></div>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="single-post__content-sidebar" id="stickySidebar">
                        <div class="sidebar-border-stiky">
                            <?php
                            // Get the first tag of the current post
                            $tags = get_the_tags();

                            if ($tags && !is_wp_error($tags)) {
                                // Assuming the post has tags, get the first one
                                $first_tag = $tags[0];



                                // Retrieve the custom field values from the tag
                                $sidebar_image = get_field('sidebar_banner', 'post_tag_' . $first_tag->term_id);
                                $sidebar_link = get_field('sidebar_link', 'post_tag_' . $first_tag->term_id);

                                // Display the sidebar image with a link if it exists
                                if ($sidebar_image) {
                                    echo '<div class="sidebar-image">';
                                    if ($sidebar_link) {
                                        echo '<a href="' . esc_url($sidebar_link) . '" target="_blank">'; // Wrap in a link
                                    }
                                    echo '<img src="' . esc_url($sidebar_image['url']) . '" alt="' . esc_attr($sidebar_image['alt']) . '">';
                                    if ($sidebar_link) {
                                        echo '</a>'; // Close the link
                                    }
                                    echo '</div>';
                                }
                            } else {
                                $sidebar_image = get_field('single_post_banner_general', 'option');
                                $sidebar_link = get_field('single_post_banner_link', 'option');

                                if ($sidebar_image) {
                                    echo '<div class="sidebar-image">';
                                    if ($sidebar_link) {
                                        echo '<a href="' . esc_url($sidebar_link['url']) . '" target="_blank">'; // Wrap in a link
                                    }
                                    echo '<img src="' . esc_url($sidebar_image['url']) . '" alt="' . esc_attr($sidebar_image['alt']) . '">';
                                    if ($sidebar_link) {
                                        echo '</a>'; // Close the link
                                    }
                                    echo '</div>';
                                }
                            }
                            ?>

                            <?php if ( get_field('choose_contact_form', 'option') ) { ?>
                                <div class="single-side__form">
                                    <div class="single-side__form--title"><?php echo get_field('form_title', 'option'); ?></div>
                                    <div class="single-side__form--wrapper"><?php echo get_field('choose_contact_form', 'option'); ?></div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
				</div>
				<div id="stikyBottom" class="post-grid post-grid__related">
					<h2 class="post-grid__related-title"><?php echo __( 'כתבות <strong>נוספות</strong>', 'sarfati' ); ?></h2>
					<?php

					if(get_field('select_relations_posts')) {
						$args = array(
							'post_type' => 'post',
							'post__in' => get_field('select_relations_posts'),
							'posts_per_page' => -1
						);
					} else {
						foreach(get_the_terms( get_the_ID(), 'category' ) as $val) {
							$cat = $val->term_id;
						}

						$args = array(
							'post_type' => 'post',
							'post__not_in' => array(get_the_ID()),
							'posts_per_page' => 2,
							'tax_query' => array(
								array(
									'taxonomy' => 'category',
									'field' => 'term_id',
									'terms' => $cat
								)
							)
						);
					}

					$related = new WP_Query( $args );

					if( $related->have_posts() ) {

						while( $related->have_posts() ) {
							$related->the_post();
							get_template_part( 'template-parts/content', 'post' );
						}
					}
					wp_reset_postdata(); ?>
				</div>
			</div>
		<?php endwhile; ?>

		<?php $gallery_slider_images = get_field( 'gallery_slider' ); ?>
		<?php if ( $gallery_slider_images ) :  ?>
			<div class="items items-desc js-slick-three-desc single-post__slider slider">
                <div class="col">  
                    <?php $i = 0; foreach ( $gallery_slider_images as $gallery_slider_image ) :  ?>
                        <?php setup_postdata( $post ); 
                            if( $i > 0 and $i % 3 == 0) { 
                                echo '</div><div class="col">';
                            }
                        ?>

                        <div class="item <?php if( $i % 3 == 0 ) echo 'active'; ?>">
							<img class="img" src="<?php echo esc_url( $gallery_slider_image['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $gallery_slider_image['alt'] ); ?>" />
							<?php if( $gallery_slider_image['caption'] ){ ?>
								<p><?php echo esc_html( $gallery_slider_image['caption'] ); ?></p>	
							<?php } ?>
                        </div>
                    <?php  $i++; endforeach; ?>
                </div>
            </div>
            <div class="items items-mob js-slick-three-mob single-post__slider slider">
                <?php foreach ( $gallery_slider_images as $gallery_slider_image ) :  ?>
                    <div class="item">
                        <img class="img" src="<?php echo esc_url( $gallery_slider_image['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $gallery_slider_image['alt'] ); ?>" />
						<?php if( $gallery_slider_image['caption'] ){ ?>
							<p><?php echo esc_html( $gallery_slider_image['caption'] ); ?></p>	
						<?php } ?>
                    </div>
                <?php endforeach; ?>
            </div>
		<?php endif; ?>

	</main>
<?php
get_footer();

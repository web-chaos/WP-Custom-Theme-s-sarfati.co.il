<?php
/**
 * Template Name: Front Page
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

    <main id="fullpage">
        <section data-aria-label="<?php echo get_field( 'section_1_label' ); ?>" class="section">
            <div class="section-home">
                <div class="video-wrap">
                    <?php if ( get_field( 'mp4_video' ) ) : ?> 
					 <video autoplay muted playsinline loop class="lazy-video">
                                        <source data-src="<?php the_field( 'mp4_video' ); ?>" type="video/mp4">
                                    </video>
                    <?php endif; ?>
                </div>
                <div class="container">
                    <div class="text-wrap">
                        <h1><?php the_field( 'screen1_title' ); ?></h1>
                        <p><?php the_field( 'screen1_text' ); ?></p>
                        <div class="links">
							
<a href="#" class="homescreen__button button" aria-label="<?php esc_attr_e('Link to marketing projects on the same page', 'sarfati'); ?>">
  <svg xmlns="http://www.w3.org/2000/svg" width="19" height="21" viewBox="0 0 19 21"><g><g><g><path fill="none" stroke="#fff" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M9.5 1.5v16"></path></g><g><path fill="none" stroke="#fff" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M16.5 11.5l-7 7"></path></g><g><path fill="none" stroke="#fff" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M2.5 11.5l7 7"></path></g></g></g></svg>
  <?php _e('Marketing Projects', 'sarfati'); ?>
</a>
							
						<a href="<?php the_field( 'youtube_video_link' ); ?>" data-fancybox="" class="homescreen__link" role="button" aria-haspopup="dialog"><?php esc_attr_e( 'Watch the video', 'sarfati' ); ?><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"><defs><clipPath id="n5s8a"><path fill="#fff" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z"></path></clipPath></defs><g><g><path class="stroke" fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width="4" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z" clip-path="url(&quot;#n5s8a&quot;)"></path></g><g><path class="fill" fill="#2a61f6" d="M25.764 36.715v-13.43L37.394 30zm13.88-7.53L25.193 20.84a.849.849 0 0 0-.89 0c-.292.169-.42.48-.42.816v16.689c0 .336.128.647.42.815a.85.85 0 0 0 .445.126.895.895 0 0 0 .458-.126l14.446-8.345A.938.938 0 0 0 40.12 30a.944.944 0 0 0-.474-.815z"></path></g></g></svg></a>	
							
							
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section data-aria-label="<?php echo get_field( 'section_2_label' ); ?>" id="project-section" class="section">
            <div class="project-section">
                <?php if( get_field( 'screen2_form' ) ){ ?>
                    <div class="project-section__form">
                        <?php echo get_field( 'screen2_form' ); ?>
                        <a href="#" role="button" aria-expanded="false">
  <span>
    <span>
      <img src="<?php echo get_template_directory_uri(); ?>/img/ar.webp" 
           alt="<?php echo esc_attr__( 'Contact about a project', 'sarfati' ); ?>">
    </span>
    <?php echo esc_html__( 'Contact about a project', 'sarfati' ); ?>
  </span>
</a>

                    </div>
                <?php } ?>
                <div class="container">
                    <div class="project-section__head">
                        <?php $screen2_link = get_field( 'screen2_link' ); ?>
                        <?php if ( $screen2_link ) : ?>
                            <a class="button" href="<?php echo esc_url( $screen2_link['url'] ); ?>" target="<?php echo esc_attr( $screen2_link['target'] ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg><?php echo esc_html( $screen2_link['title'] ); ?></a>
                        <?php endif; ?>
                        <h2><?php the_field( 'screen2_title' ); ?></h2>
                    </div>

                    <?php $projects_slider = get_field( 'projects_slider' ); ?>
                    <?php if ( $projects_slider ) : ?>
                    <div class="items items-desc js-slick-three-desc">
                        <div class="col">  
                            <?php $i = 0; foreach ( $projects_slider as $post ) :  ?>
                                <?php setup_postdata( $post ); 
                                    if( $i > 0 and $i % 4 == 0) { 
                                        echo '</div><div class="col">';
                                    }
                                ?>

                                <div class="item <?php if( $i % 4 == 0 ) echo 'active'; ?>">
                                    <?php $main_gallery_images = get_field( 'main_gallery' ); ?>
                                    <?php if ( $main_gallery_images ) :  ?>
                                        <?php $mainImg = 0; foreach ( $main_gallery_images as $main_gallery_image ): ?>
                                            <img class="img" src="<?php echo esc_url( $main_gallery_image['sizes']['large'] ); ?>" />
                                            <?php if ( $mainImg >=0 ) break; ?>
                                        <?php $mainImg++; endforeach; ?>
                                    <?php endif; ?>
                                    <div class="text-wrap">
                                        <?php if( get_field( 'city' ) ){ ?>
                                        <div class="target-wrap">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/ic-target.svg" alt="">
                                            <span><?php the_field( 'city' ); ?></span>
                                        </div>
                                        <?php } ?>
                                        <h3 class="title"><?php the_title(); ?></h3>
                                        <?php $summary = get_field('description_of_the_city');?>
                                        <p><?php echo mb_substr($summary, 0, 85); ?>...</p>
                                        <div class="link-wrap">
                                            <a href="<?php the_permalink(); ?>" 
   aria-label="<?php echo esc_attr( sprintf( __( 'View project %s', 'sarfati' ), get_the_title() ) ); ?>">
    <span><?php echo esc_html__( 'View project', 'sarfati' ); ?></span>
    <img src="<?php echo get_template_directory_uri(); ?>/img/ic-arrow-left.svg" 
         alt="<?php echo esc_attr__( 'Arrow icon', 'sarfati' ); ?>">
</a>

                                        </div>
                                    </div>
                                </div>
                            <?php  $i++; endforeach; ?>
                        </div>
                    </div>
                    <div class="items items-mob js-slick-three-mob">
                            <?php foreach ( $projects_slider as $post ) :  ?>
                                <div class="item">
                                    <?php $main_gallery_images = get_field( 'main_gallery' ); ?>
                                    <?php if ( $main_gallery_images ) :  ?>
                                        <?php $mainImg = 0; foreach ( $main_gallery_images as $main_gallery_image ): ?>
                                            <img class="img" src="<?php echo esc_url( $main_gallery_image['sizes']['large'] ); ?>" />
                                            <?php if ( $mainImg >=0 ) break; ?>
                                        <?php $mainImg++; endforeach; ?>
                                    <?php endif; ?>
                                    <div class="text-wrap">
                                        <?php if( get_field( 'city' ) ){ ?>
                                        <div class="target-wrap">
                                            <img src="<?php echo get_template_directory_uri(); ?>/img/ic-target.svg" alt="">
                                            <span><?php the_field( 'city' ); ?></span>
                                        </div>
                                        <?php } ?>
                                        <div class="title"><?php the_title(); ?></div>
                                        <?php $summary = get_field('description_of_the_city');?>
                                        <p><?php echo mb_substr($summary, 0, 75); ?></p>
                                        <div class="link-wrap">
                                            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View project %s', 'sarfati' ), get_the_title() ) ); ?>">
                                                   <span><?php echo esc_html__( 'View project', 'sarfati' ); ?></span>
                                                <img src="<?php echo get_template_directory_uri(); ?>/img/ic-arrow-left.svg" alt="<?php echo esc_attr__( 'Arrow icon', 'sarfati' ); ?>">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                    <?php if ( $screen2_link ) : ?>
                        <div class="project-section__btn-mobile">
                            <a class="button" href="<?php echo esc_url( $screen2_link['url'] ); ?>" target="<?php echo esc_attr( $screen2_link['target'] ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg><?php echo esc_html( $screen2_link['title'] ); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

                    <?php if ( have_rows( 'promo_slider' ) ) : ?>

                                <section data-aria-label="<?php echo get_field( 'section_3_label' ); ?>" class="section promo">
            <div class="container">
                <div class="promo__wrapper">
                    <?php if( get_field( 'promo_section_title' ) ) { ?>
                        <h2 class="promo__title"><?php the_field( 'promo_section_title' ); ?></h2>
                    <?php } ?>


                        <div class="promo__slider swiper">
                            <div class="swiper-wrapper">    
                                <?php while ( have_rows( 'promo_slider' ) ) { the_row(); ?>
                                    <div class="swiper-slide">
                                        <?php $link = get_sub_field( 'link' ); ?>
                                        <?php if ( $link ) { ?>
                                            <a href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>" aria-label="<?php the_sub_field( 'aria_label' ); ?>">
                                        <?php } ?>
                                            <?php if ( get_sub_field( 'desctop_image' ) || get_sub_field( 'mobile_image' ) ) { ?>
                                            <picture>
                                                <?php if ( get_sub_field( 'mobile_image' ) ) { ?>
                                                    <source media="(max-width: 768px)" srcset="<?php the_sub_field( 'mobile_image' ); ?>">
                                                <?php } ?>
                                                <?php if ( get_sub_field( 'desctop_image' ) ) { ?>
                                                    <img src="<?php the_sub_field( 'desctop_image' ); ?>" />
                                                <?php } ?>
                                            </picture>
                                            <?php } ?>
                                        <?php if ( $link ) { ?>
                                            </a>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="promo__slider-control">
                                <div>
                                    <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#000" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#000" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#000" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                                    <div class="promo__swiper-counter"></div>
                                    <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#000" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#000" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#000" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                                </div>
                            </div>
                        </div>
                   
                </div>
            </div>
        </section>
         <?php endif; ?>
        <section data-aria-label="<?php echo get_field( 'section_4_label' ); ?>" class="section statistics-section" style="background-image: url(<?php if ( get_field( 'screen3_background' ) ) the_field( 'screen3_background' ); ?>);">
            <div class="statistics">
                <div class="container">
                    <div class="statistics__headers">
                        <?php if( get_field( 'title_section_3' ) ) { ?>
                            <div class="statistics__text-title"><?php the_field( 'title_section_3' ); ?></div>
                        <?php } ?>
                        <?php if( get_field( 'pre_title_section_3' ) ) { ?>
                            <div class="statistics__text-pretitle"><?php the_field( 'pre_title_section_3' ); ?></div>
                        <?php } ?>
                    </div>
                    <div class="statistics__columns">
                        <?php if ( have_rows( 'customers_column' ) ) : ?>
                            <div class="statistics__column">
                                <?php while ( have_rows( 'customers_column' ) ) : the_row(); ?>
                                    <div class="statistics__column-icon"><img src="<?php the_sub_field( 'icon' ); ?>"></div>

                                    <div class="statistics__column-inner">
                                        <div class="statistics__column-count" data-counter="<?php the_sub_field( 'count' ); ?>"><span class="count"><?php the_sub_field( 'count' ); ?></span><?php the_sub_field( 'prefix' ); ?></div>
                                        <div class="statistics__column-label"><?php the_sub_field( 'text' ); ?></div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( have_rows( 'years_of_experience_column' ) ) : ?>
                            <div class="statistics__column">
                                <?php while ( have_rows( 'years_of_experience_column' ) ) : the_row(); ?>
                                    <div class="statistics__column-icon"><img src="<?php the_sub_field( 'icon' ); ?>"></div>
                                    <div class="statistics__column-inner">
                                        <div class="statistics__column-count" data-counter="<?php the_sub_field( 'count' ); ?>"><span class="count"><?php the_sub_field( 'count' ); ?></span><?php the_sub_field( 'prefix' ); ?></div>
                                        <div class="statistics__column-label"><?php the_sub_field( 'text' ); ?></div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( have_rows( 'projects_column' ) ) : ?>
                            <div class="statistics__column">
                                <?php while ( have_rows( 'projects_column' ) ) : the_row(); ?>
                                    <div class="statistics__column-icon"><img src="<?php the_sub_field( 'icon' ); ?>"></div>
                                    <div class="statistics__column-inner">
                                        <div class="statistics__column-count" data-counter="<?php the_sub_field( 'count' ); ?>"><span class="count"><?php the_sub_field( 'count' ); ?></span><?php the_sub_field( 'prefix' ); ?></div>
                                        <div class="statistics__column-label"><?php the_sub_field( 'text' ); ?></div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( have_rows( 'apartments_column' ) ) : ?>
                            <div class="statistics__column">
                                <?php while ( have_rows( 'apartments_column' ) ) : the_row(); ?>
                                    <div class="statistics__column-icon"><img src="<?php the_sub_field( 'icon' ); ?>"></div>
                                    <div class="statistics__column-inner">
                                        <div class="statistics__column-count" data-counter="<?php the_sub_field( 'count' ); ?>"><span class="count"><?php the_sub_field( 'count' ); ?></span><?php the_sub_field( 'prefix' ); ?></div>
                                        <div class="statistics__column-label"><?php the_sub_field( 'text' ); ?></div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if( get_field( 'screen3_text' ) ) { ?>
                        <div class="statistics__text"><?php the_field( 'screen3_text' ); ?></div>
                    <?php } ?>
                    <?php $screen3_link = get_field( 'screen3_link' ); ?>
                    <?php if ( $screen3_link ) : ?>
                        <div class="statistics__button">
                        <a class="button-invers" href="<?php echo esc_url( $screen3_link['url'] ); ?>" target="<?php echo esc_attr( $screen3_link['target'] ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line></g></svg><?php echo esc_html( $screen3_link['title'] ); ?></a>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </section>

        <section data-aria-label="<?php echo get_field( 'section_5_label' ); ?>" class="section sssssss">
            <div class="post__section">
                <div class="container">
                    <div class="post__section-head">
                        <?php $screen4_link = get_field( 'screen4_link' ); ?>
                        <?php if ( $screen4_link ) : ?>
                            <a class="button" href="<?php echo esc_url( $screen4_link['url'] ); ?>" target="<?php echo esc_attr( $screen4_link['target'] ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg><?php echo esc_html( $screen4_link['title'] ); ?></a>
                        <?php endif; ?>
                        <h2><?php the_field( 'screen4_title' ); ?></h2>
                    </div>
                    <?php $screen4_posts = get_field( 'screen4_posts' ); ?>
                    <?php if ( $screen4_posts ) : ?>
                        <div class="post-grid">
                            <?php foreach ( $screen4_posts as $post ) :  ?>
                                <?php setup_postdata( $post ); ?>
                                    <?php get_template_part( 'template-parts/content', 'post' ); ?>
                            <?php endforeach; ?>
                            <?php wp_reset_postdata(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>


        <?php $screen4_posts_other = get_field( 'screen4_posts_other' ); ?>
        <?php if( $screen4_posts_other ){ ?>
            <section data-aria-label="<?php echo get_field( 'section_5_label' ); ?>" class="section sssssss">
                <div class="post__section">
                    <div class="container">
                        <div class="post__section-head">
                            <?php $screen4_link_other = get_field( 'screen4_link_other' ); ?>
                            <?php if ( $screen4_link_other ) : ?>
                                <a class="button" href="<?php echo esc_url( $screen4_link_other['url'] ); ?>" target="<?php echo esc_attr( $screen4_link_other['target'] ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg><?php echo esc_html( $screen4_link_other['title'] ); ?></a>
                            <?php endif; ?>
                            <h2><?php the_field( 'screen4_title_other' ); ?></h2>
                        </div>
                        <div class="post-grid">
                            <?php foreach ( $screen4_posts_other as $post ) :  ?>
                                <?php setup_postdata( $post ); ?>
                                    <?php get_template_part( 'template-parts/content', 'post' ); ?>
                            <?php endforeach; ?>
                            <?php wp_reset_postdata(); ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php } ?>


        <?php if ( get_field( 'active' ) == 1 ) : ?>
   
<?php else : ?>
     <section data-aria-label="<?php echo get_field( 'section_6_label' ); ?>" class="section recommendations-section">
            <div class="recommendations" style="background-image: url(<?php if ( get_field( 'screen5_background' ) ) the_field( 'screen5_background' ); ?>);">
                <div class="recommendations__container">
                    <h2 class="recommendations__title"><?php the_field( 'screen5_title' ); ?></h2>
                    <?php if ( have_rows( 'recommendations' ) ): ?>
                        <div class="recommendations__slider-wrapper">
                            <div class="recommendations__slider swiper" role="presentation">
                                <div class="swiper-wrapper">
                                    <?php while ( have_rows( 'recommendations' ) ) : the_row(); ?>
                                        <?php if ( get_row_layout() == 'recommendation' ) : ?>
                                            <div class="swiper-slide">
                                                <div class="recommendations__slide">
                                                    <div class="recommendations__slide-text">
                                                        <div><?php the_sub_field( 'recommendation_text' ); ?></div>
                                                    </div>
                                                    <div class="recommendations__slide-block">
                                                        <div class="recommendations__slide-name"><?php the_sub_field( 'name' ); ?></div>
                                                        <div class="recommendations__slide-position"><?php the_sub_field( 'position' ); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endwhile; ?>
                                </div>
                                <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                                <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
<?php endif; ?>

        <section data-aria-label="<?php echo get_field( 'section_8_label' ); ?>" class="section">
            <div class="home-quote">
                <div class="container">
                    <div class="home-quote__inner">
                        <div class="home-quote__column">
                            <div class="home-quote__image">
                                <?php if ( get_field( 'image' ) && get_field( 'video' ) != 1 ) : ?>
                                    <img class="home-quote__image-origin" src="<?php the_field( 'image' ); ?>" loading="lazy"/>
                                <?php endif ?>
                                <?php if ( get_field( 'video' ) == 1 && get_field( 'screen7_video_mp4' ) ) : ?>
                                    <video autoplay loop muted class="lazy-video">
                                        <source data-src="<?php the_field( 'screen7_video_mp4' ); ?>" type="video/mp4">
                                    </video>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="home-quote__column">
                            <div class="home-quote__quote">"</div>
                            <div class="home-quote__text"><?php the_field( 'screen7_qoute' ); ?> </div>
                            <div class="home-quote__author"><?php the_field( 'screen7_quote_author' ); ?></div>
                        </div>
                    </div>
                </div>
                <?php //get_template_part( 'components/footer' ); ?>
            </div>
        </section>

        <section data-aria-label="<?php echo get_field( 'section_7_label' ); ?>" class="section">
            <div class="home-form <?=(empty(get_field( 'screen6_logo' )))?'non-image':'';?>">
                <div class="container">
                    <div class="home-form__inner">
                        <div class="home-form__column">
                            <div class="home-form__form-title">
                                <?php if ( get_field( 'screen6_logo' ) ) : ?>
                                    <img class="home-form__form-logo" src="<?php the_field( 'screen6_logo' ); ?>" loading="lazy"/>
                                <?php endif ?>
                                <h2><span><?php the_field( 'screen6_title' ); ?></span></h2>
                            </div>
                            <div class="home-form__form">
                                <?php echo get_field( 'screen6_form' ); ?>
                            </div>

                            <?php if ( get_field( 'screen6_logo' ) ) : ?>
                                <div class="home-form__column">
                                    <div class="home-form__logo">
                                        <img src="<?php the_field( 'screen6_logo' ); ?>" loading="lazy"/>
                                    </div>
                                </div>
                            <?php endif ?>
                    </div>
                </div>
            </div>
        </section>

        <?php if(!empty(get_field('bottom_text'))) { ?>
            <section class="content-bottom__editor section">
                <div class="content-text">
                    <div class="container">
                        <?=get_field('bottom_text');?>
                    </div>
                </div>
            </section>
        <?php } ?>

        <section data-aria-label="<?php echo get_field( 'section_footer_label' ); ?>" class="section fp-auto-height">
            <?php get_template_part( 'components/footer' ); ?>
        </section>
    </main>
<?php
get_footer();

<?php
/**
 * Template Name: Career Page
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

    <main>
        <div class="career__page-title">
            <div class="container">
                <?php if (!empty(get_field('banner_page'))) : ?>
                    <?php get_template_part( 'components/acf-block/block_banner_page'); ?>
                <?php else : ?>
                    <h1>
                        <?php if ( get_field( 'custom_page_title' ) == 1 && get_field( 'page_title' ) ) : ?>
                            <?php the_field( 'page_title' ); ?>
                        <?php else : ?>
                            <?php the_title(); ?>
                        <?php endif; ?>
                    </h1>
                <?php endif; ?>
                                                            <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
            </div>
        </div>
        <div class="container">
            <?php if( get_field( 'preamble' ) ){ ?>
                <div class="career__preamble"><?php the_field( 'preamble' ); ?></div>
            <?php } ?>
            <div class="career__wrapper">
                <div class="career__column">
                    <?php if ( have_rows( 'jobs' ) ) : ?>
                        <div class="career__accordion">
                            <?php while ( have_rows( 'jobs' ) ) : the_row(); ?>
                                <div class="career__accordion-item">
                                    <div class="career__accordion-title" role="button"  tabindex="0" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="11" viewBox="0 0 18 11"><g><g><path fill="none" stroke="#2d332d" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M16 2L9 9"/></g><g><path fill="none" stroke="#2d332d" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M2 2l7 7"/></g></g></svg>
                                        <span><?php the_sub_field( 'job_title' ); ?></span>
                                    </div>
                                    <div class="career__accordion-content">
                                        <div class="career__accordion-text"><?php the_sub_field( 'description' ); ?></div>
                                        <?php if( get_sub_field( 'file_submission_form' ) ){ ?>
                                            <div class="career__accordion-form"><?php echo do_shortcode(get_sub_field( 'file_submission_form' )); ?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="career__column">
                    <?php if ( have_rows( 'reviews' ) ) : ?>
                        <div class="career__reviews swiper slider custom">
                            <div class="swiper-wrapper">
                                <?php while ( have_rows( 'reviews' ) ) : the_row(); ?>
                                    <div class="swiper-slide">
                                        <div class="career__reviews-item">
                                            <?php if ( get_sub_field( 'photo' ) ) : ?>
                                                <div class="career__reviews-image">
                                                    <div class="career__reviews-photo"><img src="<?php echo get_sub_field( 'photo' )['url']; ?>" alt="תמונת פרופיל של <?php echo get_sub_field( 'photo' )['alt']; ?>" /></div>
                                                    <div class="career__reviews-quote">"</div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="213" height="290" viewBox="0 0 213 290"><g><g><path fill="#2d332d" d="M7.122 289.333c-4.861 0-7.292-3.4-6.805-6.802l6.318-34.018c.972-5.348 3.403-7.777 8.748-8.262 32.074-2.915 64.148-5.832 115.66-5.832-30.617-43.251-72.408-94.277-124.896-154.052-.97-.972-1.456-2.43-1.456-4.376 0-13.605 10.204-49.568 17.009-69.978.973-1.943.973-2.43 2.916-2.916 3.403-1.458 7.773-2.43 8.748-2.43.973 0 1.458.487 1.943 1.46 1.944 4.372 5.832 13.605 9.232 17.006C64.467 43.92 196.65 212.065 211.229 239.765c.97 1.942.97 3.885.97 5.345 0 4.376-2.914 20.897-9.717 40.824-.487 2.914-2.918 3.4-6.317 3.4z"/></g></g></svg>
                                                </div>
                                            <?php endif ?>
                                            <div class="career__reviews-review">
                                                <div class="career__reviews-text"><?php the_sub_field( 'text' ); ?></div>
                                                <div class="career__reviews-name"><?php the_sub_field( 'name' ); ?></div>
                                                <div class="career__reviews-position"><?php the_sub_field( 'position' ); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                            <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    <?php endif; ?>  
                </div>
            </div>
        </div>
        <?php if ( have_rows( 'ticker' ) ) : ?>
            <div class="contact-page__tiker">
                <div class="contact-page__tiker-wrapper">
                    <p>
                    <?php while ( have_rows( 'ticker' ) ) : the_row(); ?>
                        <span><?php the_sub_field( 'text' ); ?></span>
                    <?php endwhile; ?>
                    </p>
                     <p>
                    <?php while ( have_rows( 'ticker' ) ) : the_row(); ?>
                        <span><?php the_sub_field( 'text' ); ?></span>
                    <?php endwhile; ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </main>
<?php
get_footer();

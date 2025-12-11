<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sarfati
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-grid__item'); ?>>
    <div class="post-grid__item-inner">
        <?php if( get_field( 'city' ) ){ ?>
            <div class="post-grid__city"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g><g><g><path fill="#2a61f6" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/><path fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width=".5" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/></g><g><path fill="#2a61f6" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/><path fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width=".5" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/></g></g></g></svg><strong><?php the_field( 'city' ); ?></strong></div>
        <?php } ?>
        <h2 class="post-grid__item-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="post-grid__item-excerpt">
            <?php echo wp_trim_words( get_field('content'), 35 ); ?>
        </div>
        <?php if( get_field( 'amount_of_units' ) || get_field( 'architect' ) ){ ?>

            <div class="post-grid__count"> <?php if( get_field( 'architect' ) ){ ?> <span><?php echo esc_attr__( 'Architect', 'sarfati' ); ?> <strong><?php the_field( 'architect' ); ?></strong></span> <?php } ?> <?php if( get_field( 'amount_of_units' ) ){ ?> <span> <?php echo esc_attr__( 'Number of units', 'sarfati' ); ?> <strong><?php the_field( 'amount_of_units' ); ?></strong></span> <?php } ?> </div>


        <?php } ?>
        <div class="post-grid__more"><a aria-label="<?php the_title(); ?> מעבר לפרוייקט" href="<?php the_permalink(); ?>"><?php echo esc_attr( sprintf( __( 'View project', 'sarfati' ), get_the_title() ) ); ?><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line></g></svg></a></div>
    </div>
    <div class="post-grid__item-image">
        <?php if ( get_field( 'content_gallery' ) ) :  ?>
            <div id="article-content_gallery<?php the_ID(); ?>" class="article-content_gallery swiper slider custom">
                <div class="swiper-wrapper">
                    <?php foreach ( get_field( 'content_gallery' ) as $content_gallery_image ): ?>
                        <div class="swiper-slide">
                            <a role="button" aria-haspopup="true" rel="gallery<?php echo $args['galleryCount']; ?>" href="<?php echo esc_url( $content_gallery_image['sizes']['large'] ); ?>" data-fancybox="gallery<?php echo $args['galleryCount']; ?>">
                                <img src="<?php echo esc_url( $content_gallery_image['sizes']['large'] ); ?>" />
                                <?php if( $content_gallery_image['caption'] || $content_gallery_image['description'] ){ ?>
                                   <?php
// Get current WPML language robustly
$lang = apply_filters('wpml_current_language', null);
if ( ! $lang && defined('ICL_LANGUAGE_CODE') ) {
  $lang = ICL_LANGUAGE_CODE;
}
$lang = strtolower( (string) $lang ); // e.g. 'en', 'en-us', 'en-gb'
$is_en = in_array($lang, ['en','en-us','en-gb'], true);
?>

<?php if ( $is_en ) : ?>
  <div class="slider__caption">
    <span><?php echo esc_html__( 'For illustration purposes only', 'sarfati' ); ?></span>
  </div>
<?php else : ?>
  <div class="slider__caption">
    <?php if ( !empty($content_gallery_image['caption']) ) : ?>
      <p><?php echo esc_html( $content_gallery_image['caption'] ); ?></p>
    <?php endif; ?>
    <?php if ( !empty($content_gallery_image['description']) ) : ?>
      <span><?php echo esc_html( $content_gallery_image['description'] ); ?></span>
    <?php endif; ?>
  </div>
<?php endif; ?>
                                <?php } ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                <div class="swiper-pagination"></div>
            </div>
            <script>
                jQuery(document).ready(function(e){
                    new Swiper('#article-content_gallery<?php the_ID(); ?>', {
                        loop: false,
                        // centeredSlides: true,
                        slidesPerView: 1,
                        speed: 700,
                        mousewheel: false,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        a11y: {
                            prevSlideMessage: 'שקופית קודמת',
                            nextSlideMessage: 'שקופית הבאה',
                            slideRole: false,
                            slideLabelMessage: false
                        },
                        grabCursor: true,
                        pagination: {
                            el: '.swiper-pagination',
                            type: 'bullets',
                            clickable: true,
                            renderBullet: function (index, className) {
                                return `<span class="${className}" aria-label="מעבר לשקופית ${index + 1}"></span>`
                            },
                        },
                        spaceBetween : 20,
                        breakpoints :{
                            768:{
                                spaceBetweenSlides: 20
                            }
                        },
                        on: {
                            init: function () {
                            this.slides.forEach(function (slide, index) {
                                slide.setAttribute('aria-label', 'הדמייה ' + (index + 1) + ' מתוך ' + this.slides.length);
                            }, this);
                            },
                            slideChange: function () {
                            this.slides.forEach(function (slide, index) {
                                slide.setAttribute('aria-label', 'הדמייה ' + (index + 1) + ' מתוך ' + this.slides.length);
                            }, this);
                            }
                        },
                    });

                    // Fancybox.bind('[data-fancybox="gallery<?php echo $args['galleryCount']; ?>"]', {
                    //     Toolbar: {
                    //     display: {
                    //         left: [],
                    //         middle: [],
                    //         right: ["close"],
                    //     },
                    //     },
                    // }); 
                });
            </script>
        <?php endif; ?>
    </div>
</article>
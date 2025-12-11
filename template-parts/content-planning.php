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
            <span><?php the_title(); ?></span>
        </h2>
        <div class="post-grid__item-excerpt">
            <?php echo wp_trim_words( get_field('content'), 47 ); ?>
        </div>
        <?php if( get_field( 'amount_of_units' ) || get_field( 'architect' ) ){ ?>
            <div class="post-grid__count">
                <?php if( get_field( 'architect' ) ){ ?>
                    <span><?php echo esc_html__( 'אדריכל', 'sarfati' ); ?> <strong><?php the_field( 'architect' ); ?></strong></span>
                <?php } ?>
                <?php if( get_field( 'amount_of_units' ) ){ ?>
                    <span><?php echo esc_html__( 'כמות יחידות', 'sarfati' ); ?> <strong><?php the_field( 'amount_of_units' ); ?></strong></span>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
    <div class="post-grid__item-image">
        <?php if ( get_field( 'content_gallery' ) ) :  ?>
            <div id="article-content_gallery<?php the_ID(); ?>" class="article-content_gallery swiper slider custom">
                <div class="swiper-wrapper">
                    <?php foreach ( get_field( 'content_gallery' ) as $content_gallery_url ): ?>
                        <div class="swiper-slide">
                            <a href="javascript:void(0)">
                                <img src="<?php echo esc_url( $content_gallery_url ); ?>" />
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
                        // loop: true,
                        // centeredSlides: true,
                        slidesPerView: 1,
                        speed: 700,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        mousewheel: false,
                        grabCursor: true,
                        pagination: {
                            el: '.swiper-pagination',
                            type: 'bullets',
                            clickable: true
                        },
                        spaceBetween : 20,
                        breakpoints :{
                            768:{
                                spaceBetweenSlides: 20
                            }
                        },
                    });
                });
            </script>
        <?php endif; ?>
    </div>
</article>
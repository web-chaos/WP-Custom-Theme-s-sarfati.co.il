<?php /* Template Name: Special */ ?>
<?php get_header(); ?>

<?php
$buttons_color = get_field('buttons_color');
$light_color = get_field('light_color');
$dark_color = get_field('dark_color');
?>
	<section class="single-project__mainslider special_section1">
        <div class="single-project__mainslider-content">
            <div class="container">
                <div class="single-project__mainslider-inner entry-content">
                    <div class="page-header">

                        <?php $logo_section1 = get_field( 'logo_section1' ); if ($logo_section1) { ?>
                            <div class="special_section1 special_section1__logo"><img src="<?php echo $logo_section1['url']; ?>" alt="<?php echo $logo_section1['alt']; ?>"></div>
                        <?php } ?>
                        <h1 class="page-title"><?php the_field( 'title_section1' ); ?></h1>
                        <?php if( get_field( 'description_section1' ) ){ ?>
                            <div class="single-project__mainslider-preamble"><?php the_field( 'description_section1' ); ?></div>
                        <?php } ?>
                        <?php if( get_field( 'button_section1' ) ){ $button_section1 = get_field( 'button_section1' ); ?>
                            <?php $button_section1 = get_field( 'button_section1' ); ?>
                            <?php if ( $button_section1 ) : ?>
                                <a class="button" href="<?php echo esc_url( $button_section1['url'] ); ?>" target="<?php echo esc_attr( $button_section1['target'] ); ?>" style="background-color: <?php echo $buttons_color;?>;"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg><?php echo esc_html( $button_section1['title'] ); ?></a>
                            <?php endif; ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
		<?php $main_gallery_images = get_field( 'gallery_section1' ); ?>
		<?php if ( $main_gallery_images ) :  ?>
			<div id="single-project__mainslider" class="swiper slider">
				<div class="swiper-wrapper">
					<?php foreach ( $main_gallery_images as $main_gallery_image ): ?>
						<div class="swiper-slide">
							<img src="<?php echo esc_url( $main_gallery_image['sizes']['large'] ); ?>" />
							<?php if( $main_gallery_image['caption'] || $main_gallery_image['description'] ){ ?>
								<div class="slider__caption">
									<?php if( $main_gallery_image['caption'] ){ ?>
										<p><?php echo esc_html( $main_gallery_image['caption'] ); ?></p>
									<?php } ?>
									<?php if( $main_gallery_image['description'] ){ ?>
										<span><?php echo esc_html( $main_gallery_image['description'] ); ?></span>
									<?php } ?>
								</div>
							<?php } ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="container">
				<div class="swiper-button-next" ><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
				<div class="swiper-counter"></div>
                <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
				</div>
			</div>
		<?php endif; ?>
        <a class="single-post__scroll" href="#single-post__info"><svg xmlns="http://www.w3.org/2000/svg" width="19" height="21" viewBox="0 0 19 21"><g><g><g><path fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M9.5 1.5v16"></path></g><g><path fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M16.5 11.5l-7 7"></path></g><g><path fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M2.5 11.5l7 7"></path></g></g></g></svg></a>
    </section>


	<section class="special_section2" style="background-color: <?php echo $light_color;?>;">
<div class="container">
	                    	                                            <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
		<div class="post-grid post-grid__marketing">
<article class='post-grid__item'>
    <div class="post-grid__item-inner">
    	<div class="special_section2__logo">
            <img src="<?php echo get_field('logo_section2')['url']; ?>" />
        </div>
        <div class="post-grid__item-excerpt special_section2__excerpt">
            <?php echo get_field('description_section2'); ?>
        </div>
    </div>
    <div class="post-grid__item-image">
        <?php if ( get_field( 'gallery_section2' ) ) :  ?>
            <div id="article-content_gallery" class="article-content_gallery swiper slider custom">
                <div class="swiper-wrapper">
                    <?php foreach ( get_field( 'gallery_section2' ) as $gallery_image ): ?>
                        <div class="swiper-slide">
                            <a href="<?php echo esc_url( $gallery_image['sizes']['large'] ); ?>" data-fancybox="gallery<?php echo $args['gallery'] ?>">
                                <img src="<?php echo esc_url( $gallery_image['sizes']['large'] ); ?>" />
                                <?php if( $gallery_image['caption'] || $gallery_image['description'] ){ ?>
                                    <div class="slider__caption">
                                        <?php if( $gallery_image['caption'] ){ ?>
                                            <p><?php echo esc_html( $gallery_image['caption'] ); ?></p>
                                        <?php } ?>
                                        <?php if( $gallery_image['description'] ){ ?>
                                            <span><?php echo esc_html( $gallery_image['description'] ); ?></span>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-button-next" style="background-color: <?php echo $buttons_color;?>;"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                <div class="swiper-button-prev"  style="background-color: <?php echo $buttons_color;?>;"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                <div class="swiper-pagination"></div>
            </div>
            <script>
                jQuery(document).ready(function(e){
                    new Swiper('#article-content_gallery', {
                        // loop: true,
                        // centeredSlides: true,
                        slidesPerView: 1,
                        speed: 700,
                        // preventInteractionOnTransition: true,
                        // mousewheel: false,
                        // grabCursor: true,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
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
</div>
            </div>



<div class="post-grid post-grid__marketing post-grid-special2">
	<div class="container">
	<article class='post-grid__item'>
		<div class="post-grid__item-image">
	    	<img src="<?php echo get_field('image_section3')['url']; ?>" />
	    </div>
	    <div class="post-grid__item-inner">
	        <div class="post-grid__item-excerpt special_section2__excerpt">
	            <?php echo get_field('description_section3'); ?>
	        </div>
	    </div>
	 </article>
	</div>
</div>



<div class="section2--banner">



<div id="article-content_gallery" class="article-content_gallery swiper slider custom">
                <div class="swiper-wrapper">

                <?php if ( have_rows( 'Banner_section3' ) ): ?>

                <?php $gallery = 0; while ( have_rows( 'Banner_section3' ) ) : the_row(); ?>

				<div class="swiper-slide">

					<div class="Banner_section3--block">
						<div class="Banner_section3--right" style="background-color: <?php echo $buttons_color;?>;">
							כתבו על <br>הפרויקט
						</div>
						<div class="Banner_section3--left">
							<div class="Banner_section3--left__logo"><img src="<?php echo get_sub_field('logo_banner')['url']; ?>"></div>
							<div class="Banner_section3--left__text"><?php echo get_sub_field('text_banner'); ?></div>
							<div class="Banner_section3--left__icon"><a href="<?php echo get_sub_field('link_banner'); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="59" height="44" viewBox="0 0 59 44" fill="none">
  <path d="M57.386 21.8516L4.02148 21.8516" stroke="black" stroke-width="3" stroke-linecap="square"/>
  <path d="M24.9867 40.9103L2.11621 21.8516" stroke="black" stroke-width="3" stroke-linecap="square"/>
  <path d="M24.9867 2.79297L2.11621 21.8517" stroke="black" stroke-width="3" stroke-linecap="square"/>
</svg></a></div>
						</div>
					</div>

				</div>

                <?php $gallery++; endwhile; ?>

        		<?php endif; ?>

                </div>

                <div class="swiper-pagination"></div>

                		<style type="text/css">

.section2--banner .slider .swiper-pagination .swiper-pagination-bullet {
	background-color: #fff;
}
			.section2--banner .slider .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active {
    background-color: <?php echo $dark_color;?>;
}

		</style>

</div>

</div>



	</section>


	<section class="special_section3" style="background-color: <?php echo $dark_color;?>;">

<div class="container">
		<div class="special_section3--row1">
			<div class="special_section3--row1__title">
				<h2><?php echo get_field('title_section4'); ?></h2>
				<img src="<?php echo get_field( 'logo_section4' )['url'];?>" alt="<?php echo get_field( 'logo_section4' )['alt'];?>">
			</div>
			<div class="special_section3--row1__icons">


				<?php if ( have_rows( 'icons_section5' ) ): ?>

	                <?php while ( have_rows( 'icons_section5' ) ) : the_row(); ?>

						<div class="icon_section3--block">
							<div class="icon_section3--block--icon">
								<img src="<?php echo get_sub_field( 'icon_icons' )['url'];?>" alt="<?php echo get_sub_field( 'icon_icons' )['alt'];?>">
							</div>
							<div class="icon_section3--block--title" style="color: <?php echo $light_color;?>;">
								<?php echo get_sub_field('text'); ?>
							</div>
						</div>

	                <?php endwhile; ?>

        		<?php endif; ?>


			</div>
		</div>

		<div class="special_section3--row2">
			<h2><?php echo get_field( 'title_section5' );?></h2>
			<?php echo get_field( 'description_section5' );?>
			<?php $additional_gallery_urls = get_field( 'gallery_section5' ); ?>
	<?php if ( $additional_gallery_urls ) :  ?>

		<style type="text/css">

.special_section3--row2 .slider .slick-dots li button {
    background-color: #fff;
}
			.special_section3--row2 .slick-slider .slick-arrow {
    background-color: <?php echo $buttons_color;?>;
}
.special_section3--row2 .slider .slick-dots {
    margin-top: 40rem;
}
		</style>
		<div class="additional-gallery additional-gallery__section">
				<div class="additional-gallery items items-desc js-slick-three-desc slider">
		            <div class="col">
		                <?php $i = 0; foreach ( $additional_gallery_urls as $additional_gallery_url ) :  ?>
		                    <?php setup_postdata( $post );
		                        if( $i > 0 and $i % 3 == 0) {
		                            echo '</div><div class="col">';
		                        }
		                    ?>
		                    <div class="item <?php if( $i % 3 == 0 ) echo 'active'; ?>">
								<img class="img" src="<?php echo $additional_gallery_url['url'] ; ?>" alt="" />
								<?php if( $additional_gallery_url['caption'] || $additional_gallery_url['description'] ){ ?>
									<div class="slider__caption">
										<?php if( $additional_gallery_url['caption'] ){ ?>
											<p><?php echo esc_html( $additional_gallery_url['caption'] ); ?></p>
										<?php } ?>
										<?php if( $additional_gallery_url['description'] ){ ?>
											<span><?php echo esc_html( $additional_gallery_url['description'] ); ?></span>
										<?php } ?>
									</div>
								<?php } ?>
		                    </div>
		                <?php  $i++; endforeach; ?>
		            </div>
		        </div>
			</div>
	        <div class="additional-gallery__mobile items items-mob js-slick-three-mob slider">
	            <?php foreach ( $additional_gallery_urls as $additional_gallery_url ) :  ?>
	                <div class="item">
	                    <img class="img" src="<?php echo esc_url( $additional_gallery_url['url'] ); ?>" alt="" />
	                    <?php if( $additional_gallery_url['caption'] || $additional_gallery_url['description'] ){ ?>
							<div class="slider__caption">
								<?php if( $additional_gallery_url['caption'] ){ ?>
									<p><?php echo esc_html( $additional_gallery_url['caption'] ); ?></p>
								<?php } ?>
								<?php if( $additional_gallery_url['description'] ){ ?>
									<span><?php echo esc_html( $additional_gallery_url['description'] ); ?></span>
								<?php } ?>
							</div>
						<?php } ?>
	                </div>
	            <?php endforeach; ?>
        </div>
	<?php endif; ?>
		</div>

</div>

	</section>


	<section class="special_section4" style="background-color: <?php echo $light_color;?>;">
		<div class="container">
			<div class="row">
				<div class="special_section4--right"><img src="<?php echo get_field( 'logo_section6' )['url'];?>" alt="<?php echo get_field( 'logo_section6' )['alt'];?>"></div>
				<div class="special_section4--left"><h2><?php echo get_field( 'titile_section6' );?></h2><?php echo get_field( 'description_section6' );?></div>
			</div>
		</div>
	</section>


	<section class="special_section5 single-page__contactform" style="background-color: <?php echo $dark_color;?>;">
<style type="text/css">
		.special_section5 .wpcf7 form input[type="submit"] {
    background-color: <?php echo $buttons_color;?>;
}
.special_section5 .wpcf7 form input[type="submit"]:hover {
	background-color: #2d332d;
}
</style>
		<div class="container">
			<div class="row special_section3--row5__title">
				<div class="special_section5--right"><h2><?php echo get_field( 'title_section7' );?></h2></div>
				<div class="special_section5--left"><img src="<?php echo get_field( 'logo_section7' )['url'];?>" alt="<?php echo get_field( 'logo_section7' )['alt'];?>"></div>
			</div>
			<div class="row">
				<?php echo do_shortcode(get_field( 'form_section7' )); ?>
			</div>
		</div>
	</section>


	<?php get_footer(); ?>
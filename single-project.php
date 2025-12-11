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
	<section class="single-project__mainslider">
		<div class="single-project__mainslider-content">
			<div class="container">
				<div class="single-project__mainslider-inner entry-content">
					<header class="page-header">

						<?php if (get_field('project_logo')) { ?> 

						<img src="<?php echo get_field('project_logo'); ?>" alt="<?php the_title(); ?>">

					<?php } ?>

						<h1 class="page-title"><?php the_title(); ?></h1>
						<?php if( get_field( 'after_title_text_preamble' ) ){ ?>
							<div class="single-project__mainslider-preamble"><?php the_field( 'after_title_text_preamble' ); ?></div>
						<?php } ?>
						<div class="single-project__mainslider-meta">
							<?php if( get_field( 'address' ) || get_field( 'city' ) ){ ?>
							<span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g><g><g><path fill="#fff" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/><path fill="none" stroke="#fff" stroke-miterlimit="20" stroke-width=".5" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/></g><g><path fill="#fff" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/><path fill="none" stroke="#fff" stroke-miterlimit="20" stroke-width=".5" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/></g></g></g></svg><strong><?php if (get_field( 'address' )) {?> <?php the_field( 'address' ); ?>,<?php } ?><?php the_field( 'city' ); ?></strong></span>
							<?php } ?>
							<?php if( get_field( 'architect' ) ){ ?>
							<span><?php echo esc_attr__( 'Architect', 'sarfati' ); ?> <strong> <?php the_field( 'architect' ); ?></strong></span>
							<?php } ?>
							<?php if( get_field( 'amount_of_units' ) ){ ?>
							<span><?php echo esc_attr__( 'Number of units', 'sarfati' ); ?> <strong> <?php the_field( 'amount_of_units' ); ?></strong></span>
							<?php } ?>
						</div>
					</header>
				</div>
			</div>
		</div>
		<?php $main_gallery_images = get_field( 'main_gallery' ); ?>
		<?php if ( $main_gallery_images ) :  ?>
			<div id="single-project__mainslider" class="swiper slider">
				<div class="swiper-wrapper">
					<?php foreach ( $main_gallery_images as $main_gallery_image ): ?>
						<div class="swiper-slide">
							<img src="<?php echo esc_url( $main_gallery_image['sizes']['large'] ); ?>" />
							<?php if( $main_gallery_image['caption'] || $main_gallery_image['description'] ){ ?>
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
    <?php if ( !empty($main_gallery_image['caption']) ) : ?>
      <p><?php echo esc_html( $main_gallery_image['caption'] ); ?></p>
    <?php endif; ?>
    <?php if ( !empty($main_gallery_image['description']) ) : ?>
      <span><?php echo esc_html( $main_gallery_image['description'] ); ?></span>
    <?php endif; ?>
  </div>
<?php endif; ?>
							<?php } ?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="container">
				<div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
				<div class="swiper-counter"></div>
                <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
				</div>
			</div>
		<?php endif; ?>
		<a href="#single-post__info" class="single-post__scroll"><svg xmlns="http://www.w3.org/2000/svg" width="19" height="21" viewBox="0 0 19 21"><g><g><g><path fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M9.5 1.5v16"></path></g><g><path fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M16.5 11.5l-7 7"></path></g><g><path fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M2.5 11.5l7 7"></path></g></g></g></svg></a>
	</section>
	<section class="single-post__wrapper" id="single-post__info">
		<div class="container">
									                                            <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
			<div class="single-post__wrapper-inner">
				<div class="single-post__wrapper-column">
					<div class="single-post__wrapper-content">
						<?php if( get_field( 'description_of_the_city' ) ){ ?>
							<div class="single-post__wrapper---city-description"><?php the_field( 'description_of_the_city' ); ?></div>
						<?php } ?>
						<?php if( get_field( 'youtube_video_link' ) ){ ?>
							<div class="single-post__youtube-link">
								<a data-fancybox="video" href="<?php the_field( 'youtube_video_link' ); ?>" aria-label="<?php esc_attr_e( 'Watch the video', 'sarfati' ); ?>">
									<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"><defs><clipPath id="n5s8a"><path fill="#2A61F6" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z"></path></clipPath></defs><g><g><path class="stroke" fill="none" stroke="#2A61F6" stroke-miterlimit="20" stroke-width="4" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z" clip-path="url(&quot;#n5s8a&quot;)"></path></g><g><path class="fill" fill="#2A61F6" d="M25.764 36.715v-13.43L37.394 30zm13.88-7.53L25.193 20.84a.849.849 0 0 0-.89 0c-.292.169-.42.48-.42.816v16.689c0 .336.128.647.42.815a.85.85 0 0 0 .445.126.895.895 0 0 0 .458-.126l14.446-8.345A.938.938 0 0 0 40.12 30a.944.944 0 0 0-.474-.815z"></path></g></g></svg>
									<?php esc_attr_e( 'Watch the video', 'sarfati' ); ?>
								</a>
							</div>
						<?php } ?>
						<hr aria-hidden="true">
						<?php the_field( 'content' ); ?>
					</div>
				</div>
				<div class="single-post__wrapper-column">
					<?php $content_gallery_images = get_field( 'content_gallery' ); ?>
					<?php if ( $content_gallery_images ) :  ?>
						<div id="content_gallery" class="swiper slider custom">
							<div class="swiper-wrapper">
								<?php foreach ( $content_gallery_images as $content_gallery_image ): ?>
									<div class="swiper-slide">
										<a href="<?php echo esc_url( $content_gallery_image['sizes']['large'] ); ?>" data-fancybox='gallery'>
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
    <?php if ( !empty($main_gallery_image['caption']) ) : ?>
      <p><?php echo esc_html( $main_gallery_image['caption'] ); ?></p>
    <?php endif; ?>
    <?php if ( !empty($main_gallery_image['description']) ) : ?>
      <span><?php echo esc_html( $main_gallery_image['description'] ); ?></span>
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
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php if ( get_field( 'iframe_or_image' ) != 1 && get_field( 'full_image' ) )  { ?>
		<section class="single-post__full-image"><img src="<?php the_field( 'full_image' ); ?>" loading="lazy"/></section>
	<?php } ?>
	
	<!-- video -->

	<?php $additional_gallery_urls = get_field( 'additional_gallery' ); ?>
	<?php if ( $additional_gallery_urls ) :  ?>
		<div class="additional-gallery additional-gallery__section">
			<div class="container">
				<?php if( get_field( 'additional_gallery_title' ) ){ ?>
					<h2 class="additional-gallery__title"><?php the_field( 'additional_gallery_title' ); ?></h2>	
				<?php } ?>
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
    <?php if ( !empty($additional_gallery_url['caption']) ) : ?>
      <p><?php echo esc_html( $additional_gallery_url['caption'] ); ?></p>
    <?php endif; ?>
    <?php if ( !empty($additional_gallery_url['description']) ) : ?>
      <span><?php echo esc_html( $additional_gallery_url['description'] ); ?></span>
    <?php endif; ?>
  </div>
<?php endif; ?>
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
    <?php if ( !empty($additional_gallery_url['caption']) ) : ?>
      <p><?php echo esc_html( $additional_gallery_url['caption'] ); ?></p>
    <?php endif; ?>
    <?php if ( !empty($additional_gallery_url['description']) ) : ?>
      <span><?php echo esc_html( $additional_gallery_url['description'] ); ?></span>
    <?php endif; ?>
  </div>
<?php endif; ?>
						<?php } ?>
	                </div>
	            <?php endforeach; ?>
	        </div>
        </div>
	<?php endif; ?>
	<?php if ( get_field( 'show_link_column_right' ) == 1 || get_field( 'show_link_column' ) == 1 ) { ?>
		<div class="single-page__twocolumns">
			<div class="container">
				<div class="single-page__twocolumn--inner">
					<?php if ( have_rows( 'link_columns_right' ) ) : ?>
						<div class="single-page__twocolumn--column single-page__twocolumn--column-right">
								<?php while ( have_rows( 'link_columns_right' ) ) : the_row(); ?>
								<h3 class="single-page__twocolumns--title" style="font-weight: 300"><?php the_sub_field( 'column_title' ); ?></h3>
									<?php if ( have_rows( 'links_list' ) ) : ?>
										<ul>
											<?php while ( have_rows( 'links_list' ) ) : the_row(); ?>
												<?php $link = get_sub_field( 'link' ); ?>
												<?php if ( $link ) : ?>
													<li>
														<a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" aria-label="<?php echo esc_html( $link['title'] ); ?> מעבר לקובץ pdf">
															<svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.829" viewBox="0 0 19.414 16.829"><g id="Сгруппировать_168" data-name="Сгруппировать 168" transform="translate(1014.414 -1861.586) rotate(90)"><line id="Линия_2" data-name="Линия 2" y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/><line id="Линия_12" data-name="Линия 12" x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/><line id="Линия_13" data-name="Линия 13" x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/></g></svg>
															<span><?php echo esc_html( $link['title'] ); ?></span>
														</a>
													</li>
												<?php endif; ?>
											<?php endwhile; ?>
										</ul>
									<?php endif; ?>
							<?php endwhile; ?>
						</div>	
					<?php endif; ?>
					<?php if ( have_rows( 'link_columns' ) ) : ?>
						<div class="single-page__twocolumn--column single-page__twocolumn--column-left">
								<?php while ( have_rows( 'link_columns' ) ) : the_row(); ?>
								<h3 class="single-page__twocolumns--title" style="font-weight: 300"><?php the_sub_field( 'column_title' ); ?></h3>
								<div class="single-page__twocolumns--inner-columns">
									<?php if ( have_rows( 'links_list_right' ) ) : ?>
										<ul>
											<?php while ( have_rows( 'links_list_right' ) ) : the_row(); ?>
												<?php $link = get_sub_field( 'link' ); ?>
												<?php if ( $link ) : ?>
													<li>
														<a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" aria-label="<?php echo esc_html( $link['title'] ); ?> מעבר לקובץ pdf">
															<svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.829" viewBox="0 0 19.414 16.829"><g id="Сгруппировать_168" data-name="Сгруппировать 168" transform="translate(1014.414 -1861.586) rotate(90)"><line id="Линия_2" data-name="Линия 2" y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/><line id="Линия_12" data-name="Линия 12" x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/><line id="Линия_13" data-name="Линия 13" x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/></g></svg>
															<span><?php echo esc_html( $link['title'] ); ?></span>
														</a>
													</li>
												<?php endif; ?>
											<?php endwhile; ?>
										</ul>
									<?php endif; ?>
									<?php if ( have_rows( 'links_list' ) ) : ?>
										<ul>
											<?php while ( have_rows( 'links_list' ) ) : the_row(); ?>
												<?php $link = get_sub_field( 'link' ); ?>
												<?php if ( $link ) : ?>
													<li>
														<a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank">
															<svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.829" viewBox="0 0 19.414 16.829"><g id="Сгруппировать_168" data-name="Сгруппировать 168" transform="translate(1014.414 -1861.586) rotate(90)"><line id="Линия_2" data-name="Линия 2" y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/><line id="Линия_12" data-name="Линия 12" x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/><line id="Линия_13" data-name="Линия 13" x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"/></g></svg>
															<span><?php echo esc_html( $link['title'] ); ?></span>
														</a>
													</li>
												<?php endif; ?>
											<?php endwhile; ?>
										</ul>
									<?php endif; ?>
							</div>
							<?php endwhile; ?>
						</div>	
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php } ?>
	<?php if ( get_field( 'iframe_or_image' ) == 1 && get_field( 'iframe_code' ) ) { ?>
		<section class="single-post__iframe"><?php the_field( 'iframe_code' ); ?></section>
	<?php } ?>
	<?php if ( get_field( 'image_map' ) == 1 ) : ?>
		<div class="single-post__image--map">
			<div class="container">
				<a data-fancybox href="<?php if ( get_field( 'image_map_thumbnail' ) ) the_field( 'image_map_thumbnail' ); ?>">
					<?php if ( get_field( 'image_map_thumbnail' ) ) { ?>
						<img src="<?php the_field( 'image_map_thumbnail' ); ?>">
					<?php } ?>
					<span>
						<?php the_field( 'image_map_text' ); ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g id="Сгруппировать_1662" data-name="Сгруппировать 1662" transform="translate(44.414 1.414) rotate(90)"><line id="Линия_2" data-name="Линия 2" y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line id="Линия_12" data-name="Линия 12" x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line id="Линия_13" data-name="Линия 13" x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg>
					</span>
				</a>
			</div>
		</div>
	<?php endif; ?>
<?php if ( get_field( 'contact_form' ) ) : ?>
  <section class="single-page__contactform">
    <div class="container">
      <div class="single-page__contactform-title">
        <?php
        $title = get_field( 'contact_form_title' );
        if ( $title ) {
          echo wp_kses_post( $title );
        } else {
          // ברירת מחדל מתורגמת (עם <strong>)
          echo wp_kses_post( __( 'Are you interested in learning about <strong>developments currently being marketed?</strong>', 'sarfati' ) );
        }
        ?>
      </div>

      <?php
      // אם בשדה נשמר שורטקוד של CF7, עדיף לעבד אותו:
      $form = get_field( 'contact_form' );
      echo ( has_shortcode( $form, 'contact-form-7' ) ) ? do_shortcode( $form ) : $form;
      ?>
    </div>
  </section>
<?php endif; ?>

<section class="section-pagination">
  <div class="container">
    <div class="section-pagination__wrapper">
      <div>
        <?php previous_post_link( '%link', esc_html__( 'Previous project', 'sarfati' ) ); ?>
      </div>
      <div>
        <?php next_post_link( '%link', esc_html__( 'Next project', 'sarfati' ) ); ?>
      </div>
    </div>
  </div>
</section>

	

<?php
get_footer();

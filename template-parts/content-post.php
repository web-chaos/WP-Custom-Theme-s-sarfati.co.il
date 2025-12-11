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
	<div class="post-grid__item-image">
		<a href="<?php ( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) ? the_field( 'youtube_link' ) : the_permalink(); ?>" tabindex="-1" aria-hidden="true" role="presentation" <?php if( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) echo 'data-fancybox'; ?>>
			<img src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" loading="lazy">
		</a>
<?php 
    $tags = get_the_terms(get_the_ID(), 'post_tag');
    
    if ( $tags && !is_wp_error($tags) ) {
        $i = 0;
        $len = count($tags); ?>
        <span class="post-grid__item-category">
            <?php 
                foreach ($tags as $tag) { 
                    echo $tag->name;
                    if ($i != $len - 1) echo ', '; 
                    $i++;
                }
            ?>
        </span>
    <?php } ?>
	</div>
	<div class="post-grid__item-inner">
		<div class="post-grid__item--inner">
			<div class="post-grid__item-title" role="heading" aria-level="2">
				<a href="<?php ( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) ? the_field( 'youtube_link' ) : the_permalink(); ?>" <?php if( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) echo 'data-fancybox'; ?>><?php the_title(); ?></a>
			</div>
			<div class="post-grid__item-excerpt">
				<?php echo wp_trim_words( get_field('content'), 12 ); ?>
			</div>
		</div>
		<?php if ( get_field( 'logo' ) ) : ?>
			<div class="post-grid__item-logo"><img src="<?php echo get_field( 'logo' )['url']; ?>" alt="לוגו <?php echo get_field( 'logo' )['alt']; ?>" /></div>
		<?php endif ?>
		<a href="<?php echo ( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) 
                ? esc_url( get_field( 'youtube_link' ) ) 
                : esc_url( get_permalink() ); ?>" 
   <?php if( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) echo 'data-fancybox'; ?> 
   class="post-grid__item-more"
   aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'sarfati' ), get_the_title() ) ); ?>">
   
   <svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828">
      <g transform="translate(1014.414 -1861.586) rotate(90)">
         <line y2="16" transform="translate(1870 996)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"/>
         <line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"/>
         <line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"/>
      </g>
   </svg>

   <?php 
   if ( get_field( 'video' ) == 1 && get_field( 'youtube_link' ) ) {
       echo esc_html__( 'Watch', 'sarfati' );   // Watch
   } else {
       echo esc_html__( 'Read more', 'sarfati' ); // Read more
   }
   ?>
</a>

	</div>
</article>


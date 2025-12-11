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
        <a href="javascript:void(0)">
            <img src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" title="<?php the_title(); ?>" loading="lazy">
        </a>
    </div>
    <div class="post-grid__item-inner">
        <?php if( get_field( 'city' ) ){ ?>
            <div class="post-grid__city"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g><g><g><path fill="#2a61f6" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/><path fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width=".5" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/></g><g><path fill="#2a61f6" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/><path fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width=".5" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/></g></g></g></svg><strong><?php the_field( 'city' ); ?> </strong> 
<?php if( get_field( 'type' ) ){ ?>
 | <?php echo get_field( 'type' );?>
<?php } ?>

            </div>
        <?php } ?>
        <h2 class="post-grid__item-title">
            <span><?php the_title(); ?></span>
        </h2>
        <?php if( get_field( 'amount_of_units' ) ){ ?>
            <div class="post-grid__count"><?php echo esc_html__( 'כמות יחידות', 'sarfati' ); ?> <strong><?php the_field( 'amount_of_units' ); ?></strong></div>
        <?php } ?>
    </div>
</article>
<div class="banner-page-custom">
    <div class="banner__page">
        <img src="<?=get_field('banner_page');?>" alt="<?php the_title(); ?>" />
        <h1>
            <?php if ( get_field( 'custom_page_title' ) == 1 && get_field( 'page_title' ) ) : ?>
                <?php the_field( 'page_title' ); ?>
            <?php else : ?>
                <?php the_title(); ?>
            <?php endif; ?>
        </h1>
    </div>
</div>
<section id="block_title_text_image" class="block-title-text-image">
    <div class="container">
        <div class="block-title-text-image-wrapper">
            <?php if(!empty(get_sub_field( 'image_block' ))) { ?>
                <div class="block-image">
                    <img src="<?php the_sub_field( 'image_block' ); ?>" alt="<?php the_sub_field( 'title' ); ?>">
                </div>
            <?php } ?>
            <div class="block-title-text">
                <?php if(!empty(get_sub_field( 'title' ))) { ?>
                    <div class="block-title">
                        <h2><?php the_sub_field( 'title' ); ?></h2>
                    </div>
                <?php } ?>
                <?php if(!empty(get_sub_field( 'content_block' ))) { ?>
                    <div class="block-text">
                        <?php the_sub_field( 'content_block' ); ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
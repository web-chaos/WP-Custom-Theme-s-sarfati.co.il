<section id="block_text_image_quote<?php echo $args["bcount"]; ?>" class="block_text_image_quote <?php if ( get_sub_field( 'margin_top' ) == 1 ) echo 'block_text_image_quote__marginTop'; if ( get_sub_field( 'margin_bottom' ) == 1 ) echo ' block_text_image_quote__marginBottom'; ?> ">

    <div class="container">

        <?php if ( get_sub_field( 'full_width_preamble' ) == 1 && get_sub_field( 'preamble_text' ) ) : ?>

            <div class="block_text_image_quote__preamble"><?php the_sub_field( 'preamble_text' ); ?></div>

        <?php endif; ?>

        <div class="block_text_image_quote__columnwrapper <?php if ( get_sub_field( 'column_revers' ) == 1 ) echo 'reverse' ?>">

            <?php if ( have_rows( 'column_2' ) ) : ?>

                <div class="block_text_image_quote__column block_text_image_quote__column-2">

                    <div>

                        <?php while ( have_rows( 'column_2' ) ) : the_row(); ?>

                            <?php if ( get_sub_field( 'image' ) ) : ?>

                                <?php $image = get_sub_field( 'image' ); ?>

                                <div class="block_text_image_quote__image">

                                    <img src="<?php echo $image['url']; ?>" loading="lazy" alt="<?php echo $image['alt']; ?>" />

                                </div>

                            <?php endif ?>

                            <?php if( get_sub_field( 'quote_text' ) ){ ?>

                                <blockquote class="block_text_image_quote__quote">

                                    <span>"</span>

                                    <p><?php the_sub_field( 'quote_text' ); ?></p>

                                    <strong><?php the_sub_field( 'quote_author' ); ?></strong>

                                </blockquote>

                            <?php } ?>

                        <?php endwhile; ?>

                    </div>

                </div>

            <?php endif; ?>

            <?php if ( have_rows( 'column_1' ) ) : ?>

                <div class="block_text_image_quote__column block_text_image_quote__column-1 entry-content">

                    <?php while ( have_rows( 'column_1' ) ) : the_row(); ?>

                        <?php if ( get_sub_field( 'custom_title' ) == 1 ) : ?>

                            <h2 class="block_text_image_quote__column-ctitle"><?php the_sub_field( 'custom_title_column' ); ?></h2>

                        <?php endif; ?>

                        <?php the_sub_field( 'text' ); ?>



                        <?php 

                            $video_file_popup = get_sub_field('video_file_popup');

                            $youtube_link = get_sub_field('youtube_link');

                        if ( $video_file_popup || $youtube_link ) : ?>

                            <div class="block_text_image_quote__column--popup">

                                <a href="<?php echo $video_file_popup ? $video_file_popup : ($youtube_link ? $youtube_link : ""); ?>" class="homescreen__link" data-fancybox=""><?php echo esc_html__( 'לצפייה בסרטון', 'sarfati' ); ?><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"><defs><clipPath id="n5s8a"><path fill="#fff" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z"></path></clipPath></defs><g><g><path class="stroke" fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width="4" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z" clip-path="url(&quot;#n5s8a&quot;)"></path></g><g><path class="fill" fill="#2a61f6" d="M25.764 36.715v-13.43L37.394 30zm13.88-7.53L25.193 20.84a.849.849 0 0 0-.89 0c-.292.169-.42.48-.42.816v16.689c0 .336.128.647.42.815a.85.85 0 0 0 .445.126.895.895 0 0 0 .458-.126l14.446-8.345A.938.938 0 0 0 40.12 30a.944.944 0 0 0-.474-.815z"></path></g></g></svg></a>

                            </div>

                        <?php endif; ?>

                        

                        <?php if ( get_sub_field( 'signature' ) == 1 ) : ?>

                            <div class="block_text_image_quote__signature">

                                <?php if ( get_sub_field( 'signature_image_1' ) ) : ?>

                                    <img src="<?php echo get_sub_field( 'signature_image_1' )['url']; ?>" alt="<?php echo get_sub_field( 'signature_image_1' )['alt']; ?>" />

                                <?php endif ?>

                                <?php if ( get_sub_field( 'signature_image_2' ) ) : ?>

                                    <img src="<?php echo get_sub_field( 'signature_image_2' )['url']; ?>" alt="<?php echo get_sub_field( 'signature_image_2' )['alt']; ?>" />

                                <?php endif ?>

                            </div>

                        <?php endif; ?>

                    <?php endwhile; ?>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>






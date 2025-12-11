<section id="block_text_with_slider" class="block_text_with_slider">

    <div class="container">

        <div class="block_text_with_slider__columnwrapper entry-content <?php if ( get_sub_field( 'column_revers' ) == 1 ) echo 'reverse'; ?>">

            <div class="block_text_with_slider__column block_text_with_slider__column-2">

                <h2 class="block_text_with_slider__title"><?php the_sub_field( 'custom_title' ); ?></h2>

                <div class="block_text_with_slider__text"><?php the_sub_field( 'text' ); ?></div>

            </div>

            <div class="block_text_with_slider__column block_text_with_slider__column-1">

                <?php $gallery_images = get_sub_field( 'gallery' ); ?>

                <?php if ( $gallery_images ) :  ?>

                    <div class="block_text_with_slider__slider slider swiper custom">

                        <div class="swiper-wrapper">
                            <?php foreach ( $gallery_images as $gallery_image ): ?>

                                <div class="swiper-slide">

                                    <?php if( $gallery_image['type'] === 'video' ){ ?>
                                        <a data-fancybox class="swiper-slide--video" href="<?php echo esc_url( $gallery_image['url'] ); ?>" aria-label="<?php echo esc_html( $gallery_image['alt'] ); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"><defs><clipPath id="n5s8a"><path fill="#fff" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z"></path></clipPath></defs><g><g><path class="stroke" fill="none" stroke="#fff" stroke-miterlimit="20" stroke-width="4" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z" clip-path="url(&quot;#n5s8a&quot;)"></path></g><g><path class="fill" fill="#fff" d="M25.764 36.715v-13.43L37.394 30zm13.88-7.53L25.193 20.84a.849.849 0 0 0-.89 0c-.292.169-.42.48-.42.816v16.689c0 .336.128.647.42.815a.85.85 0 0 0 .445.126.895.895 0 0 0 .458-.126l14.446-8.345A.938.938 0 0 0 40.12 30a.944.944 0 0 0-.474-.815z"></path></g></g></svg>
                                            <video autoplay muted>
                                                <source src="<?php echo esc_url( $gallery_image['url'] ); ?>" type="video/mp4">
                                            </video>
                                        </a>
                                    <?php } else { ?>
                                        <img src="<?php echo esc_url( $gallery_image['sizes']['large'] ); ?>" alt="<?php echo esc_attr( $gallery_image['alt'] ); ?>" />
                                    <?php } ?>
                                    <?php if( $gallery_image['caption'] || $gallery_image['description'] ) { ?>
                                        <p><strong><?php echo esc_html( $gallery_image['caption'] ); ?></strong> <?php echo esc_html( $gallery_image['description'] ); ?></p>
                                    <?php } ?>

                                </div>

                            <?php endforeach; ?>

                        </div>
                        <div class="swiper-button-next" aria-label="שקופית הבאה"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
                        <div class="swiper-button-prev" aria-label=""><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>

                        <div class="swiper-pagination"></div>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

                    
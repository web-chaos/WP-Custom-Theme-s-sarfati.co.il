<section id="gallery-block" class="gallery-slider">

    <?php $gallery_slider_urls = get_sub_field( 'gallery_slider' ); ?>

    <?php if ( $gallery_slider_urls ) :  ?>

        <div id="gallery-slider" class="swiper slider custom">

            <div class="swiper-wrapper">

                <?php foreach ( $gallery_slider_urls as $gallery_slider_url ): ?>

                    <div class="swiper-slide">

                        <div class="gallery-slider__item"><img src="<?php echo esc_url( $gallery_slider_url['url'] ); ?>" alt="<?php echo $gallery_slider_url['alt']; ?>" /></div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>

            <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>

        </div>

    <?php endif; ?>

</section>
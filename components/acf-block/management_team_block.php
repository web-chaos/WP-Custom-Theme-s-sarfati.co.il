<section id="management-team" class="management-team">

    <div class="container">

        <h2 class="management-team__title"><?php the_sub_field('management_team_block_title') ?></h2>

        <?php if ( have_rows( 'management_team' ) ) : ?>

        <div class="management-team__slider swiper slider custom">

            <div class="swiper-wrapper">

                <?php while ( have_rows( 'management_team' ) ) : the_row(); ?>

                    <div class="swiper-slide">

                        <div class="management-team__item">

                            <?php if ( get_sub_field( 'photo' ) ) : ?>

                                <div class="management-team__item-image">

                                    <img src="<?php echo get_sub_field( 'photo' )['url']; ?>" alt="<?php echo get_sub_field( 'photo' )['alt']; ?>" />

                                </div>

                            <?php endif ?>

                            <div class="management-team__item-text"><?php the_sub_field( 'text' ); ?></div>

                            <div class="management-team__item-name"><?php the_sub_field( 'name' ); ?></div>

                            <div class="management-team__item-position"><?php the_sub_field( 'position' ); ?></div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

            <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>

            <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>

            <div class="swiper-pagination"></div>

        </div>

        <?php endif; ?>

    </div>

</section>




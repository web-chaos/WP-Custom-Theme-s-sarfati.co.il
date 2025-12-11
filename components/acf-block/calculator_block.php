<section id="calculator_block" class="calculator_block <?php if ( get_sub_field( 'margin_top' ) == 1 ) echo ' calculator_block__marginTop'; ?>">

	<div class="container">

		<div class="calculator_block__wrapper <?php if ( get_sub_field( 'column_reverse' ) == 1 ) echo ' reverse'; ?>">

			<div class="calculator_block__column calculator_block__column-2">

				<?php if ( get_sub_field( 'image' ) ) : ?>

					<div class="calculator_block__image">

						<img src="<?php the_sub_field( 'image' ); ?>" />

					</div>

				<?php endif ?>

			</div>

			<div class="calculator_block__column calculator_block__column-1">

				<?php if ( have_rows( 'column' ) ) : ?>

					<div class="calculator_block__content">

						<?php while ( have_rows( 'column' ) ) : the_row(); ?>

							<?php if( get_sub_field( 'title' ) ){ ?>

							<h2 class="calculator_block__content-title"><?php the_sub_field( 'title', false, false ); ?></h2>

							<?php } ?>

							<?php if( get_sub_field( 'text' ) ){ ?>

							<div class="calculator_block__content-text"><?php the_sub_field( 'text' ); ?></div>

							<?php } ?>

							<?php $link = get_sub_field( 'link' ); ?>

							<?php if ( $link ) : ?>

								<div class="calculator_block__content-link">

									<a class="button" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>" aria-label="<?php echo esc_html( $link['title'] ); ?> -מעבר לאתר חיצוני נפתח בכרטיסייה חדשה">

										<svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg>

										<?php echo esc_html( $link['title'] ); ?>

									</a>

								</div>

							<?php endif; ?>

						<?php endwhile; ?>

					</div>

				<?php endif; ?>

			</div>

		</div>

	</div>

</section>









			

			
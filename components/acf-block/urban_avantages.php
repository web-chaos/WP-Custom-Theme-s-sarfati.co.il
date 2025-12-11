<section id="urban_advantages" class="urban_advantages">

	<div class="container">

		<div class="advantages__small-title"><?php the_sub_field( 'urban_small_title' ); ?></div>

		<h2 class="advantages__title"><?php the_sub_field( 'urban_title', false, false ); ?></h2>

		<div class="advantages__wrapper">

			<?php if ( have_rows( 'urban_advantages_block' ) ) : ?>

				<?php while ( have_rows( 'urban_advantages_block' ) ) : the_row(); ?>

					<div class="advantages__item">

						<div class="advantages__item-text">

							<?php the_sub_field( 'text' ); ?>

						</div>

						<?php if ( get_sub_field( 'icon' ) ) : ?>

							<div class="advantages__item-image">

								<img src="<?php the_sub_field( 'icon' ); ?>" />

							</div>

						<?php endif ?>

					</div>

				<?php endwhile; ?>

			<?php endif; ?>

		</div>

	</div>

</section>



















			

			
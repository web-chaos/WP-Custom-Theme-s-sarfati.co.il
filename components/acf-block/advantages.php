<section id="advantages" class="advantages <?php if ( get_sub_field( 'margin_top' ) == 1 ) echo 'advantages__margin_top'; ?> <?php if ( get_sub_field( 'margin_bottom' ) == 1 ) echo 'advantages__margin_bottom'; ?>">

	<div class="container">

		<h2 class="advantages__title"><?php the_sub_field( 'title', false, false ); ?></h2>

		<div class="advantages__wrapper">

			<?php if ( have_rows( 'advantages_block' ) ) : ?>

				<?php while ( have_rows( 'advantages_block' ) ) : the_row(); ?>

					<div class="advantages__item">

						<div class="advantages__item-text">

							<h3 class="advantages__item-title"><?php the_sub_field( 'title' ); ?></h3>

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



















			

			
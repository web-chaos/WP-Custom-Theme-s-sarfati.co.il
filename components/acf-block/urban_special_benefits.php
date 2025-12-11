<section class="urban_special_benefits">

	<div class="container">

		<div class="urban_special_benefits__title"><?php the_sub_field( 'urban_title' ); ?></div>

		<div class="urban_special_benefits__description"><?php the_sub_field( 'description' ); ?></div>

		<?php if ( have_rows( 'benefits' ) ) : ?>

			<div class="urban_special_benefits__grid">

				<?php while ( have_rows( 'benefits' ) ) : the_row(); ?>

					<div class="urban_special_benefits__item">

						<?php if ( get_sub_field( 'image' ) ) : ?>

							<div class="urban_special_benefits__item--image">

								<img src="<?php the_sub_field( 'image' ); ?>" />

							</div>

						<?php endif ?>

						<h3 class="urban_special_benefits__item--title">

							<?php the_sub_field( 'title' ); ?>

						</h3>

						<div class="urban_special_benefits__item--text">

							<?php the_sub_field( 'text' ); ?>

						</div>

					</div>

				<?php endwhile; ?>

			</div>

		<?php endif; ?>

	</div>

</section>
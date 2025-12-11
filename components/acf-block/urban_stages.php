<section class="urban-stage">

	<div class="container">

		<h2 class="urban-stage__title"><?php the_sub_field( 'urban_title' ); ?></h2>

		<?php if ( have_rows( 'stages' ) ) : ?>

			<div class="urban-stage__grid">

				<?php while ( have_rows( 'stages' ) ) : the_row(); ?>

					<div class="urban-stage__item">

						<?php if ( get_sub_field( 'icon' ) ) : ?>

							<div class="urban-stage__item--icon"><img src="<?php the_sub_field( 'icon' ); ?>" /></div>

						<?php endif ?>

						<div class="urban-stage__item--text"><?php the_sub_field( 'text' ); ?></div>

					</div>

				<?php endwhile; ?>

			</div>

		<?php endif; ?>

	</div>

</section>
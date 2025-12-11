<section id="standart-editor" class="standart-editor">

	<div class="container">

		<div class="standart-editor__content entry-content">

			<?php if ( get_sub_field( 'custom_title' ) == 1 && get_sub_field( 'custom_title_standart' ) ) : ?>

				<h2 class="standart-editor__ctitle"><?php echo get_sub_field( 'custom_title_standart', false, false ); ?></h2>

			<?php endif; ?>

			<?php the_sub_field( 'text' ); ?>

		</div>

	</div>

</section>
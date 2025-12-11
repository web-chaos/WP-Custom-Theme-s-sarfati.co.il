<section id="table_block" class="table_block <?php if ( get_sub_field( 'margin_top' ) == 1 ) echo 'table_block__margin_top'; ?> <?php if ( get_sub_field( 'margin_bottom' ) == 1 ) echo 'table_block__margin_bottom'; ?> <?php if ( get_sub_field( 'grey_background' ) == 1 ) echo 'table_block__grey_background'; ?>">
	<div class="container">
		<div class="table_block__wrapper">
			<div class="table_block__column">
				<?php if ( get_sub_field( 'image' ) ) : ?>
					<div class="table_block__image">
						<?php $image = get_sub_field( 'image' ); ?>
						<img src="<?php echo $image['url']; ?>" loading="lazy" alt="<?php echo $image['alt']; ?>"/>
					</div>
				<?php endif ?>
			</div>
			<div class="table_block__column">
				<h2 class="table_block__title"><?php the_sub_field( 'title' ); ?></h2>
				<div class="table_block__text"><?php the_sub_field( 'text' ); ?></div>
				<div class="table_block__table" role="table">
					<div class="table_block__table__head" role="rowgroup">
						<div class="table_block__table__head--row" role="row">
							
							<div class="table_block__table-column" role="columnheader"><?php echo esc_html__( 'סוג הליקוי', 'sarfati' ); ?></div>
							<div class="table_block__table-column" role="columnheader"><?php echo esc_html__( 'טווח אחריות ', 'sarfati' ); ?></div>
						</div>
					</div>
					<div class="table_block__table-body" role="rowgroup">
						<?php if ( have_rows( 'table' ) ) : ?>
							<?php while ( have_rows( 'table' ) ) : the_row(); ?>
								<div class="table_block__table-row" role="row">
									<span role="cell"><?php the_sub_field( 'the_type_of_impairment' ); ?></span>
									<span role="cell"><?php the_sub_field( 'range_of_responsibility' ); ?></span>
								</div>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
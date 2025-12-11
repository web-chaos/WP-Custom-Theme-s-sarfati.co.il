<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sarfati
 */

get_header();

$taxonomy_prefix = 'projects';
			$term_id = get_queried_object()->term_id;
			$term_id_prefixed = $taxonomy_prefix .'_'. $term_id;
?>

	<main id="primary" class="container">
		<?php
			$string =  get_the_archive_title();
			$words = explode(" ", $string ); 
			$last_two_word = implode(' ',array_splice($words, -1 )); 
			$except_last_two = implode(' ', $words);
			$page_title = $except_last_two.' <strong>'.$last_two_word.'</strong>'; 
		?>
		<header class="page-header">
												                                            <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
				<h1 class="page-title"><?php echo $page_title; ?></h1>
				<?php $description_after_content = get_field('description_after_content', $term_id_prefixed);?>
				<?php if ($description_after_content!=true) { ?>
					<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
				<?php } ?>
		</header>


        <?php if(!empty(get_field('main_branches_section', $term_id_prefixed)['add_branches'])) {
            $main_branches_section = get_field('main_branches_section', $term_id_prefixed); ?>
            <section class="section__main-branches">
                <?php if(!empty($main_branches_section['title_branches'])) { ?>
                    <div class="main-branches-title">
                        <h2><?=$main_branches_section['title_branches'];?></h2>
                    </div>
                <?php } ?>
                <div class="main-branches-content">
                    <?php foreach ($main_branches_section['add_branches'] as $add_branch) { ?>
                        <div class="item-branch-box">
                            <?php if(!empty($add_branch['photo'])) { ?>
                                <div class="item-branch-img">
                                    <img src="<?=$add_branch['photo'];?>" alt="item-branch-img" />
                                </div>
                            <?php } ?>
                            <?php if(!empty($add_branch['title'])) { ?>
                                <div class="item-branch-title">
                                    <p><?=$add_branch['title'];?></p>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </section>
        <?php } ?>
		

		<?php
			

			$taxonomy_type = get_field( 'taxonomy_template_type', $term_id_prefixed ); 
			if( $taxonomy_type == 'marketing' ) {
				$class_type = 'post-grid__marketing'; 
			} elseif( $taxonomy_type == 'planning' ) {
				$class_type = 'post-grid__planning'; 
			} elseif( $taxonomy_type == 'populated' ) {
				$class_type = 'post-grid__populated'; 
			} else {
				$class_type = ''; 
			} ?>

			<?php if ( have_posts() ) { ?>
				<?php 
                    $args = array('posts_per_page' => 50, 'post_type' => 'project', 'tax_query' => array(
                    array(
                        'taxonomy' => 'projects',
                        'field' => 'term_id',
                        'terms' => $term_id)
                    )
                );
                $query = new WP_Query( $args );?>
			<div class="post-grid <?php echo $class_type; ?>">
				<?php
					$galleryCount = 0;
					/* Start the Loop */
					while (  $query->have_posts() ) :
						$query->the_post();
						// marketing
						// planning
						// populated

						if( $taxonomy_type == 'marketing' ) {
							get_template_part( 'template-parts/content', 'marketing', array( 'galleryCount' => $galleryCount ) );
						} elseif( $taxonomy_type == 'planning' ) {
							get_template_part( 'template-parts/content', 'planning' );
						} elseif( $taxonomy_type == 'populated' ) {
							get_template_part( 'template-parts/content', 'populated' );
						} else {
							get_template_part( 'template-parts/content', 'post' ); 
						}
						$galleryCount++;
					endwhile; ?>
			<?php } ?>

			<?php if ($description_after_content==true) { ?>
					<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
				<?php } ?>
			</div>

            <?php if(!empty(get_field('bottom_text', $term_id_prefixed))) { ?>
                <section class="content-bottom__editor">
                    <div class="content-text">
                        <?=get_field('bottom_text', $term_id_prefixed);?>
                    </div>
                </section>
            <?php } ?>

<?php if ( get_field( 'contact_form' ) ) : ?>
  <section class="single-page__contactform">
    <div class="container">
      <div class="single-page__contactform-title">
        <?php
        $title = get_field( 'contact_form_title' );
        if ( $title ) {
          echo wp_kses_post( $title );
        } else {
          // ברירת מחדל מתורגמת (עם <strong>)
          echo wp_kses_post( __( 'Are you interested in learning about <strong>developments currently being marketed?</strong>', 'sarfati' ) );
        }
        ?>
      </div>

      <?php
      // אם בשדה נשמר שורטקוד של CF7, עדיף לעבד אותו:
      $form = get_field( 'contact_form' );
      echo ( has_shortcode( $form, 'contact-form-7' ) ) ? do_shortcode( $form ) : $form;
      ?>
    </div>
  </section>
<?php endif; ?>

	</main>

<?php
get_footer();

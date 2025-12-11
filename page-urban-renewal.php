<?php
/**
 * Template Name: Urban Renewal Page
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sarfati
 */

get_header();
?>

    <main>
        <div class="about-page__page-title">
            <div class="container">
                <?php if (!empty(get_field('banner_page'))) : ?>
                    <?php get_template_part( 'components/acf-block/block_banner_page'); ?>
                <?php else : ?>
                    <h1>
                        <?php if ( get_field( 'custom_page_title' ) == 1 && get_field( 'page_title' ) ) : ?>
                            <?php the_field( 'page_title' ); ?>
                        <?php else : ?>
                            <?php the_title(); ?>
                        <?php endif; ?>
                    </h1>
                <?php endif; ?>
                                                            <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
            </div>
        </div>
        <?php if ( have_rows( 'blocks' ) ): ?>
            <?php $block_count = 0; while ( have_rows( 'blocks' ) ) : the_row(); ?>
                <?php if ( get_row_layout() == 'block_text_image_quote' ) : ?>
                    <?php get_template_part( 'components/acf-block/block_text_image_quote', null, array( 'bcount' => $block_count ) ); ?>
                <?php elseif ( get_row_layout() == 'block_text_with_slider' ) : ?>
                    <?php get_template_part( 'components/acf-block/block_text_with_slider' ); ?>
                <?php elseif ( get_row_layout() == 'standart_editor' ) : ?>
                    <?php get_template_part( 'components/acf-block/standart_editor' ); ?>
                <?php elseif ( get_row_layout() == 'logo_gallery' ) : ?>
                    <?php get_template_part( 'components/acf-block/logo_gallery' ); ?>
                <?php elseif ( get_row_layout() == 'management_team_block' ) : ?>
                    <?php get_template_part( 'components/acf-block/management_team_block' ); ?>
                <?php elseif ( get_row_layout() == 'department_managers_block' ) : ?>
                    <?php get_template_part( 'components/acf-block/department_managers_block' ); ?>
                <?php elseif ( get_row_layout() == 'calculator_block' ) : ?>
                    <?php get_template_part( 'components/acf-block/calculator_block' ); ?>
                <?php elseif ( get_row_layout() == 'table_block' ) : ?>
                    <?php get_template_part( 'components/acf-block/table_block' ); ?>
                <?php elseif ( get_row_layout() == 'advantages' ) : ?>
                    <?php get_template_part( 'components/acf-block/advantages' ); ?>
                <?php elseif ( get_row_layout() == 'urban_avantages' ) : ?>
                    <?php get_template_part( 'components/acf-block/urban_avantages' ); ?>
                <?php elseif ( get_row_layout() == 'urban_stages' ) : ?>
                    <?php get_template_part( 'components/acf-block/urban_stages' ); ?>
                <?php elseif ( get_row_layout() == 'urban_why_choose_us' ) : ?>
                    <?php get_template_part( 'components/acf-block/urban_why_choose_us' ); ?>
                <?php elseif ( get_row_layout() == 'urban_special_benefits' ) : ?>
                    <?php get_template_part( 'components/acf-block/urban_special_benefits' ); ?>
                <?php endif; ?>
            <?php $block_count++; endwhile; ?>
        <?php endif; ?>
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

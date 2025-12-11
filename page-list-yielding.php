<?php
/**
 * Template Name: Projects Yealding Page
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

    <main id="primary" class="container">
        <?php
            $string =  get_the_title();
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
            <?php if ( get_field( 'page_logo' ) ) { ?>
                <div class="page-header__logo" role="heading" aria-level="1">
                    <img src="<?php echo get_field( 'page_logo' )['url']; ?>" alt="<?php echo get_field( 'page_logo' )['alt']; ?>" />
                </div>
            <?php } else { ?>
                <h1 class="page-title"><?php echo $page_title; ?></h1>
            <?php } ?>
            <?php if( get_field( 'page_description' ) ){ ?>
                <div class="archive-description"><?php the_field( 'page_description' ); ?></div>
            <?php } ?>
        </header>
        

        <?php if ( have_rows( 'projects_list' ) ): ?>
            <div class="post-grid post-grid__marketing">
                <?php $gallery = 0; while ( have_rows( 'projects_list' ) ) : the_row(); ?>
                    <?php if ( get_row_layout() == 'lists' ) :
                        get_template_part( 'template-parts/content', 'project-list', array('gallery' => $gallery, ) );        
                    endif; ?>
                <?php $gallery++; endwhile; ?>
            </div>
        <?php endif; ?>
        <?php if(!empty(get_field('bottom_text'))) { ?>
            <section class="content-bottom__editor">
                <div class="content-text">
                    <?=get_field('bottom_text');?>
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

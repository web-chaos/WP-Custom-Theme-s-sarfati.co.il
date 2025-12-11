<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package sarfati
 */

?>

<?php
// Helper: קבל ID מתורגם לשפה הנוכחית
function wpml_translate_id( $id, $type = 'page' ) {
    if ( function_exists( 'icl_object_id' ) ) {
        $translated_id = icl_object_id( $id, $type, true );
    } else {
        // הפילטר הזמין בכל התקנות WPML
        $translated_id = apply_filters( 'wpml_object_id', $id, $type, true );
    }
    return $translated_id ? $translated_id : $id;
}

// ה-IDs הבסיסיים בעברית (מקור)
$exclude_base_ids = [9, 343];
$form_holder_base_id = 9; // הדף שמחזיק את שדה ה-ACF 'screen2_form'

// המרה ל-IDs בשפה הנוכחית
$exclude_ids = array_map( fn($i) => wpml_translate_id($i, 'page'), $exclude_base_ids );
$form_holder_id = wpml_translate_id( $form_holder_base_id, 'page' );
?>

<?php if ( ! is_page( $exclude_ids ) ) : ?>
  <?php if ( get_field( 'screen2_form', $form_holder_id ) ) : ?>
    <div class="project-section__form project-section__form--fixed">
      <?php echo get_field( 'screen2_form', $form_holder_id ); ?>

      <a href="#" role="button" aria-expanded="false">
        <span>
          <span>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/ar.webp' ); ?>"
                 alt="<?php echo esc_attr__( 'Contact about a project', 'sarfati' ); ?>">
          </span>
          <?php echo esc_html__( 'Contact about a project', 'sarfati' ); ?>
        </span>
      </a>
    </div>
  <?php endif; ?>
<?php endif; ?>


<?php 
if( !is_front_page() ) get_template_part( 'components/footer' ); 
wp_footer(); ?>
</div>
<script>

    document.addEventListener( 'wpcf7mailsent', function( event ) {
        // var selectValue = document.getElementById('form-select').value;
        // var selectValue = document.querySelector('.wpcf7-select').value;
        
        var selectElement = document.querySelector('.wpcf7-select');
        var selectValue = selectElement ? selectElement.value : null;

        // Push the select value to Google Tag Manager's dataLayer
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            'event': 'contactForm7Submission',
            'selectedOption': selectValue
        });
    }, false );
</script>
</body>
</html>

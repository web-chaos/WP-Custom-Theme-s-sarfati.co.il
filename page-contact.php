<?php
/**
 * Template Name: Contact Page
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
        <div class="container">
            <div class="contact-page__wrapper">
                <div class="contact-page__column">
                    <div class="contact-page__page-title">
                                                                    <?php
if ( function_exists('yoast_breadcrumb') ) {
  yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
}
?>
                        <h1>
                            <?php if ( get_field( 'custom_page_title' ) == 1 && get_field( 'page_title' ) ) : ?>
                                <?php the_field( 'page_title' ); ?>
                            <?php else : ?>
                                <?php the_title(); ?>
                            <?php endif; ?>
                        </h1>
                    </div>
                    <?php if( get_field( 'preamble' ) ){ ?>
                        <div class="contact-page__preamble"><?php the_field( 'preamble' ); ?></div>
                    <?php } ?>
                    <?php if( get_field( 'contact_form' ) ){ ?>
                        <div class="contact-page__contact_form"><?php echo get_field( 'contact_form' ); ?></div>
                    <?php } ?>
                    <?php if( get_field( 'phone' ) || get_field( 'email' ) || get_field( 'address' ) ){ ?>
                        <div class="contact-page__contact-info">
                            <?php if(  get_field( 'address' ) ){ ?>
                                <address><?php the_field( 'address' ); ?></address>
                            <?php } ?>
                            <?php if( get_field( 'phone' ) ){ ?>
                                <span>|</span><a href="tel:<?php the_field( 'phone' ); ?>"><?php the_field( 'phone' ); ?></a>
                            <?php } ?>
                            <?php if( get_field( 'email' ) ){ ?>
                                <span>|</span><a href="mailto:<?php the_field( 'email' ); ?>"><?php the_field( 'email' ); ?></a>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="contact-page__column">
                    <?php if ( get_field( 'contact_logo' ) ) : ?>
                        <div class="contact-page__image">
                            <img src="<?php the_field( 'contact_logo' ); ?>" />
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
        <div class="contact-page__centers">
            <div class="container">
                <div class="contact-page__infowrapper">
                    <div class="contact-page__column">
                        <?php if ( have_rows( 'sales_centers' ) ) : ?>
                            <div class="contact-page__images">
                                <?php $image = 0; while ( have_rows( 'sales_centers' ) ) : the_row(); $image++; ?>
                                    <?php if ( get_sub_field( 'image' ) ) : ?>
                                        <img class="<?php if( $image == 1 ) echo 'active'; ?>" data-image="<?php echo $image; ?>" src="<?php the_sub_field( 'image' ); ?>" />
                                    <?php endif ?>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>  
                    </div>
                    <div class="contact-page__column">
                        <h2 class="contact-page__title"><?php the_field( 'sales_title' ); ?></h2>
                        <?php if ( have_rows( 'sales_centers' ) ) : ?>
                            <div class="contact-page__info">
                                <?php $item = 0; while ( have_rows( 'sales_centers' ) ) : the_row(); $item++; ?>
                                    <div class="contact-page__item" data-item="<?php echo $item; ?>">
                                        <h3 class="contact-page__center-name"><?php the_sub_field( 'center_name' ); ?></h3>
                                        <div class="contact-page__center--contacts-info">
                                            <?php $center_address = get_sub_field( 'center_address' ); ?>
                                            <?php if ( $center_address ) : ?>
                                                <a class="contact-page__center-address" href="<?php echo esc_url( $center_address['url'] ); ?>" target="<?php echo esc_attr( $center_address['target'] ); ?>" aria-label='להגעה בוויז <?php the_sub_field( 'center_name' ); ?> מעבר לאתר חיצוני נפתח בכרטיסייה חדשה'>
                                                    <?php echo esc_html__( 'Navigate with Waze', 'sarfati' ); ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"></line></g></svg>
                                                </a>
                                            <?php endif; ?>
                                            <?php if( get_sub_field( 'default_tel' ) ){ ?>
                                                <a class="contact-page__center-address contact-page__center--desctop-tel" href="tel:<?php the_sub_field( 'default_tel' ); ?>"><?php the_sub_field( 'default_tel' ); ?></a>
                                            <?php } ?>
                                            <?php if( get_sub_field( 'mob_tel' ) ){ ?>
                                                <a class="contact-page__center-address contact-page__center--mob-tel" href="tel:<?php the_sub_field( 'mob_tel' ); ?>">
                                                    <?php echo esc_html__( 'Click to call', 'sarfati' ); ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2d332d" stroke-linecap="square" stroke-width="2"></line></g></svg>
                                                </a>
                                            <?php } ?>
                                        </div>
                                        
                                        <?php $link = get_sub_field( 'link' ); ?>
                                        <?php if ( $link ) : ?>
                                            <div class="contact-page__link">
                                                <a href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ); ?>" aria-label='לצפייה בפרויקט <?php the_sub_field( 'center_name' ); ?> נפתח בכרטיסייה חדשה'><?php echo esc_html( $link['title'] ); ?><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#2a61f6" stroke-linecap="square" stroke-width="2"></line></g></svg></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php
get_footer();
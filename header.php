<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package sarfati
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
	<meta name="google-site-verification" content="iUPwLrSiCFgRNEpHltzKSMbk6gOyCAn6dqc5anplx_k" />
	<!-- Meta Pixel Code -->

<script>

!function(f,b,e,v,n,t,s)

{if(f.fbq)return;n=f.fbq=function(){n.callMethod?

n.callMethod.apply(n,arguments):n.queue.push(arguments)};

if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';

n.queue=[];t=b.createElement(e);t.async=!0;

t.src=v;s=b.getElementsByTagName(e)[0];

s.parentNode.insertBefore(t,s)}(window, document,'script',

'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '802263217093682');

fbq('track', 'PageView');

</script>

<noscript><img height="1" width="1" style="display:none"

src="https://www.facebook.com/tr?id=802263217093682&ev=PageView&noscript=1"

/></noscript>

<!-- End Meta Pixel Code -->
	<!-- Google tag (gtag.js) -->

<script async src="https://www.googletagmanager.com/gtag/js?id=AW-377203276"></script>

<script>

  window.dataLayer = window.dataLayer || [];

  function gtag(){dataLayer.push(arguments);}

  gtag('js', new Date());

 

  gtag('config', 'AW-377203276');

</script>

 

 

 

<script>

  gtag('event', 'page_view', {

    'send_to': 'AW-377203276',

    'value': 'replace with value',

    'items': [{

      'id': 'replace with value',

      'location_id': 'replace with value',

      'google_business_vertical': 'custom'

    }]

  });

</script>
</head>
<body <?php body_class(); ?>>
	<div id="body_content">
	<?php wp_body_open(); ?>
	<header class="header <?php if( is_front_page() ) echo 'header__front'; ?>">
		<div class="header__container">
			<div class="header__logo">
				<?php 
					$post_type = get_post_type();
					if ( ($post_type === 'project' && is_single() && ( get_theme_mod( 'sarfati_noscroll_image' ) || get_theme_mod( 'sarfati_scroll_image' ) ) ) || (is_page_template(['page-special.php'])&& ( get_theme_mod( 'sarfati_noscroll_image' ) || get_theme_mod( 'sarfati_scroll_image' ) ))) { ?>
						<a href="<?php echo home_url( '/' ); ?>" rel="home">
							<?php if( get_theme_mod( 'sarfati_noscroll_image' ) ) { ?>
								<img src="<?php echo get_theme_mod( 'sarfati_noscroll_image' ); ?>" alt="לוגו צרפתי כוחנו באחדותנו מעבר לדף הבית">
							<?php } ?>
							<?php if( get_theme_mod( 'sarfati_scroll_image' ) ) { ?>
								<img class="scroll-logo" src="<?php echo get_theme_mod( 'sarfati_scroll_image' ); ?>" alt="לוגו צרפתי כוחנו באחדותנו מעבר לדף הבית">
							<?php } ?>
						</a>
					<? } else {
						the_custom_logo();
					}
				?>
			</div>
			<nav class="header__nav">
				<a href="#" class="hamburger"><span></span></a>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container' 	 => false,
						'items_wrap' => '<ul id="%1$s" class="%2$s" aria-label="תפריט עליון, הניווט בתפריט באמצעות מקש הטאב">%3$s</ul>',
						'walker'         => new SarfatiWalker_Nav_Menu() 
					)
				);
				?>
<div class="language">
  <?php

  $current_lang = apply_filters('wpml_current_language', null);
  if (!$current_lang && defined('ICL_LANGUAGE_CODE')) {
    $current_lang = ICL_LANGUAGE_CODE;
  }

  $target_lang = (strpos($current_lang, 'he') === 0) ? 'en' : 'he';

  $front_id = (int) get_option('page_on_front'); 
  $target_front_id = apply_filters('wpml_object_id', $front_id, 'page', true, $target_lang);

  if ($target_front_id) {
      $target_url = get_permalink($target_front_id);   
  } else {
      $target_url = apply_filters('wpml_home_url', home_url('/'), $target_lang);
      if (!is_string($target_url) || empty($target_url)) {
        $target_url = ($target_lang === 'en') ? home_url('/en/') : home_url('/');
      }
  }

  $label = ($target_lang === 'he') ? 'HE' : 'EN';

$front_id        = (int) get_option('page_on_front');
$target_lang     = (strpos(ICL_LANGUAGE_CODE, 'he') === 0) ? 'en' : 'he';
$target_front_id = apply_filters('wpml_object_id', $front_id, 'page', true, $target_lang);

// теперь правильно
$target_url = apply_filters('wpml_permalink', get_permalink($target_front_id), $target_lang);
  ?>
  <a href="<?php echo $target_url; ?>"
     class="language-toggler"
     hreflang="<?php echo esc_attr($target_lang); ?>"
     rel="alternate">
    <?php echo esc_html($label); ?>
  </a>
</div>



			</nav>
		</div>
	</header>
	<div class="mobile-menu">
		<div class="mobile-menu__top">
			<a href="#" class="hamburger-close on"><span></span></a>
			<div><?php the_custom_logo(); ?></div>
		</div>
		<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'container' 	 => false
				)
			);
		?>
	</div>	
	<div class="overlay"></div>
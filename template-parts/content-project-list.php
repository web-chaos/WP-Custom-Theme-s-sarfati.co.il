<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sarfati
 */

?>

<article id="post-<?php echo $args['gallery']; ?>" class='post-grid__item'>
    <div class="post-grid__item-inner">
        <?php if( get_sub_field( 'city' ) ){ ?>
            <div class="post-grid__city"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g><g><g><path fill="#2a61f6" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/><path fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width=".5" d="M12.035 14.88a3.041 3.041 0 1 1 0-6.083 3.041 3.041 0 0 1 0 6.082zm0-7.097a4.055 4.055 0 1 0 0 8.11 4.055 4.055 0 0 0 0-8.11z"/></g><g><path fill="#2a61f6" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/><path fill="none" stroke="#2a61f6" stroke-miterlimit="20" stroke-width=".5" d="M12.035 19.009a7.17 7.17 0 1 1 7.17-7.17 7.178 7.178 0 0 1-7.17 7.17zm10.455-7.68h-2.28a8.206 8.206 0 0 0-7.665-7.666v-2.28a.51.51 0 1 0-1.02 0v2.28a8.206 8.206 0 0 0-7.665 7.665H1.58a.51.51 0 1 0 0 1.02h2.28a8.206 8.206 0 0 0 7.665 7.665v2.28a.51.51 0 1 0 1.02 0v-2.28a8.206 8.206 0 0 0 7.665-7.665h2.28a.51.51 0 1 0 0-1.02z"/></g></g></g></svg><strong><?php the_sub_field( 'city' ); ?></strong></div>
        <?php } ?>
        <h2 class="post-grid__item-title">
            <a href="javascript:void(0)"><?php the_sub_field('title'); ?></a>
        </h2>
        <div class="post-grid__item-excerpt">
            <?php echo the_sub_field('excerpt'); ?>
        </div>
        <?php if( get_sub_field( 'amount_of_units' ) || get_sub_field( 'architect' ) ){ ?>
 <div class="post-grid__count"> <?php if( get_sub_field( 'architect' ) ){ ?> <span><?php echo esc_attr__( 'Architect', 'sarfati' ); ?> <strong><?php the_sub_field( 'architect' ); ?></strong></span> <?php } ?> <?php if( get_sub_field( 'amount_of_units' ) ){ ?> <span> <?php echo esc_attr__( 'Number of units', 'sarfati' ); ?> <strong><?php the_sub_field( 'amount_of_units' ); ?></strong></span> <?php } ?> </div>

        <?php } ?>

<?php if( get_sub_field( 'architect_description' ) ){ ?>
       
<p class="post-grid__small"><?php echo get_sub_field( 'architect_description' ); ?></p>

<?php } ?>
    </div>
    <div class="post-grid__item-image">
       <?php
$gallery = get_sub_field('gallery');
if ( empty($gallery) || !is_array($gallery) ) return;

$lang = apply_filters('wpml_current_language', null);
if ( ! $lang && defined('ICL_LANGUAGE_CODE') ) {
  $lang = ICL_LANGUAGE_CODE;
}
$lang = strtolower((string) $lang);
$is_en = in_array($lang, ['en','en-us','en-gb'], true);

if ( ! function_exists( 'aln_is_oembed_video' ) ) {
    function aln_is_oembed_video( $url ) {
        if ( empty( $url ) ) return false;
        return (bool) preg_match('~(youtube\.com|youtu\.be|vimeo\.com)~i', $url);
    }
}

if ( ! function_exists( 'aln_build_caption' ) ) {
    function aln_build_caption( $img, $is_en ) {
        if ( $is_en ) {
            return esc_html__( 'For illustration purposes only', 'sarfati' );
        }
        $cap = [];
        if ( ! empty( $img['caption'] ) )     $cap[] = esc_html( $img['caption'] );
        if ( ! empty( $img['description'] ) ) $cap[] = esc_html( $img['description'] );
        return implode( ' ', $cap );
    }
}
?>
<style>
.fancybox__container {
    z-index: 9999999!important;
}
.gallery__play-badge {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 60px;
    height: 60px;
    background: rgba(0,0,0,0.6);
    border-radius: 50%;
    pointer-events: none;
    z-index: 10;
}
.gallery__play-badge::after {
    content: '▶';
    position: absolute;
    top: 50%;
    left: 55%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 24px;
}
.swiper-slide a {
    position: relative;
    display: block;
}
</style>
<div id="article-content_gallery<?php echo esc_attr($args['gallery'] ?? ''); ?>" class="article-content_gallery swiper slider custom">
  <div class="swiper-wrapper">

    <?php foreach ($gallery as $gallery_image): 
      if (empty($gallery_image['ID'])) continue;

      // Get video URL from Attachment
      $video_url = get_field('link_to_video', $gallery_image['ID']);
      $thumb     = $gallery_image['sizes']['large'] ?? $gallery_image['url'] ?? '';
      $full      = $gallery_image['sizes']['large'] ?? $gallery_image['url'] ?? '';
      $caption   = aln_build_caption($gallery_image, $is_en);

      // Determine video type
      $is_video  = !empty($video_url);
      $is_oembed = $is_video && aln_is_oembed_video($video_url);
      $is_mp4    = $is_video && !$is_oembed;

      // Set href and data-type based on content type
      if ($is_mp4) {
        // For MP4: use inline HTML5 video
        $href = '#video-' . $gallery_image['ID'];
        $data_type = 'inline';
      } elseif ($is_oembed) {
        // For YouTube/Vimeo: use iframe
        $href = $video_url;
        $data_type = 'iframe';
      } else {
        // For images: use direct link
        $href = $full;
        $data_type = '';
      }
    ?>
      <div class="swiper-slide">
        
          <a href="<?php echo esc_url($href); ?>"
          data-fancybox="gallery<?php echo esc_attr($args['gallery'] ?? ''); ?>"
          <?php if ($caption) : ?> data-caption="<?php echo esc_attr($caption); ?>"<?php endif; ?>
          <?php if ($data_type) : ?> data-type="<?php echo esc_attr($data_type); ?>"<?php endif; ?>
        >
          <img src="<?php echo esc_url($thumb); ?>" alt="" />

          <?php if ($video_url): ?>
            <!-- Play icon badge for videos -->
            <span class="gallery__play-badge" aria-hidden="true"></span>
          <?php endif; ?>

          <?php if (!$is_en && ($gallery_image['caption'] || $gallery_image['description'])): ?>
            <div class="slider__caption">
              <?php if (!empty($gallery_image['caption'])): ?>
                <p><?php echo esc_html($gallery_image['caption']); ?></p>
              <?php endif; ?>
              <?php if (!empty($gallery_image['description'])): ?>
                <span><?php echo esc_html($gallery_image['description']); ?></span>
              <?php endif; ?>
            </div>
          <?php elseif ($is_en): ?>
            <div class="slider__caption">
              <span><?php echo esc_html__('For illustration purposes only', 'sarfati'); ?></span>
            </div>
          <?php endif; ?>
        </a>

        <?php if ($is_mp4): ?>
          <!-- Hidden video element for Fancybox inline display -->
          <div id="video-<?php echo esc_attr($gallery_image['ID']); ?>" style="display:none; max-width: 1200px;">
            <video controls autoplay style="width:auto; height:85vh;">
              <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

  </div>

  <div class="swiper-button-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
  <div class="swiper-button-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></div>
  <div class="swiper-pagination"></div>
</div>
            <script>
                jQuery(document).ready(function(e){
                    new Swiper('#article-content_gallery<?php echo $args['gallery']; ?>', {
                        // loop: true,
                        // centeredSlides: true,
                        slidesPerView: 1,
                        speed: 700,
                        // preventInteractionOnTransition: true,
                        // mousewheel: false,
                        // grabCursor: true,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        pagination: {
                            el: '.swiper-pagination',
                            type: 'bullets',
                            clickable: true
                        },
                        spaceBetween : 20,
                        breakpoints :{
                            768:{
                                spaceBetweenSlides: 20
                            }
                        },
                    });
                });
            </script>

    </div>
</article>
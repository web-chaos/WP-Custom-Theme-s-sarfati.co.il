<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package sarfati
 */

get_header();
?>

	<main id="primary" class="site-main">
		<section class="error-404 not-found">
			<div class="error-404__container">
				<div class="error-404__column">
					<div class="error-404__image">
						<img src="<?php echo get_template_directory_uri(); ?>/img/404.jpg" alt="404">
					</div>
				</div>
				<div class="error-404__column">
					<h1>מתנצלים, <strong/>משהו קרה<strong></h1>
					<p>העמוד לא נמצא</p>
					<a href="<?php echo home_url( '/' ); ?>" class="button"><svg xmlns="http://www.w3.org/2000/svg" width="19.414" height="16.828" viewBox="0 0 19.414 16.828"><g transform="translate(1014.414 -1861.586) rotate(90)"><line y2="16" transform="translate(1870 996)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x1="7" y2="7" transform="translate(1870 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line><line x2="7" y2="7" transform="translate(1863 1006)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"></line></g></svg>חזרה לעמוד הבית</a>
				</div>
			</div>
		</section>
	</main>

<?php
get_footer();

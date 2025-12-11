<footer class="footer">
	<div class="footer__container">
		<div class="footer__inner">
			<div class="footer__column">
				<div class="footer__preamble">
					<a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/img/sarfati-footer-logo.svg" alt="לוגו צרפתי שמעון בונים חיים חדשים מעבר לדף הבית" loading="lazy"></a>
				</div>
				<div class="footer__logos">
					<img src="https://www.s-sarfati.co.il/wp-content/uploads/2025/02/9001_2015_hb.jpg" alt="מחון התקנית הישראלי" loading="lazy">
					<img src="<?php echo get_template_directory_uri(); ?>/img/Bdi-001-25_leading.png" alt="BDI code - החברות המובילות 2024" loading="lazy">
					<img src="<?php echo get_template_directory_uri(); ?>/img/bdi-2.png" alt="איתנות עסקית 2024" loading="lazy">
					<a href="https://app.getstatus.online/#/login" target="_blank"><img src="https://www.s-sarfati.co.il/wp-content/uploads/2025/11/get_stamp.png" alt="Getstatus" loading="lazy"></a>
				</div>
			</div>
			<div class="footer__column">
				<div class="footer__contact">
					<h4 class="footer__title"><?php echo esc_html( get_field('footer_contact_tite', 'options') ); ?></h4>
					<?php if( get_field('contact_address', 'options') ) { ?>
						<div><?php echo esc_html( get_field('contact_address', 'options') ); ?></div>
					<?php } ?>
					<?php if( get_field('contact_phone', 'options') ) { ?>
						<div><a href="tel:<?php echo esc_html( get_field('contact_phone', 'options') ); ?>"><?php echo esc_html( get_field('contact_phone', 'options') ); ?></a></div>
					<?php } ?>
					<?php if( get_field('contact_email', 'options') ) { ?>
						<div><a href="mailto:<?php echo esc_html( get_field('contact_email', 'options') ); ?>"><?php echo esc_html( get_field('contact_email', 'options') ); ?></a></div>
					<?php } ?>
					<div class="footer__link">
						<?php if( get_field('contact_facebook', 'options') ) { ?>
							<a href="<?php echo esc_html( get_field('contact_facebook', 'options') ); ?>" target="_blank" aria-label="פייסבוק מעבר לאתר חיצוני נפתח בכרטיסייה חדשה"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><g id="Сгруппировать_1664" data-name="Сгруппировать 1664" transform="translate(-1008 -4442)"><circle id="Эллипс_88" data-name="Эллипс 88" cx="20" cy="20" r="20" transform="translate(1008 4442)" fill="#2a61f6"/><path id="Контур_416" data-name="Контур 416" d="M735.025,99.105h4.438V89.763h3.278l.656-3.774h-3.933V83.135c0-1.059,1.109-1.657,2.168-1.657h1.916v-3.13l-3.429-.138c-3.278-.184-5.093,2.163-5.093,4.971v2.807h-3.732v3.774h3.732Z" transform="translate(289.58 4373.347)" fill="#fff" stroke="rgba(0,0,0,0)" stroke-miterlimit="10" stroke-width="1" fill-rule="evenodd"/></g></svg></a>
						<?php } ?>
						<?php if( get_field('contact_linkedin', 'options') ) { ?>
							<a href="<?php echo esc_html( get_field('contact_linkedin', 'options') ); ?>" target="_blank" aria-label="לינקדאין מעבר לאתר חיצוני נפתח בכרטיסייה חדשה"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><g id="Сгруппировать_1665" data-name="Сгруппировать 1665" transform="translate(-949 -4442)"><circle id="Эллипс_89" data-name="Эллипс 89" cx="20" cy="20" r="20" transform="translate(949 4442)" fill="#2a61f6"/><path id="Контур_414" data-name="Контур 414" d="M95.486,100.155h3.938V113.38H95.486Zm1.945-6.71a2.382,2.382,0,0,1,0,4.765,2.383,2.383,0,0,1,0-4.765m4.327,6.71h3.89V102a4.5,4.5,0,0,1,3.744-1.994h1.07a4.493,4.493,0,0,1,4.473,4.473v8.9h-3.89v-7.147a2.586,2.586,0,0,0-2.577-2.674,2.794,2.794,0,0,0-2.82,2.674v7.147h-3.89Z" transform="translate(863.911 4358.558)" fill="#fff" stroke="rgba(0,0,0,0)" stroke-miterlimit="10" stroke-width="1" fill-rule="evenodd"/></g></svg></a>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="footer__column">
				<div class="footer__menu">
					<h4 class="footer__title"><?php echo esc_html( get_field('footer_general_title', 'options') ); ?></h4>
					<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-footer-1',
								'menu_id'        => 'menu-footer-1',
								'container'      => false,
							)
						);
					?>
				</div>
			</div>
			<div class="footer__column">
				<div class="footer__menu">
					<h4 class="footer__title"><?php echo esc_html( get_field('footer_projects_title', 'options') ); ?></h4>
					<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-footer-2',
								'menu_id'        => 'menu-footer-2',
								'container'      => false,
							)
						);
					?>
				</div>
			</div>
			<div class="footer__column">
				<div class="footer__menu">
					<h4 class="footer__title"><?php echo esc_html( get_field('footer_projects2_title', 'options') ); ?></h4>
					<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-footer-3',
								'menu_id'        => 'menu-footer-3',
								'container'      => false,
							)
						);
					?>
				</div>
			</div>
		</div>
		<div class="footer__copyright">
			<div><a href="https://namelesspace.com/" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/namelessspace-logo.png" alt="Design by Namelesspace" loading="lazy"></a></div>
			<p>© <?php echo date( 'Y' ); ?> <?php echo esc_html( get_field('footer_copyright', 'options') ); ?></p>
		</div>
	</div>
</footer>

<div class="scroll-up"  role="button" tabindex="0" aria-label="חזרה למעלה"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"><g><g><g><path fill="#000" d="M0 30C0 13.431 13.431 0 30 0c16.569 0 30 13.431 30 30 0 16.569-13.431 30-30 30C13.431 60 0 46.569 0 30z"/></g><g><g><path fill="none" stroke="#fff" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M30 42.084V18.75"/></g><g><path fill="none" stroke="#fff" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M40 27.917l-10-10"/></g><g><path fill="none" stroke="#fff" stroke-linecap="square" stroke-miterlimit="20" stroke-width="2" d="M20 27.917l10-10"/></g></g></g></g></svg></div>
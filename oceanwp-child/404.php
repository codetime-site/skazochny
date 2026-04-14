<?php
/**
 * The template for displaying 404 pages.
 *
 * @package OceanWP WordPress theme
 */

// Get ID.
$get_id = get_theme_mod('ocean_error_page_template');

// Check if page is Elementor page.
$elementor = get_post_meta($get_id, '_elementor_edit_mode', true);

// Get content.
$get_content = oceanwp_error_page_template_content();

// If blank page.
if ('on' === get_theme_mod('ocean_error_page_blank', 'off')) { ?>

	<!DOCTYPE html>
	<html class="<?php echo esc_attr(oceanwp_html_classes()); ?>" <?php language_attributes(); ?>>

	<head>
		<meta charset="<?php bloginfo('charset'); ?>">
		<link rel="profile" href="https://gmpg.org/xfn/11">
		<?php wp_head(); ?>
	</head>
	<!-- Begin Body -->

	<body <?php body_class(); ?><?php oceanwp_schema_markup('html'); ?>>
		<?php wp_body_open(); ?>
		<?php do_action('ocean_before_outer_wrap'); ?>
		<div id="outer-wrap" class="site clr">
			<a class="skip-link screen-reader-text"
				href="#main"><?php oceanwp_theme_strings('owp-string-header-skip-link', 'oceanwp'); ?></a>
			<?php do_action('ocean_before_wrap'); ?>
			<div id="wrap" class="clr">
				<?php do_action('ocean_before_main'); ?>
				<main id="main" class="site-main clr" <?php oceanwp_schema_markup('main'); ?> role="main">
				<?php } else {
	get_header();
} ?>
				<?php do_action('ocean_before_content_wrap'); ?>
				<div id="content-wrap" class="container clr">
					<?php do_action('ocean_before_primary'); ?>
					<div id="primary" class="content-area clr">
						<?php do_action('ocean_before_content'); ?>
						<div id="content" class="clr site-content">
							<?php do_action('ocean_before_content_inner'); ?>
							<article class="entry clr">

								<?php
								// Elementor `404` location.
								if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('single')) {

									// Check if there is a template.
									if (!empty($get_id)) {

										// If Elementor.
										if (OCEANWP_ELEMENTOR_ACTIVE && $elementor) {

											OceanWP_Elementor::get_error_page_content();

										} elseif (OCEANWP_BEAVER_BUILDER_ACTIVE && !empty($get_id)) {

											echo do_shortcode('[fl_builder_insert_layout id="' . $get_id . '"]');

										} else {

											// Display template content.
											echo do_shortcode($get_content);

										}
									} else {
										?>

										<div class="error404-content clr">

											<p><img src="https://skazochniysvet.ru/wp-content/uploads/2022/07/404-300x273.jpg">
											</p>
											<p>К сожалению, такой страницы нет. Возможно, вы перешли по старой ссылке или ввели
												неправильный адрес.
												Попробуйте воспользоваться поиском или перейдите в каталог</p>
											<p class="return-to-shop">
												<a class="button wc-backward" href="https://skazochniysvet.ru/katalog/"
													style="margin-bottom: 20px;">Каталог товаров</a>
												<a class="button wc-backward" href="https://skazochniysvet.ru/uslugi/">Услуги
													освещения</a><br>
											</p>
											<div class="add-cats">
												<h2>Вместе с этим запросом ищут:</h2>
												<span><a href="https://skazochniysvet.ru/girlyandyi-na-derevya/"
														class="girlyandyi-na-derevya">украсить деревья</a></span><span><a
														href="https://skazochniysvet.ru/belt-layt/" class="belt-layt">белт лайт
														гирлянда</a></span><span><a
														href="https://skazochniysvet.ru/gibkiy-neon/" class="gibkiy-neon">гибкий
														неон</a></span><span><a href="https://skazochniysvet.ru/bahroma/"
														class="bahroma">гирлянда бахрома</a></span><span><a
														href="https://skazochniysvet.ru/svetodiodnaya-setka/"
														class="svetodiodnaya-setka">световое оформление
														фасада</a></span><span><a
														href="https://skazochniysvet.ru/girlyanda-dozhd/"
														class="girlyanda-dozhd">украшение дома гирляндами</a></span><span><a
														href="https://skazochniysvet.ru/nit/" class="nit">гирлянды на
														елку</a></span><span><a href="https://skazochniysvet.ru/dyuralayt/"
														class="dyuralayt">гирлянда дюралайт</a></span><span><a
														href="https://skazochniysvet.ru/uslugi/" class="uslugi">монтаж гирлянды
														на фасад</a></span>
											</div>

											<h2>Хиты продаж</h2>
											<?php
											//echo do_shortcode( '[products columns="5" limit="5" ids="11541,10733,2064,11546,10258"]' ); 
//echo do_shortcode( '[products columns="6" limit="6" ids="8204,10548,723,3905,640,1025"]' ); 
											echo do_shortcode('[product_categories columns="6" limit="6" ids="779,129,130,131,127,128,147,126" orderby="rand"]');
											?>
										</div><!-- .error404-content -->

										<?php
									}
								}
								?>

							</article><!-- .entry -->

							<?php do_action('ocean_after_content_inner'); ?>
						</div><!-- #content -->
						<?php do_action('ocean_after_content'); ?>
					</div><!-- #primary -->
					<?php do_action('ocean_after_primary'); ?>
				</div><!-- #content-wrap -->
				<?php do_action('ocean_after_content_wrap'); ?>
				<?php
				// If blank page.
				if ('on' === get_theme_mod('ocean_error_page_blank', 'off')) {
					?>
				</main><!-- #main-content -->
				<?php do_action('ocean_after_main'); ?>
			</div><!-- #wrap -->
			<?php do_action('ocean_after_wrap'); ?>
		</div><!-- .outer-wrap -->
		<?php do_action('ocean_after_outer_wrap'); ?>
		<?php wp_footer(); ?>
	</body>

	</html>
	<?php
				} else {
					get_footer();
				} ?>
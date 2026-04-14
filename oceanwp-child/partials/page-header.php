<?php
/**
 * The template for displaying the page header.
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Return if page header is disabled.
if ( ! oceanwp_has_page_header() ) {
	return;
}

// Classes.
$classes = array( 'page-header' );

// Get header style.
$style = oceanwp_page_header_style();

// Add classes for title style.
if ( $style ) {
	$classes[ $style . '-page-header' ] = $style . '-page-header';
}

// Visibility.
$visibility = get_theme_mod( 'ocean_page_header_visibility', 'all-devices' );
if ( 'all-devices' !== $visibility ) {
	$classes[] = $visibility;
}

// Turn into space separated list.
$classes = implode( ' ', $classes );

// Heading tag.
$heading = get_theme_mod( 'ocean_page_header_heading_tag', 'h1' );
$heading = $heading ? $heading : 'h1';
$heading = apply_filters( 'ocean_page_header_heading', $heading );

?>

<?php do_action( 'ocean_before_page_header' ); ?>

<header class="<?php echo esc_attr( $classes ); ?>">

	<?php do_action( 'ocean_before_page_header_inner' ); ?>

	<div class="container clr page-header-inner">

		<?php
		// Return if page header is disabled.
		if ( oceanwp_has_page_header_heading() ) {
			// Получаем номер текущей страницы
			$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

			// Устанавливаем заголовок для каждой категории
			if ( is_product_category('novogodnee-osveshchenie') ) {
				$custom_title = 'Новогоднее освещение';
			} elseif ( is_product_category('osveshchenie-dlya-elki') ) {
				$custom_title = 'Освещение для ёлки';
			} elseif ( is_product_category('novogodnee-ukrashenie-doma') ) {
				$custom_title = 'Новогоднее украшение дома';
			} elseif ( is_product_category('podsvetka_derevev') ) {
				$custom_title = 'Подсветка деревьев';
			} else {
				// Заголовок по умолчанию для других страниц
				$custom_title = wp_kses_post(oceanwp_has_page_title());
			}

			// Добавляем номер страницы, если это не первая страница
			if ($paged > 1) {
				$custom_title .= ' - страница ' . $paged;
			}
			?>

			<<?php echo esc_attr( $heading ); ?> class="page-header-title clr"<?php oceanwp_schema_markup( 'headline' ); ?>><?php echo esc_html($custom_title); ?></<?php echo esc_attr( $heading ); ?>>

			<?php get_template_part( 'partials/page-header-subheading' ); ?>

		<?php } ?>

		<?php
		if ( function_exists( 'oceanwp_breadcrumb_trail' ) ) {
			oceanwp_breadcrumb_trail();
		}
		?>

	</div><!-- .page-header-inner -->

	<?php oceanwp_page_header_overlay(); ?>

	<?php do_action( 'ocean_after_page_header_inner' ); ?>

</header><!-- .page-header -->

<?php do_action( 'ocean_after_page_header' ); ?>

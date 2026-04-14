<?php
/**
 * Header menu template part.
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Retunr if disabled
if ( ! oceanwp_display_navigation() ) {
	return;
}

// Header style
$header_style = oceanwp_header_style();

// Get ID
$template = oceanwp_custom_nav_template();

// Check if page is Elementor page
$elementor  = get_post_meta( $template, '_elementor_edit_mode', true );

// Get content
$get_content = oceanwp_nav_template_content();

// Get classes for the header menu
$wrap_classes  = oceanwp_header_menu_classes( 'wrapper' );
$inner_classes = oceanwp_header_menu_classes( 'inner' );

if ( ! empty( $template ) ) {

	do_action( 'ocean_before_nav' );

	// If is not full screen header style
	if ( 'full_screen' != $header_style ) { ?>
		<div id="site-navigation-wrap" class="<?php echo esc_attr( $wrap_classes ); ?>">
	<?php } ?>

		<?php do_action( 'ocean_before_nav_inner' ); ?>

	    <?php
	    // If Elementor
	    if ( OCEANWP_ELEMENTOR_ACTIVE && $elementor ) {

	        OceanWP_Elementor::get_nav_content();

	    }

	    // If Beaver Builder
	    else if ( OCEANWP_BEAVER_BUILDER_ACTIVE && ! empty( $template ) ) {

	        echo do_shortcode( '[fl_builder_insert_layout id="' . $template . '"]' );

	    }

	    // Else
	    else {

	        // Display template content
	        echo do_shortcode( $get_content );

	    } ?>

		<?php do_action( 'ocean_after_nav_inner' ); ?>

	<?php
	// If is not full screen header style
	if ( 'full_screen' != $header_style ) { ?>
		</div><!-- #site-navigation-wrap -->
	<?php } ?>

	<?php do_action( 'ocean_after_nav' ); ?>

<?php
}

else {

	// Menu Location
	$menu_location = apply_filters( 'ocean_main_menu_location', 'main_menu' );

	// Multisite global menu
	$ms_global_menu = apply_filters( 'ocean_ms_global_menu', false );

	// Display menu if defined
	if ( has_nav_menu( $menu_location ) || $ms_global_menu ) :

		// Get menu classes
		$menu_classes = array( 'main-menu' );

		// If full screen header style
		if ( 'full_screen' == $header_style ) {
			$menu_classes[] = 'fs-dropdown-menu';
		} else {
			$menu_classes[] = 'dropdown-menu';
		}

		// If is not full screen or vertical header style
		if ( 'full_screen' != $header_style
			&& 'vertical' != $header_style ) {
			$menu_classes[] = 'sf-menu';
		}

		// Turn menu classes into space seperated string
		$menu_classes = implode( ' ', $menu_classes );

		// Menu arguments
		$menu_args = array(
			'theme_location' => $menu_location,
			'menu_class'     => $menu_classes,
			'container'      => false,
			'fallback_cb'    => false,
			'link_before'    => '<span class="text-wrap">',
			'link_after'     => '</span>',
			'walker'         => new OceanWP_Custom_Nav_Walker(),
		);

		// Check if custom menu
		if ( $menu = oceanwp_header_custom_menu() ) {
			$menu_args['menu']  = $menu;
		}

		do_action( 'ocean_before_nav' );

		// If is not full screen header style
		if ( 'full_screen' != $header_style ) { ?>

<div id="site-navigation-wrap" class="<?php echo esc_attr( $wrap_classes ); ?>">
	<div class="marr" style="float: left;width: 230px;">

		<div class="dropdown">
		  <button id="mybutton" onclick="myFunction()" class="dropbtn">
				<div id="mybutton2" class="hamburger hamburger--collapse" aria-expanded="false">
					<div class="hamburger-box">
						<div class="hamburger-inner"></div>
					</div>
				</div>
				Каталог товаров
		   </button>

		  <div id="myDropdown" class="dropdown-content">

			<?php // Меню каталог
			wp_nav_menu( array(
				'theme_location' => 'my-custom-menu',
				'container_class' => 'territory-item' ) );
			?>

		  </div>
		</div>

<script>
function myFunction() {
	 document.getElementById("myDropdown").classList.toggle("show");
}


// Close the dropdown if the user clicks outside of it
window.onclick = function(event) {

var a1 = document.getElementsByClassName('dropbtn')[0].contains(event.target);
var a2 = document.getElementsByClassName('hamburger hamburger--collapse')[0].contains(event.target);
var a3 = document.getElementsByClassName('dropdown-content')[0].classList.contains('show');

    if (a1 || a2 || a3 ){

	var z1 = mybutton.getAttribute('class');
	var z2 = mybutton2.getAttribute('class');
	var y1 = document.getElementById("mybutton");
	var y2 = document.getElementById("mybutton2");

	if (z1 === "dropbtn" || z2 === "hamburger hamburger--collapse") {
	  	y1.classList.add("active");
	  	y2.classList.add("active");
	} else {
		y1.classList.remove("active");
		y2.classList.remove("active");

		var dropdowns = document.getElementsByClassName('dropdown-content');
		var i;
		for (i = 0; i < dropdowns.length; i++) {
			var openDropdown = dropdowns[i];
			if (openDropdown.classList.contains('show')) {
				openDropdown.classList.remove('show');
			}
		}
	}
    }
}
</script>



	</div><!-- #marr -->






		<?php } ?>

			<?php do_action( 'ocean_before_nav_inner' ); ?>

			<nav id="site-navigation" class="<?php echo esc_attr( $inner_classes ); ?>"<?php oceanwp_schema_markup( 'site_navigation' ); ?>>

				<?php
				// Display global multisite menu
				if ( is_multisite() && $ms_global_menu ) :

					switch_to_blog( 1 );
					wp_nav_menu( $menu_args );
					restore_current_blog();

				// Display this site's menu
				else :

					wp_nav_menu( $menu_args );

				endif;

				// If is not top menu header style
				if ( 'top' != $header_style
					&& 'full_screen' != $header_style
					&& 'vertical' != $header_style ) {

					// Header search
					if ( 'drop_down' == oceanwp_menu_search_style() ) {
						get_template_part( 'partials/header/search-dropdown' );
					} else if ( 'header_replace' == oceanwp_menu_search_style() ) {
						get_template_part( 'partials/header/search-replace' );
					}

				}

				// Social links if full screen header style
				if ( 'full_screen' == $header_style
					&& true == get_theme_mod( 'ocean_menu_social', false ) ) {
					get_template_part( 'partials/header/social' );
				} ?>

			</nav><!-- #site-navigation -->

			<?php do_action( 'ocean_after_nav_inner' ); ?>

		<?php
		// If is not full screen header style
		if ( 'full_screen' != $header_style ) { ?>
			</div><!-- #site-navigation-wrap -->
		<?php } ?>

		<?php do_action( 'ocean_after_nav' ); ?>

	<?php endif;

} ?>
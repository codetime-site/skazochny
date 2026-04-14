<?php
/**
 * Mobile nav template part.
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Menu Location.
$menu_location = apply_filters( 'ocean_mobile_menu_location', 'mobile_menu' );

// Menu arguments.
$menu_args = array(
	'theme_location' => $menu_location,
	'container'      => false,
	'fallback_cb'    => false,
);

// If sidebar mobile menu style.
if ( 'sidebar' === oceanwp_mobile_menu_style() ) {
	$menu_args['menu_class'] = 'mobile-menu dropdown-menu';
}

// Display menu if defined.
if ( has_nav_menu( $menu_location ) ) : ?>

<div id="mobile-nav" class="navigation clr">

	<div id="block-block-15" class="block block-block clearfix">
	
			<div class="content">
			
				<div class="adradr">
					<a class="spu-open-10069 nnnj" style="border: 1px solid #ff5a89;padding: 8px 20px;font-size: 14px;border-radius: 25px;">Оптовый прайс</a>
				</div>
			
				<div class="adradr">
					<a href="tel:+74956176959"  class="ttt_i callibri_phone">+7 (495) 617-69-59</a><br>
					<span class="callibri_phone1"><a href="tel:+749ђ6176959"  class="ttt_i">+7 (495) 617-69-59</a><a style="font-size: 21px;" href="https://wa.me/74956176959" rel="nofollow"><img style="margin-top: -4px;margin-left: 10px;" src="/wp-content/uploads/2019/09/whatsapp.svg" width="30"></a><br>			<a class="spu-open-10067 nnnj">Заказать звонок</a><br></span>
				</div>
	
				<div class="adradr">
					Пн-Пт: 09:00 - 18:00<br>
					<a href="mailto:info@skazochniysvet.ru" class="nnnj callibri_phone1">info@skazochniysvet.ru</a>
				</div>

			</div>
	
	</div>

<?php 
//if ( function_exists( 'aws_get_search_form' ) ) { aws_get_search_form(); } 
//echo do_shortcode('[fibosearch]');
?>


		<?php

		// Display menu.
		wp_nav_menu( $menu_args );

		?>


	<div id="block-block-15" class="block block-block clearfix">

		<div class="content">

			<div class="adradr">
				<a href="https://skazochniysvet.ru/kontaktyi/">Офис: г. Москва, Дмитровское Шоссе 153</a><br>
				<a href="https://skazochniysvet.ru/kontaktyi/">Склад: г.Долгопрудный, Лихачевский проезд 4, строение 1, офис 112</a><br>
				<a href="https://skazochniysvet.ru/kontaktyi/" class="nnnj">Карта проезда</a>
			</div>

			<ul class="oceanwp-social-icons no-transition style-light callibri_phone1">
				<li class="oceanwp-instagram"><a href="https://instagram.com/skazochniysvet?igshid=1kqd87w39b4wx" aria-label="Instagram" style="height: 40px;width: 40px;line-height: normal;font-size:12;padding: 0;" target="_blank" rel="noopener noreferrer"><img src="https://skazochniysvet.ru/wp-content/uploads/2020/08/instagram_icon.png"><br></a></li>
			</ul>

		</div>

	</div>


</div>

<?php endif; ?>
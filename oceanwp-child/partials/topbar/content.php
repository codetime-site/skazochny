<?php
/**
 * Topbar content
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="top-bar-content" class="clr top-bar-centered">
	<div id="topbar-template">
		<div id="headers" class="toplogoblock">

			<div class="top-one thirty">
				<a href="/"><img src="https://skazochniysvet.ru/wp-content/uploads/2021/12/logo.svg" class="skip-lazy" alt="Сказочный свет" style="max-height: 112px;"></a>
			</div>

			<div class="top-two forty">
				<?php 
				//echo do_shortcode( '[aws_search_form]' ); 
				echo do_shortcode('[fibosearch]');
				?>
			</div>

			<div class="top-three thirty">
				<ul>
					<li><a class="spu-open-10067" id="zakakat_zvonok"><button type="submit">Заказать звонок</button></a></li>
					<li><a class="spu-open-10069" id="price"><button type="submit">Оптовый прайс</button></a></li>
				</ul>
			</div>

			<div class="top-four thirty">
				<ul>			
					<li class="bb-phone"><a href="tel:+74957884952" class="bb callibri_phone" id="telephone_1">+7 (495) 788-49-52</a></li>
					
					<li class="bb-phone callibri_phone1"><a href="https://wa.me/79778467059" class="bb " id="telephone_2">+7 (977) 846-70-59</a>
					<a style="font-size: 21px;" href="https://wa.me/79778467059" rel="nofollow" target=_blank id="whatsapp"><img style="margin-top: -4px;" src="/wp-content/uploads/2019/09/whatsapp.svg" class="skip-lazy" width="30"></a>
					</li>
				</ul>
			</div>
		</div>

	</div>
</div><!-- #top-bar-content -->
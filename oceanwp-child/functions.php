<?php
add_filter('aioseop_title', 'wh_alter_pro_cat_title', 1);

function wh_alter_pro_cat_title($title)
{
	global $paged;
	if (is_product_category()) {
		$page = get_query_var('page');
		if ($paged > $page) {
			$page = $paged;
		}

		$term = get_queried_object();
		$title = get_term_meta($term->term_id, 'wh_meta_title', true);
		$title = !empty($title) ? $title : $term->name;
		$page_part = (!empty($page) && ($page > 1)) ? ' | ' . 'Page ' . $page : '';
		$title .= ' | ' . get_bloginfo('name') . $page_part;
	}
	return $title;
}

//update_option('cron', '');

/**
 * Child theme functions
 *
 * When using a child theme (see http://codex.wordpress.org/Theme_Development
 * and http://codex.wordpress.org/Child_Themes), you can override certain
 * functions (those wrapped in a function_exists() call) by defining them first
 * in your child theme's functions.php file. The child theme's functions.php
 * file is included before the parent theme's file, so the child theme
 * functions would be used.
 *
 * Text Domain: oceanwp
 * @link http://codex.wordpress.org/Plugin_API
 *
 */

/**
 * Load the parent style.css file
 *
 * @link http://codex.wordpress.org/Child_Themes
 */
function oceanwp_child_enqueue_parent_style()
{
	// Dynamically get version number of the parent stylesheet (lets browsers re-cache your stylesheet when you update your theme)
	$theme = wp_get_theme('OceanWP');
	$version = $theme->get('Version');
	// Load the stylesheet
	wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', array('oceanwp-style'), $version);

}
add_action('wp_enqueue_scripts', 'oceanwp_child_enqueue_parent_style');


add_action('wp_enqueue_scripts', 'Load_Template_Scripts_wpa83855');
function Load_Template_Scripts_wpa83855()
{
	if (is_page_template('services.php')) {
		wp_enqueue_style('animate', get_stylesheet_directory_uri() . '/css/animate.css');
		wp_enqueue_script('viewportchecker', get_stylesheet_directory_uri() . '/js/viewportchecker.js');
		wp_enqueue_script('marrjs', get_stylesheet_directory_uri() . '/js/marr.js');
		wp_enqueue_style('snow', get_stylesheet_directory_uri() . '/scss/main.css');
	}
	if (is_page_template('page-index.php')) {
		wp_enqueue_script('surbma-before-after-event-move', get_stylesheet_directory_uri() . '/js/jquery.event.move.js', array('jquery'), '2.0.0', true);
		wp_enqueue_script('surbma-before-after-twentytwenty', get_stylesheet_directory_uri() . '/js/jquery.twentytwenty.js', array('jquery'), '1.0.0', true);
		wp_enqueue_style('surbma-before-after-twentytwenty-style', get_stylesheet_directory_uri() . '/css/twentytwenty.css', array(), '1.0.0');
	}
	wp_enqueue_script('marrcustom-js', get_stylesheet_directory_uri() . '/js/marrcustom-js.js');
	wp_enqueue_script('masked-input', get_stylesheet_directory_uri() . '/js/jquery.maskedinput.min.js', array('jquery'));//валидация телефона
}

// Отключение автоматических обновлений тем
remove_action('load-update-core.php', 'wp_update_themes');
add_filter('pre_site_transient_update_themes', function ($a) {
	return null;
});
wp_clear_scheduled_hook('wp_update_themes');

// Отключение автоматических обновлений плагинов
remove_action('load-update-core.php', 'wp_update_plugins');
add_filter('pre_site_transient_update_plugins', function ($a) {
	return null;
});
wp_clear_scheduled_hook('wp_update_plugins');

// Remove emojis
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');

// Отключение автоматических обновлений ядра WordPress
add_filter('pre_site_transient_update_core', function ($a) {
	return null; // Отключаем обновления
});

//wp_footer
add_action('wp_footer', 'marr_footer_codes');
function marr_footer_codes()
{

	if (is_page_template('page-index.php')) {
		?>
		<script>jQuery(function () { jQuery(".twentytwenty-container").twentytwenty(); });</script>
		<?php
	}
	?>

	<script type="text/javascript">
		jQuery(function ($) {
			//$(".data").mask("99/99/9999");
			$("#billing_phone").mask("+7 (999) 999-99-99"); //маска для checkout
			$(".tel55").mask("+7 (999) 999-99-99"); //маска для ContactForm7
		});
	</script>

	<?php
}

//Allow HTML in term (category, tag) descriptions
foreach (array('pre_term_description') as $filter) {
	remove_filter($filter, 'wp_filter_kses');
	if (!current_user_can('unfiltered_html')) {
		add_filter($filter, 'wp_filter_post_kses');
	}
}

foreach (array('term_description') as $filter) {
	remove_filter($filter, 'wp_kses_data');
}

//marr-remove zoom
function remove_product_zoom_support()
{
	remove_theme_support('wc-product-gallery-zoom');
}
add_action('wp', 'remove_product_zoom_support', 100);



//Move category description to the bottom
remove_action('woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10);
add_action('woocommerce_after_shop_loop', 'woocommerce_taxonomy_archive_description', 100);


//Mega
function wpb_custom_new_menu()
{
	register_nav_menu('my-custom-menu', __('Mega_menu'));
	register_nav_menu('goroda-menu', __('Города'));
}
add_action('init', 'wpb_custom_new_menu');


//Remove Gutenberg Block Library CSS from loading on the frontend
function smartwp_remove_wp_block_library_css()
{
	wp_dequeue_style('wc-blocks-style');
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('wc-block-style'); // Remove WooCommerce block CSS

}
add_action('wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100);

//Import
function valid_attribute_name($attribute_name)
{
	if (strlen($attribute_name) >= 128) {
		return new WP_Error('error', sprintf(__('Slug "%s" is too long (128 characters max). Shorten it, please.', 'woocommerce'), sanitize_title($attribute_name)));
	} elseif (wc_check_if_attribute_name_is_reserved($attribute_name)) {
		return new WP_Error('error', sprintf(__('Slug "%s" is not allowed because it is a reserved term. Change it, please.', 'woocommerce'), sanitize_title($attribute_name)));
	}

	return true;
}

//Rank_math
add_action('rank_math/frontend/description', function ($description) {
	global $post;
	$desc = RankMath\Post::get_meta('description', $post->ID);

	if (!$desc) {
		$desc = RankMath\Helper::get_settings("titles.pt_{$post->post_type}_description");
		if ($desc) {
			return RankMath\Helper::replace_vars($desc, $post);
		}
	}

	return $description;
});

//Remove pagination from WooCommerce product categories on admin edit navigation menus
add_filter('get_terms_args', 'admin_nav_menu_show_all_product_categories', 10, 2);
function admin_nav_menu_show_all_product_categories($args, $taxonomies)
{
	global $pagenow;

	if ('nav-menus.php' === $pagenow && reset($taxonomies) === 'product_cat') {
		$args['number'] = '';
	}
	return $args;
}
add_filter('terms_clauses', 'change_product_cat_terms_clauses', 10, 3);
function change_product_cat_terms_clauses($clauses, $taxonomies, $args)
{
	global $pagenow;

	if ('nav-menus.php' === $pagenow && reset($taxonomies) === 'product_cat') {
		$clauses['limits'] = '';
	}

	return $clauses;
}



//Import
add_filter("mime_types", "add_csv_plain");
function add_csv_plain($mime_types)
{

	unset($mime_types['txt|asc|c|cc|h|srt']);
	$mime_types['txt|asc|c|cc|h|srt|csv'] = 'text/plain';

	return $mime_types;
}

add_filter("woocommerce_csv_product_import_valid_filetypes", "add_csv_plain_woocommerce");
function add_csv_plain_woocommerce()
{
	return [
		'txt|csv' => 'text/plain',
		'csv' => 'text/csv',
	];
}

//SKU desctope
add_action('ocean_after_archive_product_image', 'add_product_sku', 10);
function add_product_sku()
{

	global $product;
	echo '<li class="category">Артикул: ';
	if ($product->get_sku()) {
		//		echo wpautop( do_shortcode( wp_kses_post( $product_sku ) ) );
		echo $product->get_sku();
	}
	echo '</li>';
}

//Attr archives
function new_short_desc()
{
	global $post, $product;
	/*
	$product_attributes = array(
	"akrilovyie-figuryi"=>"pa_czvet-svecheniya,pa_tip-svecheniya",
	"bahroma"=>"pa_czvet-svecheniya,pa_material-provoda,pa_tip-svecheniya",
	"belt-layt"=>"pa_czvet-svecheniya,pa_czvet-provoda,pa_dlina-m,pa_moshhnost-vt",
	"domashnee-dekorativnoe-osveshhenie"=>"pa_czvet-svecheniya,pa_czvet-provoda",
	"dyuralayt"=>"pa_czvet-svecheniya,pa_napryazhenie-v,pa_tip-svecheniya",
	"gibkiy-neon"=>"pa_czvet-svecheniya,pa_dlina-mm,pa_napryazhenie-v",
	"girlyanda-dozhd"=>"pa_czvet-svecheniya,pa_material-provoda,pa_tip-svecheniya",
	"girlyanda-iz-sharikov"=>"pa_czvet-svecheniya,pa_d-sharika-mm",
	"girlyandyi-na-derevya"=>"pa_czvet-svecheniya,pa_czvet-provoda,pa_tip-svecheniya",
	"girlyandy-na-batarejkah"=>"pa_czvet-svecheniya,pa_czvet-provoda",
	"lampa-strob"=>"pa_czvet-svecheniya,pa_tip-czokolya",
	"nit"=>"pa_czvet-svecheniya,pa_tip-svecheniya",
	"retro-girlyandy"=>"pa_czvet-svecheniya,pa_czvet-provoda,pa_dlina-m,pa_moshhnost-vt",
	"svetodiodnaya-setka"=>"pa_czvet-svecheniya,pa_material-provoda,pa_tip-svecheniya",
	"svetodiodnye-sosulki"=>"pa_czvet-svecheniya",
	"svetodiodnyie-derevya"=>"pa_czvet-svecheniya,pa_vysota-dereva-m,pa_kol-vo-svetodiodov",
	"girlyandy-dekorativnye"=>"pa_czvet-svecheniya,pa_tip-svecheniya",
	"elki"=>"pa_czvet-svecheniya,pa_vysota-dereva-m",
	);
	*/

	$product_attributes = array(
		"akrilovyie-figuryi" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"naduvnye-figury" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"bahroma" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyanda-dozhd" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"nit" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"svetodiodnaya-setka" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyandy-dekorativnye" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyandyi-na-derevya" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyandy-na-batarejkah" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"svetodiodnye-sosulki" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"belt-layt" => "pa_czvet-provoda,pa_dlina-m",
		"lampy-dlya-belt-layta" => "pa_czvet-svecheniya,pa_moshhnost-vt",
		"lampa-strob" => "pa_czvet-svecheniya,pa_moshhnost-vt",
		"gibkiy-neon" => "pa_czvet-svecheniya,pa_dlina-m",
		"girlyanda-iz-sharikov" => "pa_czvet-svecheniya,pa_dlina-m",
		"dyuralayt" => "pa_czvet-svecheniya,pa_dlina-m",
		"retro-girlyandy" => "pa_czvet-svecheniya,pa_czvet-provoda",
		"svetodiodnyie-derevya" => "pa_czvet-svecheniya,pa_vysota-dereva-m",
		"elki" => "pa_czvet-svecheniya,pa_vysota-dereva-m",
		"elochnye-igrushki" => "pa_stepen-vlagozashhity-ip",
		"domashnee-dekorativnoe-osveshhenie" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"osveshchenie-dlya-elki" => "pa_vysota-dereva-m,pa_czvet-provoda",
		"ulichnoe-osveshchenie-doma" => "pa_vysota-dereva-m,pa_czokol-lampy,pa_tip",
		"novogodnie-ukrashenie-doma" => "pa_brend,pa_razmer-m,pa_material-provoda"
	);

	$R = array(
		"RGB" => "rgb",
		"RGP" => "rgp",
		"RGPB" => "rgpb",
		"Белый" => "belyj",
		"Белый/Желтый" => "belyj-zheltyj",
		"Белый/Зеленый" => "zeleno-belyj",
		"Белый/Красный" => "belyj-krasnyj",
		"Белый/Мульти" => "belyj-multi",
		"Белый/Синий" => "sine-belyj",
		"Белый/Теплый белый" => "belyj-teplyj-belyj",
		"Бирюзовый" => "biryuzovyj",
		"Голубой" => "goluboj",
		"Желтый" => "zheltyj",
		"Зеленый" => "zelenyj",
		"Золото" => "zoloto",
		"Коричневый" => "korichnevyj",
		"Красный" => "krasnyj",
		"Красный/Cиний" => "krasno-sinij",
		"Красный/Зеленый" => "krasnyj-zelenyj",
		"Медь" => "med",
		"Мульти" => "multi",
		"Оранжевый" => "oranzhevyj",
		"Прозрачный" => "prozrachnyj",
		"Розовое золото" => "rozovoe-zoloto",
		"Розовый" => "rozovyj",
		"Серый" => "seryj",
		"Синий" => "sinij",
		"Темно-зеленый" => "temno-zelenyj",
		"Теплый белый" => "teplyj-belyj",
		"Теплый белый/Мульти" => "teplyj-belyj-multi",
		"Триколор" => "trikolor",
		"Фиолетовый" => "fioletovyj",
		"Черный" => "chernyj",
		"Медь" => "med",
		"Коричневый" => "korichnevyj",
	);



	$attr_output = array();

	// Loop through the array of product attributes
// $key - категория

	foreach ($product_attributes as $key => $val) {

		$term_id = get_term_by('slug', $key, 'product_cat')->term_id; // Get the term ID
		$child_ids = get_term_children($term_id, 'product_cat'); // Get the children terms IDs
		$terms_ids = array_merge($child_ids, [$term_id]); // an array of all term IDs (main term Id and it's children)

		if (has_term($terms_ids, 'product_cat')) {

			$TAX = explode(',', $val);
			foreach ($TAX as $taxonomy) {

				if (taxonomy_exists($taxonomy)) {

					$label_name = get_taxonomy($taxonomy)->labels->singular_name;
					$value = $product->get_attribute($taxonomy); // The value

					if (!empty($value)) {
						// Storing attributes for output

						if ($label_name == 'Цвет свечения' || $label_name == 'Цвет провода') {
							$color = $R[$value];
							$value = '<span class="' . $color . ' arhsharik"></span>';
						}
						$attr_output[] = '<span class="' . $taxonomy . '">' . $label_name . ': ' . $value . '</span>';
					}
				}
			}

			if ($attr_output) {
				echo '<li class="product-attributes">';
				echo implode('<br>', $attr_output);
				echo '</li>';
				break;
			} //else echo '<li class="product-attributes"></li>';
		} else {
			$nocat = 0;
		}
	}

	//if ($nocat == 0) echo '<li class="product-attributes"></li>';

}
add_action('ocean_after_archive_product_image', 'new_short_desc', 20);


//Attr single product
add_action('ocean_after_single_product_price', 'display_some_product_attributes', 25);
function display_some_product_attributes()
{
	global $post, $product;

	$product_attributes = array(
		"akrilovyie-figuryi" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"naduvnye-figury" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"bahroma" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyanda-dozhd" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"nit" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"svetodiodnaya-setka" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyandy-dekorativnye" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"girlyandyi-na-derevya" => "pa_czvet-svecheniya,pa_tip-svecheniya,pa_dlina-m",
		"girlyandy-na-batarejkah" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"svetodiodnye-sosulki" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"belt-layt" => "pa_czvet-provoda,pa_dlina-m",
		"lampy-dlya-belt-layta" => "pa_czvet-svecheniya,pa_moshhnost-vt",
		"lampa-strob" => "pa_czvet-svecheniya,pa_moshhnost-vt",
		"gibkiy-neon" => "pa_czvet-svecheniya,pa_dlina-m",
		"girlyanda-iz-sharikov" => "pa_czvet-svecheniya,pa_dlina-m",
		"dyuralayt" => "pa_czvet-svecheniya,pa_dlina-m",
		"retro-girlyandy" => "pa_czvet-svecheniya,pa_czvet-provoda",
		"svetodiodnyie-derevya" => "pa_czvet-svecheniya,pa_vysota-dereva-m",
		"elki" => "pa_czvet-svecheniya,pa_vysota-dereva-m",
		"elochnye-igrushki" => "pa_stepen-vlagozashhity-ip",
		"domashnee-dekorativnoe-osveshhenie" => "pa_czvet-svecheniya,pa_tip-svecheniya",
		"novogodnie-ukrashenie-doma" => "pa_brend,pa_razmer-m,pa_material-provoda"
	);

	$R = array(
		"RGB" => "rgb",
		"RGP" => "rgp",
		"RGPB" => "rgpb",
		"Белый" => "belyj",
		"Белый/Желтый" => "belyj-zheltyj",
		"Белый/Зеленый" => "zeleno-belyj",
		"Белый/Красный" => "belyj-krasnyj",
		"Белый/Мульти" => "belyj-multi",
		"Белый/Синий" => "sine-belyj",
		"Белый/Теплый белый" => "belyj-teplyj-belyj",
		"Бирюзовый" => "biryuzovyj",
		"Голубой" => "goluboj",
		"Желтый" => "zheltyj",
		"Зеленый" => "zelenyj",
		"Золото" => "zoloto",
		"Коричневый" => "korichnevyj",
		"Красный" => "krasnyj",
		"Красный/Cиний" => "krasno-sinij",
		"Красный/Зеленый" => "krasnyj-zelenyj",
		"Медь" => "med",
		"Мульти" => "multi",
		"Оранжевый" => "oranzhevyj",
		"Прозрачный" => "prozrachnyj",
		"Розовое золото" => "rozovoe-zoloto",
		"Розовый" => "rozovyj",
		"Серый" => "seryj",
		"Синий" => "sinij",
		"Темно-зеленый" => "temno-zelenyj",
		"Теплый белый" => "teplyj-belyj",
		"Теплый белый/Мульти" => "teplyj-belyj-multi",
		"Триколор" => "trikolor",
		"Фиолетовый" => "fioletovyj",
		"Черный" => "chernyj",
		"Медь" => "med",
		"Коричневый" => "korichnevyj",
	);

	$attr_output = array();

	// Loop through the array of product attributes
// $key - категория

	foreach ($product_attributes as $key => $val) {

		$term_id = get_term_by('slug', $key, 'product_cat')->term_id; // Get the term ID
		$child_ids = get_term_children($term_id, 'product_cat'); // Get the children terms IDs
		$terms_ids = array_merge($child_ids, [$term_id]); // an array of all term IDs (main term Id and it's children)

		if (is_product() && has_term($terms_ids, 'product_cat')) {

			$TAX = explode(',', $val);
			foreach ($TAX as $taxonomy) {

				//    echo $key.' - '.$taxonomy.'<br>';   //-проверка вывода

				if (taxonomy_exists($taxonomy)) {
					$label_name = get_taxonomy($taxonomy)->labels->singular_name;
					$value = $product->get_attribute($taxonomy); // The value

					if (!empty($value)) {
						// Storing attributes for output

						if ($label_name == 'Цвет свечения' || $label_name == 'Цвет провода') {
							$color = $R[$value];
							$value = '<span class="' . $color . ' singsharik">' . $value . '</span>';
						}
						$attr_output[] = '<li class="' . $taxonomy . '">' . $label_name . ': ' . $value . '</li>';
					}
				}
			}

			// Output attribute name / value pairs separate by a "<br>"
			if ($attr_output) {
				echo '<ul class="single-attributes">' . implode('', $attr_output) . '</ul>';
				break;
			}
		}
	}

	//Scroll to tab - WooCommerce Single Product - скролл на вкладку Описание товара (заменить на Характеристики)
	//   if ( $post->post_content ) { 			//если есть вкладка Описание
	//if(get_field( 'prod_description' )) {	//если есть вкладка Характеристики
	$m_res = get_permalink($product->get_id());
	echo '<p><a href="' . $m_res . '#result" class="result">' . __('Все характеристики', 'woocommerce') . ' &rarr;</a></p>';
	//}

}



//COD bug - Cash on Delivery payment method not working with flexible shipping methods
add_filter('woocommerce_shipping_methods', 'fix_cod_gateways_with_flexible_shipping', 11);
function fix_cod_gateways_with_flexible_shipping($methods)
{
	unset($methods['flexible_shipping_info']);
	return $methods;
}


//скрываем сбер для подмосковья и регионов - ОТКЛЮЧЕНО
//add_filter( 'woocommerce_available_payment_gateways', 'marr_sber_enable_manager' );	
function marr_sber_enable_manager($available_gateways)
{

	global $woocommerce;
	if (is_admin() && !defined('DOING_AJAX'))
		return;

	if (isset($available_gateways['rbspayment']) || isset($available_gateways['other_payment'])) {

		$local_pickup = 'local_pickup:1';				//самовывоз
		$courier_pickup = 'flexible_shipping_single:8';	//курьер по Москве
		$post_pickup = 'flat_rate:10';					//курьер по МО
		$tk_pickup = 'flat_rate:2';						//ТК
		$chosen_shipping_method = WC()->session->get('chosen_shipping_methods')[0];

		if ($chosen_shipping_method == $local_pickup || $chosen_shipping_method == $courier_pickup) {
			unset($available_gateways['other_payment']); //фиктивный сбер
		}
		if ($chosen_shipping_method == $post_pickup || $chosen_shipping_method == $tk_pickup) {
			unset($available_gateways['rbspayment']);	//реальный сбер
		}

	}
	return $available_gateways;
}


//Checkout
add_filter('woocommerce_default_address_fields', function ($address_fields) {

	//	$address_fields['state']['label'] = 'Регион доставки';
	//	$address_fields['state']['placeholder'] = 'Выберите регион доставки...';
	//	$address_fields['state']['priority'] = 1;
	$address_fields['address_1']['priority'] = 6; // DaData
	$address_fields['first_name']['priority'] = 91;
	$address_fields['last_name']['priority'] = 92;
	$address_fields['address_1']['placeholder'] = '';

	// All field keys in this array
	$key_fields = array('country', 'last_name', 'company', 'address_1', 'address_2', 'city', 'state', 'postcode');

	// Loop through each address fields (billing and shipping)
	foreach ($key_fields as $key_field)
		$address_fields[$key_field]['required'] = false;

	return $address_fields;

});

//default checkout state
add_filter('default_checkout_billing_state', 'change_default_checkout_state');
add_filter('default_checkout_shipping_state', 'change_default_checkout_state');
function change_default_checkout_state()
{
	return 'Московская обл.'; //set state code if you want to set it otherwise leave it blank.
}


// Hook in
add_filter('woocommerce_checkout_fields', 'custom_override_checkout_fields');

function custom_override_checkout_fields($fields)
{
	unset($fields['billing']['billing_last_name']);
	unset($fields['billing']['billing_company']);
	unset($fields['billing']['billing_address_2']);

	unset($fields['billing']['billing_first_name']['required']);
	unset($fields['billing']['billing_email']['required']);
	unset($fields['billing']['billing_phone']['required']);

	$fields['billing']['billing_first_name']['class'][0] = 'form-row-wide';
	$fields['billing']['billing_email']['class'][0] = 'form-row-first';
	$fields['billing']['billing_phone']['class'][0] = 'form-row-last';

	return $fields;
}



//Display a Custom radio buttons fields for shipping options
//local_pickup:1 - Самовывоз
//flexible_shipping_single:8 - Курьер по Москве
//flat_rate:10 - Курьер по МО
//flat_rate:2 - ТК
add_action('woocommerce_before_checkout_billing_form', 'checkout_customer_type_radio_buttons');
function checkout_customer_type_radio_buttons()
{
	$field_id = 'customer_type';

	echo '<div id="customer-type-radio">';
	//    echo '<label for="billing_state" class="">' . __("Выберите регион доставки", "woocommerce") . '<abbr class="required" title="обязательно">*</abbr></label>';

	// Get the selected radio button value (if selected)
//    $field_value = WC()->session->get( $field_id );

	// Get customer selected value on last past order
//    if( empty($field_value) )
	$field_value = WC()->checkout->get_value($field_id);

	// The default value fallback
//  if( empty($field_value) )
	//     $field_value = '';

	woocommerce_form_field($field_id, array(
		'label' => __('Регион доставки', 'woocommerce'), // Add custom field label
		'placeholder' => _x('Your NIF here....', 'placeholder', 'woocommerce'), // Add custom field placeholder
		'required' => true, // if field is required or not
//        'clear' => false, // add clear or not
		'type' => 'radio', // add field type
		'class' => array('form-group'),    // add class name
//        'type' => 'radio',
		//      'class' => array( $field_value ),
		//       'required' => true,
		'clear' => true,
		'desc_tip' => 'true',
		//	'label' => 'Набор кнопок',
//	'description' => 'Какое-то описания этих радио-кнопок',
//	'value' => get_post_meta( get_the_ID(), 'my_meta', true ),
//		'label_class' => array('hidden'),
		'options' => array(
			'Москва' => __('Москва', 'woocommerce'),
			'Московская обл.' => __('Московская обл.', 'woocommerce'),
			'Россия' => __('Россия', 'woocommerce'),
		),
	), $field_value);

	echo '</div>';
}

// Conditionally show/hide shipping methods
add_filter('woocommerce_package_rates', 'shipping_package_rates_filter_callback', 100, 2);
function shipping_package_rates_filter_callback($rates, $package)
{
	$customer_type = WC()->session->get('customer_type'); // Get the customere type

	if (!$customer_type) {
		if (isset($rates['local_pickup:1']))
			unset($rates['local_pickup:1']);

		if (isset($rates['flexible_shipping_single:8']))
			unset($rates['flexible_shipping_single:8']);

		if (isset($rates['flat_rate:10']))
			unset($rates['flat_rate:10']);

		if (isset($rates['flat_rate:2']))
			unset($rates['flat_rate:2']);
	}

	if ($customer_type === 'Москва') {
		if (isset($rates['flat_rate:10']))
			unset($rates['flat_rate:10']);

		if (isset($rates['flat_rate:2']))
			unset($rates['flat_rate:2']);
	} elseif ($customer_type === 'Московская обл.') {
		if (isset($rates['local_pickup:1']))
			unset($rates['local_pickup:1']);

		if (isset($rates['flexible_shipping_single:8']))
			unset($rates['flexible_shipping_single:8']);
	} elseif ($customer_type === 'Россия') {
		if (isset($rates['local_pickup:1']))
			unset($rates['local_pickup:1']);

		if (isset($rates['flexible_shipping_single:8']))
			unset($rates['flexible_shipping_single:8']);

		if (isset($rates['flat_rate:10']))
			unset($rates['flat_rate:10']);
	}
	return $rates;
}

// function that gets the Ajax data
add_action('wp_ajax_get_customer_type', 'wc_get_customer_type');
add_action('wp_ajax_nopriv_get_customer_type', 'wc_get_customer_type');
function wc_get_customer_type()
{
	$field_id = 'customer_type';

	if (isset($_POST[$field_id]) && !empty($_POST[$field_id])) {
		WC()->session->set($field_id, $_POST[$field_id]);
	}

	echo json_encode(WC()->session->get($field_id));

	die(); // (required)
}

// The Jquery Ajax script
add_action('wp_footer', 'custom_checkout_ajax_jquery_script');
function custom_checkout_ajax_jquery_script()
{
	$field_id = 'customer_type';

	if (WC()->session->__isset($field_id))
		WC()->session->__unset($field_id);

	// Only on checkout when billing company is not defined
	if (is_checkout() && !is_wc_endpoint_url()):
		?>
		<script type="text/javascript">
			jQuery(function ($) {
				if (typeof wc_checkout_params === 'undefined')
					return false;

				var fieldId = 'p#customer_type_field input';

				function userTypeTriggerAjax(customerType) {
					$.ajax({
						type: 'POST',
						url: wc_checkout_params.ajax_url,
						data: {
							'action': 'get_customer_type',
							'customer_type': customerType,
						},
						success: function (result) {
							// Trigger refresh checkout
							$('body').trigger('update_checkout');
							//                    console.log(result);
						}
					});
				}

				// On start
				//       if( $(fieldId).val() != '' ) {
				//            userTypeTriggerAjax( '' );
				//        }

				// On change
				$(fieldId).change(function () {
					userTypeTriggerAjax($(this).val());
				});
			});
		</script>
		<?php
	endif;
}

// Enabling, disabling and refreshing session shipping methods data
add_action('woocommerce_checkout_update_order_review', 'refresh_shipping_methods', 10, 1);
function refresh_shipping_methods($post_data)
{
	$bool = true;

	if (in_array(WC()->session->get('customer_type'), ['Москва', 'Московская обл.', 'Россия']))
		$bool = false;

	// Mandatory to make it work with shipping methods
	foreach (WC()->cart->get_shipping_packages() as $package_key => $package) {
		WC()->session->set('shipping_for_package_' . $package_key, $bool);
	}
	WC()->cart->calculate_shipping();
}

///////////////////////
// Add custom fields to a specific selected shipping method
//local_pickup:1 - Самовывоз
//flexible_shipping_single:8 - Курьер по Москве
//flat_rate:10 - Курьер по МО
//flat_rate:2 - ТК

add_action('woocommerce_after_shipping_rate', 'shipping_notice_displayed', 20, 2);
function shipping_notice_displayed($method, $index)
{

	//	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
	if (!is_checkout())
		return; // Only on checkout page

	//    if ( did_action( 'woocommerce_after_shipping_rate' ) != 1 ) {
//			return;
//		}

	//		$RR = did_action( 'woocommerce_after_shipping_rate', $method, $index );
//$R_method = array('',
//	'local_pickup:1', // - Самовывоз
//	'flexible_shipping_single:8', // - Курьер по Москве
//	'flat_rate:10', // - Курьер по МО
//	'flat_rate:2', // - ТК
//);

	$msk_method = 'flexible_shipping_single:8';
	$minimum_amount = 1500;
	$add_amount = $minimum_amount - WC()->cart->subtotal;
	$free_amount = 15000;
	$add_free = $free_amount - WC()->cart->subtotal;

	$mo_method = 'flat_rate:10';
	$mo_amount = 20000;
	$add_mo = $mo_amount - WC()->cart->subtotal;

	$local_method = 'local_pickup:1';
	$tk_method = 'flat_rate:2';
	$marr_notice = '';

	//    if( $method->id != $msk_method ) return; // Only display for "local_pickup"
//    $chosen_method_id = WC()->session->chosen_shipping_methods[ $index ];
//    $chosen_shipping_method    = explode(':', $chosen_shipping_method_id)[0];
//	  $R2 = $method->get_id();

	$chosen_method_id = WC()->session->get('chosen_shipping_methods')[0];
	if ($method->get_id() != $chosen_method_id)
		return;

	if ($chosen_method_id == $local_method) {
		$marr_notice = 'Забрать товар самостоятельно возможно с нашего склада по адресу – г. Долгопрудный, Лихачевский проезд 4с1';
	} elseif ($chosen_method_id == $tk_method) {
		$marr_notice = 'Стоимость доставки рассчитывается <strong>по тарифам ТК + 500₽</strong>.<br>Доставку осуществляем транспортными компаниями (Деловые линии, ПЭК, Байкал-Сервис, СДЭК и прочими).';
	} elseif ($chosen_method_id == $msk_method) {
		if (WC()->cart->subtotal < $minimum_amount) {
			$marr_notice = 'Сейчас курьер доставляет заказы от <strong>' . $minimum_amount . '₽</strong> из-за повышенной нагрузки на доставку.<br>Добавьте товары на <strong>' . $add_amount . '₽</strong> или выберите Самовывоз';
		} elseif (WC()->cart->subtotal >= $minimum_amount && WC()->cart->subtotal < $free_amount) {
			$marr_notice = 'Стоимость доставки <strong>500₽</strong>.<br>Кстати, при сумме от <strong>' . $free_amount . '₽</strong> у нас бесплатная доставка.<br>Вам осталось добавить товаров на <strong>' . $add_free . '₽</strong>, и мы доставим их БЕСПЛАТНО';
		} else {
			$marr_notice = 'Доставка бесплатная (при стоимости заказа от <strong>' . $free_amount . '₽</strong>)';
		}
	} elseif ($chosen_method_id == $mo_method) {
		if (WC()->cart->subtotal < $mo_amount) {
			$marr_notice = 'Сейчас курьер доставляет заказы от <strong>' . $mo_amount . '₽</strong> из-за повышенной нагрузки на доставку.<br>Добавьте товары на <strong>' . $add_mo . '₽</strong> или выберите доставку Транспортными компаниями (ТК)';
		} else {
			$marr_notice = 'Стоимость доставки до 50км от МКАД: <strong>500₽ + 30₽/км</strong>.<br>Доставка дальше 50км от МКАД рассчитывается индивидуально';
		}
	}
	//	echo '<div class="custom-mo woocommerce-info">'.$RR.' - '.$R2.' - '.$chosen_method_id.' - '.$marr_notice.'</div>';
	echo '<div class="custom-mo woocommerce-info">' . $marr_notice . '</div>';
}






// Checkout conditional fields validation
add_action('woocommerce_checkout_process', 'wps_select_checkout_field_process');
function wps_select_checkout_field_process()
{
	// HERE your shipping methods rate IDs
	$local_pickup = 'local_pickup:1';			//самовывоз
	$courier_pickup = 'flexible_shipping_single:8';			//курьер по Москве
	$post_pickup = 'flat_rate:10';				//курьер по МО
	$tk_pickup = 'flat_rate:2';				//ТК

	$chosen_shipping_method = WC()->session->get('chosen_shipping_methods')[0];
	$billing = __('Поле', 'woocommerce') . ' ';
	$address1 = __('Адрес', 'woocommerce');
	$first_name = __('Имя', 'woocommerce');
	$email = __('Email', 'woocommerce');
	$phone = __('Телефон', 'woocommerce');
	$end_text = __('  является обязательным', 'woocommerce');

	$minimum_amount = 1500;
	$mo_amount = 20000;

	if (($chosen_shipping_method == $courier_pickup) && (WC()->cart->subtotal < $minimum_amount)) {
		wc_add_notice(__("Доставка по Москве осуществляется при сумме заказа от 1500 ₽"), 'error');
	}
	if (($chosen_shipping_method == $post_pickup) && (WC()->cart->subtotal < $mo_amount)) {
		wc_add_notice(__("Доставка по Подмосковью осуществляется при сумме заказа от 20000 ₽"), 'error');
	}
	if (($chosen_shipping_method == $courier_pickup) || ($chosen_shipping_method == $post_pickup) || ($chosen_shipping_method == $tk_pickup)) {
		if (empty($_POST['billing_address_1']))
			wc_add_notice($billing . $address1 . $end_text, 'error');
	}

	if (empty($_POST['billing_first_name'])) {
		wc_add_notice($billing . $first_name . $end_text, 'error');
	}
	if (empty($_POST['billing_email'])) {
		wc_add_notice($billing . $email . $end_text, 'error');
	}
	if (empty($_POST['billing_phone'])) {
		wc_add_notice($billing . $phone . $end_text, 'error');
	}

}



add_filter('woocommerce_checkout_required_field_notice', 'marr_error_notice', 10, 2);
function marr_error_notice($error_notice, $field_label)
{
	$error_notice = sprintf(__('Поле  %s - обязательно для заполнения', 'woocommerce'), '<strong>' . esc_html($field_label) . '</strong>');

	return $error_notice;
}



//cat-custom-menu
function wpb_custom_cat_menu()
{
	register_nav_menu('cat-custom-menu', __('Cat_menu'));
}
add_action('init', 'wpb_custom_cat_menu');


//Disable WooCommerce block styles (front-end).
function slug_disable_woocommerce_block_styles()
{
	wp_dequeue_style('wc-block-style');
}
add_action('wp_enqueue_scripts', 'slug_disable_woocommerce_block_styles', 100);


//Disable WooCommerce block styles (back-end).
function slug_disable_woocommerce_block_editor_styles()
{
	wp_deregister_style('wc-block-editor');
	wp_deregister_style('wc-block-style');
}
add_action('enqueue_block_assets', 'slug_disable_woocommerce_block_editor_styles', 1, 1);



//Posts
function visual_shortcode()
{
	/*
	global $post;
		is_singular( 'post' ) { 
			$button_text = 'Монтаж гирлянд'; 
		} else {
			$button_text = 'Получить расчет и визуализацию';
		}
	*/
	return '
<h4><strong>Создаём уникальные световые решения для любых типов объектов:</strong></h4>
<div id="block-galka">
	<ul>
		<li>загородные дома</li>
		<li>тц и бизнесцентры</li>
		<li>рестораны и кафе</li>
		<li>города и улицы</li>
		<li>коттеджные посёлки</li>
		<li>муниципальные учреждения</li>
		<li>деревья и ёлки</li>
		<li>парки</li>
	</ul>
</div>
<br>
<p>Чтобы узнать примерную стоимость позвоните нам, менеджер проведет консультацию по продуктам и ценам. </p>
<p style="text-align: center;"><a href="tel:84957884952" style="color: #ff5a89;font-size: 30px;" class="callibri_phone">8 (495) 788-49-52</a></p>
<br>
<p>Хотите узнать точную стоимость – Вам потребуется оставить заявку на замер и разработку дизайн-проекта, эти услуги для Вас бесплатные.</p>
<div id="contacts">
	<div class="hole-marr">
		<div class="usliugi-btn">
		<a class="omw-open-modal button" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Заявка на монтаж</a></div>
	</div>
</div>
	';
}
add_shortcode('visual', 'visual_shortcode');


/*
function marr_posts() {
	echo do_shortcode( '[visual]' );	
	echo '<br><h2>Популярные гирлянды:</h2>';
	echo do_shortcode( '[product_categories columns="4" limit="8" ids="779,129,130,131,127,128,147,126" orderby="include"]' );		
//	echo '<p class="return-to-shop"><a class="button wc-backward" href="https://skazochniysvet.ru/catalog/">Перейти в каталог</a></p>';
}
add_filter( 'ocean_after_single_post_content', 'marr_posts' );
*/

remove_action('woocommerce_shop_loop_subcategory_title', 'woocommerce_template_loop_category_title', 10);
add_action('woocommerce_shop_loop_subcategory_title', 'custom_woocommerce_template_loop_category_title', 10);
function custom_woocommerce_template_loop_category_title($category)
{
	global $post;
	if ($post->ID != 10172) {
		?>
		<div class="woocommerce-loop-category-text">
			<h4 class="woocommerce-loop-category__title">
				<?php echo $category->name; ?>
			</h4>
		</div>
		<?php
	} else {
		?>
		<div class="woocommerce-loop-category-text">
			<h2 class="woocommerce-loop-category__title">
				<?php echo $category->name; ?>
			</h2>
		</div>
		<?php
	}
}



//vendor SKU
add_action('woocommerce_product_options_stock_status', function () {
	woocommerce_wp_text_input([
		'id' => '_vendorname',
		'label' => __('Поставщик', 'txtdomain'),
	]);
});

add_action('woocommerce_product_options_stock_status', function () {
	woocommerce_wp_text_input([
		'id' => '_vendor',
		'label' => __('SKU поставщика', 'txtdomain'),
	]);
});

add_action('woocommerce_product_options_pricing', function () {					// после цен
	woocommerce_wp_text_input([
		'id' => '_units',
		'label' => __('Ед. измерения', 'txtdomain'),
	]);
});

add_action('woocommerce_product_options_shipping', function () {					// объем
	woocommerce_wp_text_input([
		'id' => '_fullsize',
		'label' => __('Объем', 'txtdomain'),
	]);
});



add_action('woocommerce_process_product_meta', function ($post_id) {
	$product = wc_get_product($post_id);
	$name_vendor = isset($_POST['_vendorname']) ? $_POST['_vendorname'] : '';
	$num_vendor = isset($_POST['_vendor']) ? $_POST['_vendor'] : '';
	$prod_units = isset($_POST['_units']) ? $_POST['_units'] : '';
	$prod_fullsize = isset($_POST['_fullsize']) ? $_POST['_fullsize'] : '';

	$product->update_meta_data('_vendorname', sanitize_text_field($name_vendor));
	$product->update_meta_data('_vendor', sanitize_text_field($num_vendor));
	$product->update_meta_data('_units', sanitize_text_field($prod_units));
	$product->update_meta_data('_fullsize', sanitize_text_field($prod_fullsize));

	//	if ( false == $product->get_price() ) { //товары без цены - статус под заказ
//		$stockstatus = 'outofstock';
//		$product->update_meta_data('_stock_status', sanitize_text_field($stockstatus));
//	}

	$product->save();
});


//Units
add_filter('woocommerce_get_price_html', 'custom_price_suffix', 999, 2);
function custom_price_suffix($price_html, $product)
{
	global $post;
	//if ( '' === $product->get_price() || 0 == $product->get_price() ) {
	if (false == $product->get_price()) {
		$price_html = '<span class="woocommerce-Price-currencySymbol">Цена по запросу</span>';
	} else {
		$prod_units = get_post_meta($post->ID, '_units', true);

		if ($prod_units) {
			if (is_product()) {
				$price_html .= '<span class="woocommerce-Price-currencySymbol">/' . __($prod_units, 'woocommerce') . '</span> <a class="spu-open-10069"><button id="single-opt" type="submit" style="border: 1px solid;border-color: #ff5a89;color: #ff5a89;background: #fff;vertical-align: text-bottom;padding: 8px 20px;display: none;">Узнать оптовую цену</button></a>';
			} else {
				$price_html .= '<span class="woocommerce-Price-currencySymbol">/' . __($prod_units, 'woocommerce') . '</span>';
			}
		} else {
			if (is_product()) {
				$price_html .= '<span class="woocommerce-Price-currencySymbol">/шт</span> <a class="spu-open-10069"><button id="single-opt" type="submit" style="border: 1px solid;border-color: #ff5a89;color: #ff5a89;background: #fff;vertical-align: text-bottom;padding: 8px 20px;display: none;">Узнать оптовую цену</button></a>';
			} else {
				$price_html .= '<span class="woocommerce-Price-currencySymbol">/шт</span>';
			}
		}
	}
	return $price_html;
}


add_filter('woocommerce_loop_add_to_cart_link', 'ts_replace_add_to_cart_button', 10, 2);
function ts_replace_add_to_cart_button($button, $product)
{

	if (false == $product->get_price()) {
		$button_text = __("Подробнее", "woocommerce");
		$button_link = $product->get_permalink();
		$button = '<a class="button" href="' . $button_link . '">' . $button_text . '</a>';
	}
	return $button;
}



add_filter('woocommerce_cart_item_price', 'sv_change_product_price_cart', 10, 3);
function sv_change_product_price_cart($price, $cart_item, $cart_item_key)
{

	$unit_price = get_post_meta($cart_item['product_id'], '_units', true);

	if (!empty($unit_price)) {
		$price = $price . '<span class="woocommerce-Price-currencySymbol">/' . $unit_price . '</span>';
	}

	return $price;
}


// Customise the message when no products found.
add_action('wp_head', 'dcwd_change_no_products_found_text');
function dcwd_change_no_products_found_text()
{
	// Remove the original code that uses the no-products-found.php template.
	remove_action('woocommerce_no_products_found', 'wc_no_products_found');
	// and add in my own code.
	add_action('woocommerce_no_products_found', 'dcwd_no_products_found');
}


function dcwd_no_products_found()
{
	$message = 'Товаров не найдено. Попробуйте изменить запрос или воспользуйтесь поиском';
	?>
	<h4>Простите, по вашему запросу товаров сейчас нет!</h4>
	<p>Измените запрос или вернитесь в каталог</p>
	<p class="return-to-shop"><a class="button wc-backward" href="https://skazochniysvet.ru/katalog/">Перейти в каталог</a>
	</p>
	<?php
}


//Галерея (мета-данные)
function get_post_gallery_images_with_info($postvar = NULL)
{
	if (!isset($postvar)) {
		global $post;
		$postvar = $post;//if the param wasnt sent
	}
	$post_content = $postvar->post_content;
	preg_match('/\[gallery.*ids=.(.*).\]/', $post_content, $ids);
	$images_id = explode(",", $ids[1]); //we get the list of IDs of the gallery as an Array
	$image_gallery_with_info = array();
	//we get the info for each ID
	foreach ($images_id as $image_id) {
		$attachment = get_post($image_id);
		array_push(
			$image_gallery_with_info,
			array(
				'alt' => get_post_meta($attachment->ID, '_wp_attachment_image_alt', true),
				'caption' => $attachment->post_excerpt,
				'description' => $attachment->post_content,
				'href' => get_permalink($attachment->ID),
				'src' => $attachment->guid,
				'title' => $attachment->post_title
			)
		);
	}
	return $image_gallery_with_info;
}


//return to shop link woocommerce
add_filter('woocommerce_return_to_shop_redirect', 'store_mall_wc_empty_cart_redirect_url');
function store_mall_wc_empty_cart_redirect_url()
{
	$url = 'https://skazochniysvet.ru/katalog/'; // change this link to your need
	return esc_url($url);
}


//single product meta
add_action('woocommerce_single_product_summary', 'addbrand', 40);
function addbrand()
{
	global $product;

	?>
	<div class="product_meta">
		<?php if (wc_product_sku_enabled() && ($product->get_sku() || $product->is_type('variable'))): ?>
			<span class="sku_wrapper"><?php esc_html_e('SKU:', 'woocommerce'); ?> <span
					class="sku"><?php echo ($sku = $product->get_sku()) ? $sku : esc_html__('N/A', 'woocommerce'); ?></span></span>
		<?php endif; ?>
	</div>
	<?php
	/*   
	   ?>
	   <div class="product_meta">
	   <?php echo wc_get_product_category_list( $product->get_id(), ', ', '<span class="posted_in">' . _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'woocommerce' ) . ' ', '</span>' ); ?> 
	   </div>
	   <?php

		$brand_attributes = $product->get_attribute('brand');
		if ( $brand_attributes ) {
			echo '<span class="posted_in">Бренд: <font style="color: #ababab;font-weight: 400;">' . $brand_attributes . '</font></span>';
		}
	*/
}


//Related
add_filter('woocommerce_after_single_product_summary', 'arrtags', 18);
function arrtags()
{
	global $product;
	//$cat = get_the_terms( $product->get_id(), 'product_cat' );
	if (is_product()) {
		//9 мая
		if (has_term(array('arki', 'den-goroda', 'konsoli-9-maya', 'obemno-prostranstvennye-kompoziczii', 'peretyazhki', 'flagovye-kompoziczii'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/9-maya/arki/">Арки</a></span>
<span><a href="https://skazochniysvet.ru/9-maya/den-goroda/">День города</a></span>
<span><a href="https://skazochniysvet.ru/9-maya/konsoli-9-maya/">Консоли 9 мая</a></span>
<span><a href="https://skazochniysvet.ru/9-maya/obemno-prostranstvennye-kompoziczii/">Объемные композиции</a></span>
<span><a href="https://skazochniysvet.ru/9-maya/peretyazhki/">Перетяжки</a></span>
<span><a href="https://skazochniysvet.ru/9-maya/flagovye-kompoziczii/">Флаговые композиции</a></span>
';
			echo '</div>';
		}
		//Акриловые фигуры
		elseif (has_term(array('figury-3d-kruplie', 'figury-3d-malie'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/zanaves-figurnyj/">гирлянда занавес звезды</a></span>
<span><a href="https://skazochniysvet.ru/karkasnaya-illyuminacziya/snezhinki/">Снежинки</a></span>
<span><a href="https://skazochniysvet.ru/karkasnaya-illyuminacziya/snegoviki/">снеговик</a></span>
<span><a href="https://skazochniysvet.ru/girlyandy-na-batarejkah/svetodiodnye-niti-na-batarejkah/">нить на батарейках</a></span>
<span><a href="https://skazochniysvet.ru/karkasnaya-illyuminacziya/obemnye-figury/">Объемные 3D фигуры</a></span>
<span><a href="https://skazochniysvet.ru/uslugi/">Установка световых фигур</a></span>
';
			echo '</div>';
		}
		//Ретро гирлянды|Белт-лайт
		elseif (has_term(array('retro-girlyandy', 'komplektuyushhie-dlya-belt-lajt', 'dvuhjilniy', 'pyatijilniy', 'gotovie-komlekty-belt-layt', 'lampy-dlya-belt-layta'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/zanaves-figurnyj/">гирлянда занавес звезды</a></span>
<span><a href="https://skazochniysvet.ru/belt-layt/">belt light</a></span>
<span><a href="https://skazochniysvet.ru/belt-layt/gotovie-komlekty-belt-layt/">Наборы гирлянд Белт-лайт</a></span>
';
			echo '</div>';
		}
		//Гибкий неон
		elseif (has_term(array('gibkij-neon-220v', 'komplektuyushhie-dlya-gibkogo-neona', 'gibkij-neon-12v'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/gibkiy-neon/gibkij-neon-12v/">Гибкий неон 12 вольт</a></span>
<span><a href="https://skazochniysvet.ru/dyuralayt/">дюралайт</a></span>
<span><a href="https://skazochniysvet.ru/uslugi/">гибкий неон подключение</a></span>
';
			echo '</div>';
		}
		//Гирлянда Бахрома
		elseif (has_term(array('bahroma-kauchuk', 'bahroma-pvh', 'komplektuyushhie-dlya-bahromy', 'flash-bahroma'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/bahroma/?filter_czvet-svecheniya=zheltyj">гирлянда бахрома желтая</a></span>
<span><a href="https://skazochniysvet.ru/girlyandy-na-batarejkah/svetodiodnaya-bahroma-na-batarejkah/">гирлянда бахрома на батарейках</a></span>
<span><a href="https://skazochniysvet.ru/bahroma/flash-bahroma/">гирлянда бахрома мерцающая</a></span>
<span><a href="https://skazochniysvet.ru/bahroma/bahroma-pvh/">Айсикл</a></span>
';
			echo '</div>';
		}
		//Гирлянда Занавес
		elseif (has_term(array('zanaves-chejzing-svetovye-effekty', 'zanaves-figurnyj', 'vodopad', 'postoyannoe-svechenie-dojd', 'mercanie-dojd', 'aksessuary-dojd'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/bahroma/?filter_czvet-svecheniya=zheltyj">гирлянда бахрома желтая</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/">гирлянда штора</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/zanaves-figurnyj/">гирлянда занавес звезды</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/mercanie-dojd/">Занавес с мерцанием</a></span>
';
			echo '</div>';
		}
		//Гирлянда Мультишарики
		elseif (has_term(array('girlyanda-iz-sharikov'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/belt-layt/gotovie-komlekty-belt-layt/">Наборы гирлянд Белт-лайт</a></span>
<span><a href="https://skazochniysvet.ru/nit/girlyanda-na-provoloke-rosa/">гирлянда нить роса</a></span>
';
			echo '</div>';
		}
		//Гирлянда Нить
		elseif (has_term(array('girlyanda-na-provoloke-rosa', 'nit-kauchuk', 'nit-pvh', 'aksessuary-dlya-niti'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/nit/girlyanda-na-provoloke-rosa/">гирлянда нить роса</a></span>
<span><a href="https://skazochniysvet.ru/nit/?wpf_filter_stepen-vlagozashhity-ip=ip-65">гирлянда нить уличная</a></span>
<span><a href="https://skazochniysvet.ru/nit/?wpf_filter_dlina-m=20m">гирлянда нить 20 метров</a></span>
<span><a href="https://skazochniysvet.ru/nit/">гирлянда нить от сети</a></span>
<span><a href="https://skazochniysvet.ru/girlyandy-na-batarejkah/svetodiodnye-niti-na-batarejkah/">нить на батарейках</a></span>
<span><a href="https://skazochniysvet.ru/nit/nit-kauchuk/">Дюраплей LED</a></span>
';
			echo '</div>';
		}
		//Гирлянда Сеть
		elseif (has_term(array('svetodiodnye-seti', 'girlanda-setka-svetodiodnaya'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/svetodiodnaya-setka/?wpf_filter_czvet-svecheniya=zheltyj">Гирлянда сеть желтая</a></span>
<span><a href="https://skazochniysvet.ru/svetodiodnaya-setka/">гирлянда сетка</a></span>
<span><a href="https://skazochniysvet.ru/svetodiodnaya-setka/?wpf_filter_razmer-m=2h2">гирлянда сетка 2x2</a></span>
';
			echo '</div>';
		}
		//Гирлянды для деревьев
		elseif (has_term(array('postoyannoe-svechenie-dereviya', 's-effectom-mercanie-dereviya', 's-kontrollerom-dereviya', 'cliplight'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/girlyandyi-na-derevya/">гирлянда на дерево</a></span>
<span><a href="https://skazochniysvet.ru/girlyandyi-na-derevya/cliplight/">клип лайт</a></span>
<span><a href="https://skazochniysvet.ru/girlyandyi-na-derevya/s-effectom-mercanie-dereviya/">гирлянда на дерево с мерцанием</a></span>
';
			echo '</div>';
		}
		//Гирлянды на батарейках
		elseif (has_term(array('komplektuyushhie-dlya-girlyand-na-batarejkah', 'svetodiodnaya-bahroma-na-batarejkah', 'svetodiodnye-niti-na-batarejkah'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/girlyandy-na-batarejkah/">Гирлянды на батарейках</a></span>
<span><a href="https://skazochniysvet.ru/girlyandy-na-batarejkah/svetodiodnaya-bahroma-na-batarejkah/">бахрома на батарейках</a></span>
<span><a href="https://skazochniysvet.ru/girlyandy-na-batarejkah/svetodiodnye-niti-na-batarejkah/">нить на батарейках</a></span>
<span><a href="https://skazochniysvet.ru/svetodiodnaya-setka/">гирлянда сетка</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/">гирлянда штора</a></span>
';
			echo '</div>';
		}
		//Дюралайт светодиодный 
		elseif (has_term(array('dyuralajt-fiksing-postoyannoe-svechenie-24v', 'duralayt-fixing', 'duralayt-chaizing', 'duralayt-s-mercaniem', 'aksessuary-dlya-duralayta'), 'product_cat', $product->get_id())) {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/dyuralayt/">дюралайт светодиодный уличный</a></span>
<span><a href="https://skazochniysvet.ru/dyuralayt/aksessuary-dlya-duralayta/">дюралайт коннектор</a></span>
<span><a href="https://skazochniysvet.ru/dyuralayt/duralayt-chaizing/">Дюралайт с динамикой</a></span>
<span><a href="https://skazochniysvet.ru/dyuralayt/duralayt-s-mercaniem/">Дюралайт с мерцанием</a></span>
';
			echo '</div>';
		}
		//остальное
		else {
			echo '<h4 style="margin: 20px 0 0 0;">C этим товаром искали</h4><div class="add-cats">';
			echo '
<span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>
<span><a href="https://skazochniysvet.ru/girlyanda-dozhd/zanaves-figurnyj/">гирлянда занавес звезды</a></span>
<span><a href="https://skazochniysvet.ru/belt-layt/gotovie-komlekty-belt-layt/">Наборы гирлянд Белт-лайт</a></span>
<span><a href="https://skazochniysvet.ru/dyuralayt/">дюралайт</a></span>
<span><a href="https://skazochniysvet.ru/svetodiodnaya-setka/">гирлянда сетка</a></span>
';
			echo '</div>';
		}
	}
}


/*
// New order notification only for "Pending" Order status
add_action( 'woocommerce_checkout_order_processed', 'pending_new_order_notification', 20, 1 );
function pending_new_order_notification( $order_id ) {

	// Get an instance of the WC_Order object
	$order = wc_get_order( $order_id );

	// Only for "pending" order status
	//if ( $order->get_status() === 'pending' ) {
	if( $order->has_status( 'pending' ) && 'rbspayment' == $order->get_payment_method() ) {    

		// Send "New Email" notification (to admin)
		WC()->mailer()->get_emails()['WC_Email_New_Order']->trigger( $order_id );
	}
}
*/


//featured_products
add_action('woocommerce_order_status_completed', 'order_completed_featured_products', 20, 2);
function order_completed_featured_products($order_id, $order)
{
	foreach ($order->get_items() as $item_id => $item) {
		$product = $item->get_product();
		if ($product) {
			$product->set_featured(!$product->get_featured());
			$product->save();
		}
	}
}


//Opt
function opt_button()
{
	echo ' <a class="spu-open-10069"><button type="submit" style="border-color: #fff;border: 2px solid;">Оптовая цена</button></a>';
}
//add_filter( 'woocommerce_after_add_to_cart_button', 'opt_button' );


// The custom replacement button function
function custom_product_button()
{
	$button_text = __("Узнать цену", "woocommerce");
	$button_link = '#';

	// Display button
	echo '<div class="oneclick"><a class="spu-open-14512"><button type="submit">' . $button_text . '</button></a></div>';
}

//woocommerce_product_meta_start
add_action('woocommerce_single_product_summary', 'replace_single_add_to_cart_button', 1);
function replace_single_add_to_cart_button($product)
{
	global $product;
	$stockstatus = get_post_meta($product->get_id(), '_stock_status', true);

	if (false == $product->get_price() || $stockstatus == 'onbackorder') {
		remove_action('woocommerce_simple_add_to_cart', 'woocommerce_simple_add_to_cart', 30);
		add_action('woocommerce_simple_add_to_cart', 'custom_product_button', 30);
	}
}




//featured
add_action('ocean_after_archive_product_image', 'marr_featured', 10);
function marr_featured()
{
	global $product;
	$product_id = $product->get_id();
	$featured_product_ids = wc_get_featured_product_ids();

	if (in_array($product_id, $featured_product_ids)) {
		echo '<span class="onsale" style="background-color: #d1a926;opacity: 0.9;box-shadow: 0px 0px 7px 1px rgb(165 130 65 / 90%);">ХИТ</span>';
	}
}


//Year
function date_shortcode()
{
	$year = date('Y');
	return $year;
}
add_shortcode('date', 'date_shortcode');

function newyear_shortcode()
{
	$month_now = date('m'); //08
	$month_switch = date('07');

	if ($month_now > $month_switch) {
		$year = date('Y') . '-' . date('Y', strtotime(' + 1 years'));
	} else {
		$year = date('Y');
	}
	return ' в ' . $year;
}
add_shortcode('newyear', 'newyear_shortcode');

// To allow Rank Math Frontend title to parse shortcode.
add_filter(
	'rank_math/frontend/title',
	function ($title) {

		global $post;
		$additional_text = '';
		if (is_singular('post') && in_category('girlyandi')) {
			$additional_text = do_shortcode('[newyear]');
			$title = $title . $additional_text;
		}

		return $title;
	}
);



/*
//tag page
function marr_tag_categories( $args = array() ) {
global $post, $product;
	if ( is_product_tag() ) {

		echo '<div class="add-cats"><span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>';

		foreach ( $terms as $term ) {
			 //echo '<li class="category">';                 
			 echo '<span>';
			 //woocommerce_subcategory_thumbnail( $term );
			 echo '<a href="' .  esc_url( get_term_link( $term ) ) . '" class="' . $term->slug . '">';
			echo $term->name;
			 echo '</a>';
			 echo '</span>';
			 //echo '</li>';
		}
		echo '</div>';


	//echo do_shortcode('[wpf-filters id=2]');

$args = array(
// 'parent' => $parentid
);	
$categories = wp_get_object_terms( $post->ID, 'product_cat', $args );

if ( ! empty( $categories ) ) {
	$category_links = [];

	foreach ( $categories as $category ) {
		$category_links[] = '<a href="' . esc_url( get_term_link( $category ) ) . '">' . $category->name . '</a>';
	}

	echo implode( ', ', $category_links );
}

	}		
}
add_action( 'woocommerce_before_main_content', 'marr_tag_categories', 50 );




function marr_search_categories() {
global $post, $product, $wpdb;
	if ( is_search() ) {
		$val = get_search_query();
		$categories = get_terms( ['taxonomy' => 'product_cat'] );

		foreach($categories as $cat){
			if (stristr($cat->name , $val)){
				echo '<tr><td><a href="'.get_term_link( $cat ).'" >' .$cat->name.'</a></td></tr>';
				break;
			}
		}
	}
}	
add_action( 'ocean_before_content_inner', 'marr_search_categories', 50 );
*/



//change woocommerce product title from H2 to span
function prefix_archive_product_title_tag($tag)
{
	$tag = 'span';
	return $tag;
}
add_filter('ocean_product_archive_title_tag', 'prefix_archive_product_title_tag');


//image_sizes
function remove_extra_image_sizes()
{
	foreach (get_intermediate_image_sizes() as $size) {
		if (in_array($size, array('ocean-thumb-m', 'ocean-thumb-ml', 'ocean-thumb-l'))) {
			remove_image_size($size);
		}
	}
}
add_action('init', 'remove_extra_image_sizes');

//disable the scaling
add_filter('big_image_size_threshold', '__return_false');

//image_sizes для плагина поиска, который в шапке сайта
add_filter('dgwt/wcas/suggestion_details/product/thumb_size', function ($size) {
	//return 'woocommerce_thumbnail';
	return 'thumbnail';
});

/*
add_filter( 'rank_math/frontend/canonical', function( $canonical ) {
	if ( ! isset( $_GET['add-to-cart'] ) ) {
		return $canonical;
	}
	$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";  
	return $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];  
});

add_filter( 'rank_math/frontend/canonical', function( $canonical ) {
	//$paged = intval( get_query_var( 'paged' ) );
	global $post;
	$term = get_queried_object();
	//$post_slug = $term->slug;
	$term_id = $term->term_id;

	if ( is_category() && is_paged() ) {
		$canonical = get_category_link( $term_id );
	}
	return $canonical;
});
*/

//Change the Focus Keyword Limit
add_filter('rank_math/focus_keyword/maxtags', function () {
	return 10; // Number of Focus Keywords. 
});


//product_description
//add_filter('woocommerce_product_description_heading', '__return_empty_string'); //удалить заголовок
add_filter('woocommerce_product_additional_information_heading', '__return_empty_string'); //удалить заголовок
add_filter('woocommerce_product_description_heading', 'filter_woocommerce_product_description_heading', 10, 1);//изменить заголовок
function filter_woocommerce_product_description_heading($heading)
{
	global $product;

	// Is a WC product
	if (is_a($product, 'WC_Product')) {
		// Get title and append to existing string
		$heading = $product->get_name() . ' купить в интернет-магазине Сказочный свет';
	}

	return $heading;
}


//before-after beer-slider
add_image_size('before-after', 1140, 630, array('center', 'center'));

function before_after_shortcode($atts)
{ //before-after: 1140×630
//[before_after_shortcode img1="https://skazochniysvet.ru/wp-content/uploads/2022/07/lighting-do-600x338.jpg" img2="https://skazochniysvet.ru/wp-content/uploads/2022/07/lighting-posle-600x338.jpg"]
	$atts = shortcode_atts(array(
		'img1' => 'https://skazochniysvet.ru/wp-content/uploads/2022/07/lighting-do-600x338.jpg',
		'img2' => 'https://skazochniysvet.ru/wp-content/uploads/2022/07/lighting-posle-600x338.jpg',
	), $atts, 'bartag');
	//$size = 'post-category-slider-size';

	return '
	<div id="beer-slider" class="beer-slider" data-beer-label="После">
		<img width="600" height="338" src="' . esc_html($atts['img2']) . '">
		<div class="beer-reveal" data-beer-label="До">
			<img width="600" height="338" src="' . esc_html($atts['img1']) . '">
		</div>
	</div>
	';
}
add_shortcode('before_after_shortcode', 'before_after_shortcode');


//FAQ
function faq_product_tags()
{
	$term = get_queried_object();
	if (is_product_tag()) {
		$tag_slug = $term->slug;
		$tag_title = $term->name;
		$list_1 = '';
		$list_2 = '';
		$list_3 = '';
		$min = PHP_FLOAT_MAX;
		$max = 0;

		$featured = get_posts(array(
			'post_type' => 'product',
			'posts_per_page' => 3,
			'post_status' => 'publish',
			'order' => 'asc',
			'fields' => 'ids',
			'tax_query' => array(
				'relation' => 'AND',
				array(
					'taxonomy' => 'product_tag',
					'field' => 'slug',
					'terms' => $tag_slug,
				),
				array(
					'taxonomy' => 'product_visibility',
					'field' => 'name',
					'terms' => 'featured',
					'operator' => 'IN',
				),
			)
		));

		$minmax = get_posts(array(
			'post_type' => 'product',
			'posts_per_page' => -1,
			'post_status' => 'publish',
			'orderby' => 'meta_value_num',
			'fields' => 'ids',
			'tax_query' => array(
				'relation' => 'AND',
				array(
					'taxonomy' => 'product_tag',
					'field' => 'slug',
					'terms' => $tag_slug,
				),
			)
		));

		$cheapest = get_posts(array(
			'post_type' => 'product',
			'posts_per_page' => 3,
			'post_status' => 'publish',
			'orderby' => 'meta_value_num',
			'meta_key' => '_price',
			'order' => 'asc',
			'fields' => 'ids',
			'tax_query' => array(
				'relation' => 'AND',
				array(
					'taxonomy' => 'product_tag',
					'field' => 'slug',
					'terms' => $tag_slug,
				),
			)
		));

		foreach ($featured as $product_id) {
			$product = wc_get_product($product_id);
			$list_1 .= '<a href="' . get_permalink($product_id) . '">' . $product->get_title() . '</a>, ';
		}

		foreach ($minmax as $product_id) { //21-22690
			$product = wc_get_product($product_id);
			if ($product->is_type('simple')) {
				$product_price = $product->get_price();
				$min = $product_price < $min ? $product_price : $min;
				$max = $product_price > $max ? $product_price : $max;
			}
		}
		if ($min && $max)
			$list_2 = wc_format_price_range($min, $max);

		foreach ($cheapest as $product_id) {
			$product = wc_get_product($product_id);
			$list_3 .= '<a href="' . get_permalink($product_id) . '">' . $product->get_title() . '</a>, ';
		}

		if (!is_paged()) { //только на 1-ую страницу архива
			echo '<div class="term-description faq">
		<h4>Часто задаваемые вопросы и ответы</h4>
		<h2>' . $tag_title . ': Какие самые популярные товары?</h2><p>' . $list_1 . '</p>
		<h2>Сколько стоят товары группы ' . $tag_title . '?</h2><p>Цены в диапазоне ' . $list_2 . '</p>
		<h2>' . $tag_title . ': Какие самые недорогие товары?</h2><p>' . $list_3 . '</p></div>';

			?>
			<script type="application/ld+json">
									{
									  "@context": "https://schema.org",
									  "@type": "FAQPage",
									  "mainEntity": [{
										"@type": "Question",
										"name": "<?php echo $tag_title ?>: Какие самые популярные товары?",
										"acceptedAnswer": {
										  "@type": "Answer",
										  "text": "<?php echo addslashes($list_1) ?>"
										}
									  }, {
										"@type": "Question",
										"name": "Сколько стоят товары группы <?php echo $tag_title ?>?",
										"acceptedAnswer": {
										  "@type": "Answer",
										  "text": "<?php echo addslashes($list_2) ?>"  
										}
									  }, {
										"@type": "Question",
										"name": "<?php echo $tag_title ?>: Какие самые недорогие товары?",
										"acceptedAnswer": {
										  "@type": "Answer",
										  "text": "<?php echo addslashes($list_3) ?>"
										}
									  }]
									}
								</script>
			<?php
		} //if ( !is_paged()
	}// if ( is_product_tag()
}
//add_action( 'woocommerce_after_shop_loop', 'faq_product_tags', 110 );	//после описания
//add_action( 'woocommerce_after_shop_loop', 'faq_product_tags', 90 ); 	//до описания


//TAGs
function marr_tags_cloud()
{
	/*
		$term = get_queried_object(); 
		$terms = get_terms( array('taxonomy' => 'product_tag', 'hide_empty' => true) );

		if ( is_product_tag() || is_product_category() ) {		

			echo '<div class="tags-cloud " style="padding: 14px 0;background-color: #f4f4f4;"><div class="container clr"><h2>Популярные запросы в категории ' . $term->name . '</h2><div class="add-cats"><span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>';

			foreach ( $terms as $term ) { 
				echo '<span><a href="' . get_term_link( $term->term_id, 'product_tag' ) . '" rel="tag">' . $term->name . '</a></span>';
			}
			echo '</div></div></div>';

		} elseif ( is_search() ) {

			echo '<div class="tags-cloud " style="padding: 14px 0;background-color: #f4f4f4;"><div class="container clr"><h4>Вместе с этим запросом ищут:</h4><div class="add-cats"><span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>';

			foreach ( $terms as $term ) { 
				echo '<span><a href="' . get_term_link( $term->term_id, 'product_tag' ) . '" rel="tag">' . $term->name . '</a></span>';
			}
			echo '</div></div></div>';

		} elseif ( is_single() || is_home() || is_front_page() ) {
	*/
	?>
	<div class="goroda">
		<div class="container clr">
			<h2>Монтаж гирлянд и подсветки: Москва и московская область</h2>
			<div id="territory" class="add-cats">
				<?php // Меню городов
					wp_nav_menu(array(
						'theme_location' => 'goroda-menu',
						'container_class' => 'territory-item'
					));
					?>
				<div class="region-banner__button-more">
					<button id="show_all_regions">Показать все регионы</button>
				</div>
			</div>
		</div>
	</div>
	<?php

	//	}

}
add_action('ocean_after_content_wrap', 'marr_tags_cloud', 30);


//tapbar
add_action('ocean_before_main', 'marr_tapbar');
function marr_tapbar()
{
	if (!is_cart() && !is_checkout()) {
		?>
		<div class="tapbar-wrapper">
			<nav class="tapbar" role="tablist">
				<div class="tapbar__container">
					<ul class="tapbar__list">
						<li class="tapbar__item tapbar__item--home callibri_phone1">
							<a href="tel:+74956176959" class="tapbar__tab" role="tab">
								<svg version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 77.000001 77.141435"
									xml:space="preserve" width="77" height="77.141434" xmlns="http://www.w3.org/2000/svg"
									xmlns:svg="http://www.w3.org/2000/svg">
									<defs id="defs3478" />
									<path
										d="m 53.232303,77.141429 c -0.557435,0 -1.119079,-0.05356 -1.678427,-0.162983 -0.0153,-0.0023 -0.03061,-0.0046 -0.04591,-0.0073 C 50.698403,76.831913 31.51185,73.397394 17.085876,58.97142 5.4566416,47.342568 1.5339367,32.4154 0.37698167,26.445834 0.16120038,25.735745 0.03724091,24.995431 0.00892918,24.243258 c -0.0088,-0.08379 -0.0110951,-0.167575 -0.006887,-0.25098 -0.0206599,-2.3449 0.87536804,-4.541354 2.53083902,-6.196825 l 4.9040507,-4.904051 c 0.2869432,-0.286943 0.6764208,-0.448397 1.0819672,-0.448397 0.4055464,0 0.795024,0.161454 1.0819672,0.448397 L 25.470356,28.761274 c 0.59799,0.597607 0.59799,1.56671 0,2.163935 l -4.903286,4.90405 c -0.125107,0.125107 -0.250979,0.243711 -0.37953,0.357723 -2.290572,2.033853 -2.73476,5.595775 -1.0307,8.283094 1.637107,2.581341 3.48923,4.911702 5.504336,6.926809 2.386985,2.386602 5.219306,4.549006 8.417384,6.425615 2.615774,1.534954 5.978748,1.042942 8.179411,-1.196362 l 0.05318,-0.05356 4.904051,-4.903668 c 0.59799,-0.59799 1.566327,-0.59799 2.163935,0 L 64.248626,67.5384 c 0.59799,0.597607 0.59799,1.566709 0,2.163934 l -4.903668,4.904051 c -1.64208,1.642463 -3.839683,2.535047 -6.112655,2.535047 z m -1.279767,-3.19999 c 0.04209,0.0054 0.08417,0.01186 0.125872,0.02066 1.858245,0.385651 3.765843,-0.182879 5.102616,-1.519269 L 61.002342,68.621129 47.297169,54.915956 43.43147,58.781655 c -3.17627,3.232128 -8.074581,3.927296 -11.901639,1.68187 -3.422658,-2.008603 -6.461578,-4.330547 -9.032207,-6.901558 -2.173881,-2.173882 -4.167563,-4.680618 -5.924803,-7.452107 -2.498701,-3.941069 -1.817307,-9.191364 1.58584,-12.21345 0.08646,-0.07575 0.167574,-0.153037 0.247153,-0.232616 L 22.225602,29.844007 8.5192821,16.137686 4.6971986,19.959387 c -1.0834976,1.08388 -1.6635054,2.528543 -1.6336633,4.06962 0.00115,0.01683 0.00191,0.03328 0.0023,0.05012 0.015304,0.526445 0.1017692,1.04256 0.2571011,1.533425 0.017599,0.05624 0.032138,0.114012 0.043233,0.172166 C 4.4492843,31.4199 8.1653902,45.722679 19.250197,56.807869 32.557476,70.115148 50.64255,73.696964 51.952541,73.94144 Z m 23.5171,-31.495269 c -0.845143,0 -1.530364,-0.685221 -1.530364,-1.530364 0,-20.873014 -16.981681,-37.8550785 -37.855078,-37.8550785 -0.845143,0 -1.530364,-0.6852203 -1.530364,-1.5303637 C 34.55383,0.68522038 35.239051,0 36.084194,0 58.645582,0 77,18.3548 77,40.915806 c 0,0.845143 -0.685221,1.530364 -1.530364,1.530364 z m -9.495907,0 c -0.845144,0 -1.530364,-0.685221 -1.530364,-1.530364 0,-15.772694 -12.831718,-28.604412 -28.604029,-28.604412 -0.845144,0 -1.530364,-0.68522 -1.530364,-1.530364 0,-0.8451432 0.68522,-1.5303636 1.530364,-1.5303636 17.45992,0 31.664757,14.2048366 31.664757,31.6651396 0,0.845143 -0.685221,1.530364 -1.530364,1.530364 z m -9.472187,0 c -0.845143,0 -1.530364,-0.685221 -1.530364,-1.530364 0,-10.54918 -8.582662,-19.131843 -19.131842,-19.131843 -0.845144,0 -1.530364,-0.68522 -1.530364,-1.530364 0,-0.845143 0.68522,-1.530363 1.530364,-1.530363 12.236788,0 22.19257,9.955398 22.19257,22.19257 0,0.845143 -0.68522,1.530364 -1.530364,1.530364 z"
										id="path3443" style="fill:#999999;fill-opacity:1;stroke-width:0.382591" />
									<g id="g3445" transform="translate(-0.18466158)"></g>
									<g id="g3447" transform="translate(-0.18466158)"></g>
									<g id="g3449" transform="translate(-0.18466158)"></g>
									<g id="g3451" transform="translate(-0.18466158)"></g>
									<g id="g3453" transform="translate(-0.18466158)"></g>
									<g id="g3455" transform="translate(-0.18466158)"></g>
									<g id="g3457" transform="translate(-0.18466158)"></g>
									<g id="g3459" transform="translate(-0.18466158)"></g>
									<g id="g3461" transform="translate(-0.18466158)"></g>
									<g id="g3463" transform="translate(-0.18466158)"></g>
									<g id="g3465" transform="translate(-0.18466158)"></g>
									<g id="g3467" transform="translate(-0.18466158)"></g>
									<g id="g3469" transform="translate(-0.18466158)"></g>
									<g id="g3471" transform="translate(-0.18466158)"></g>
									<g id="g3473" transform="translate(-0.18466158)"></g>
								</svg>
								<span>Звонок</span>
							</a>
						</li>
						<li class="tapbar__item tapbar__item--home">
							<a href="#popup:marquiz_68f7a8abe8ffd20019646e0b" class="tapbar__tab" role="tab">
								<svg version="1.1" id="Layer_1" x="0px" y="0px" viewBox="0 0 77 77" xml:space="preserve"
									width="77" height="77" xmlns="http://www.w3.org/2000/svg"
									xmlns:svg="http://www.w3.org/2000/svg">
									<defs id="defs5831" />
									<g id="g5941" style="fill:#999999;fill-opacity:1"
										transform="matrix(0.15039062,0,0,0.1505447,0,-0.03944271)">
										<g id="g5730" style="fill:#999999;fill-opacity:1">
											<g id="g5728" style="fill:#999999;fill-opacity:1">
												<polygon
													points="233.481,236.328 233.481,279.869 273.35,279.869 273.35,236.328 257.613,236.328 257.613,264.131 249.219,264.131 249.219,236.328 "
													id="polygon5726" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5736" style="fill:#999999;fill-opacity:1">
											<g id="g5734" style="fill:#999999;fill-opacity:1">
												<path
													d="m 307.934,206.568 v -59.42 h -25.18 v -30.426 h -53.508 v 30.426 h -24.131 v 59.42 C 177.161,224.186 160,255.01 160,288.262 c 0,53.224 43.301,96.525 96.525,96.525 53.224,0 96.525,-43.301 96.525,-96.525 -0.001,-33.178 -17.184,-64.079 -45.116,-81.694 z m -62.95,-74.109 h 22.033 v 14.688 h -22.033 z m -24.132,30.426 h 71.344 v 43.016 h -71.344 z m 35.673,206.164 c -44.546,0 -80.787,-36.241 -80.787,-80.787 0,-26.755 13.274,-51.635 35.09,-66.623 h 91.385 c 21.803,14.99 35.099,39.926 35.099,66.623 -0.001,44.546 -36.241,80.787 -80.787,80.787 z"
													id="path5732" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5742" style="fill:#999999;fill-opacity:1">
											<g id="g5740" style="fill:#999999;fill-opacity:1">
												<path
													d="m 310.715,288.262 c 0,29.881 -24.31,54.19 -54.19,54.19 v 15.738 c 38.558,0 69.928,-31.369 69.928,-69.928 z"
													id="path5738" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5748" style="fill:#999999;fill-opacity:1">
											<g id="g5746" style="fill:#999999;fill-opacity:1">
												<rect x="248.131" y="0.26199999" width="15.738" height="101.77" id="rect5744"
													style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5754" style="fill:#999999;fill-opacity:1">
											<g id="g5752" style="fill:#999999;fill-opacity:1">
												<polygon
													points="392.432,363.279 392.432,406.82 432.301,406.82 432.301,363.279 416.563,363.279 416.563,391.082 408.17,391.082 408.17,363.279 "
													id="polygon5750" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5760" style="fill:#999999;fill-opacity:1">
											<g id="g5758" style="fill:#999999;fill-opacity:1">
												<path
													d="m 466.885,333.519 v -59.42 h -25.18 v -30.426 h -53.508 v 30.426 h -24.131 v 59.421 c -27.931,17.614 -45.115,48.515 -45.115,81.693 0,53.224 43.302,96.525 96.525,96.525 53.223,0 96.524,-43.301 96.524,-96.525 0,-33.177 -17.183,-64.08 -45.115,-81.694 z M 403.934,259.41 h 22.033 v 14.689 h -22.033 z m -24.131,30.426 h 71.344 v 43.016 H 379.803 Z M 415.475,496 c -44.546,0 -80.787,-36.241 -80.787,-80.787 0,-26.696 13.296,-51.633 35.099,-66.623 h 91.375 c 21.803,14.99 35.099,39.927 35.099,66.623 10e-4,44.546 -36.24,80.787 -80.786,80.787 z"
													id="path5756" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5766" style="fill:#999999;fill-opacity:1">
											<g id="g5764" style="fill:#999999;fill-opacity:1">
												<path
													d="m 469.666,415.213 c 0,29.881 -24.31,54.19 -54.19,54.19 v 15.738 c 38.558,0 69.928,-31.369 69.928,-69.928 z"
													id="path5762" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5772" style="fill:#999999;fill-opacity:1">
											<g id="g5770" style="fill:#999999;fill-opacity:1">
												<rect x="407.082" y="0.26199999" width="15.738" height="228.72099" id="rect5768"
													style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5778" style="fill:#999999;fill-opacity:1">
											<g id="g5776" style="fill:#999999;fill-opacity:1">
												<polygon
													points="73.481,363.279 73.481,406.82 113.35,406.82 113.35,363.279 97.613,363.279 97.613,391.082 89.219,391.082 89.219,363.279 "
													id="polygon5774" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5784" style="fill:#999999;fill-opacity:1">
											<g id="g5782" style="fill:#999999;fill-opacity:1">
												<path
													d="m 174.758,358.664 c -7.21,-9.96 -16.422,-18.58 -26.823,-25.15 v -59.416 h -25.18 V 243.672 H 69.246 v 30.426 H 45.115 V 333.52 C 17.176,351.137 0,382.013 0,415.213 c 0,53.224 43.301,96.525 96.525,96.525 53.224,0 96.525,-43.301 96.525,-96.525 -0.001,-20.465 -6.325,-40.02 -18.292,-56.549 z M 84.984,259.41 h 22.033 v 14.689 H 84.984 Z m -24.132,30.426 h 71.344 v 43.016 H 60.852 Z M 96.525,496 c -44.546,0 -80.787,-36.241 -80.787,-80.787 0,-26.715 13.291,-51.634 35.097,-66.623 h 91.341 c 7.629,5.25 14.414,11.814 19.835,19.303 10.01,13.827 15.301,30.19 15.301,47.32 C 177.311,459.759 141.071,496 96.525,496 Z"
													id="path5780" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5790" style="fill:#999999;fill-opacity:1">
											<g id="g5788" style="fill:#999999;fill-opacity:1">
												<path
													d="m 150.715,415.213 c 0,29.881 -24.31,54.19 -54.19,54.19 v 15.738 c 38.558,0 69.928,-31.369 69.928,-69.928 z"
													id="path5786" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5796" style="fill:#999999;fill-opacity:1">
											<g id="g5794" style="fill:#999999;fill-opacity:1">
												<rect x="88.130997" y="0.26199999" width="15.738" height="228.72099"
													id="rect5792" style="fill:#999999;fill-opacity:1" />
											</g>
										</g>
										<g id="g5798" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5800" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5802" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5804" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5806" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5808" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5810" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5812" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5814" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5816" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5818" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5820" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5822" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5824" style="fill:#999999;fill-opacity:1"></g>
										<g id="g5826" style="fill:#999999;fill-opacity:1"></g>
									</g>
								</svg>
								<span>Монтаж</span>
							</a>
						</li>
						<li class="tapbar__item tapbar__item--home callibri_phone1">
							<a href="https://api.whatsapp.com/send?phone=79778467059" class="tapbar__tab" role="tab">
								<svg version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 77 76.999619" xml:space="preserve"
									width="77" height="76.999619" xmlns="http://www.w3.org/2000/svg"
									xmlns:svg="http://www.w3.org/2000/svg">
									<defs id="defs7411" />
									<g id="g7376" style="fill:#999999" transform="matrix(1.283327,0,0,1.283327,3.7881876e-4,0)">
										<path
											d="M 30.5,0 C 14.233,0 1,13.233 1,29.5 1,34.646 2.346,39.702 4.896,44.15 L 0.051,58.684 c -0.116,0.349 -0.032,0.732 0.219,1 C 0.462,59.889 0.728,60 1,60 1.085,60 1.17,59.989 1.254,59.967 L 17.121,55.792 C 21.243,57.892 25.86,59 30.5,59 46.767,59 60,45.767 60,29.5 60,13.233 46.767,0 30.5,0 Z m 0,57 c -3.468,0 -6.919,-0.672 -10.132,-1.945 l 4.849,-1.079 c 0.539,-0.12 0.879,-0.654 0.759,-1.193 -0.12,-0.54 -0.653,-0.876 -1.193,-0.76 l -7.76,1.727 c -0.007,0.002 -0.012,0.007 -0.019,0.008 -0.006,0.002 -0.012,0 -0.018,10e-4 L 2.533,57.563 6.936,44.354 C 7.028,44.079 6.995,43.777 6.847,43.527 4.33,39.291 3,34.441 3,29.5 3,14.337 15.336,2 30.5,2 45.664,2 58,14.337 58,29.5 58,44.663 45.664,57 30.5,57 Z"
											id="path7372" style="fill:#999999" />
										<path
											d="m 49.567,38.517 c -1.408,-2.661 -6.025,-5.42 -6.557,-5.732 -0.957,-0.544 -1.956,-0.715 -2.813,-0.477 -0.655,0.182 -1.189,0.592 -1.552,1.188 -0.676,0.808 -1.517,1.756 -1.718,1.912 -1.514,1.024 -2.665,0.91 -3.974,-0.398 l -7.962,-7.962 c -1.309,-1.31 -1.425,-2.461 -0.409,-3.96 0.167,-0.215 1.114,-1.057 1.922,-1.732 0.597,-0.362 1.007,-0.896 1.188,-1.552 0.238,-0.857 0.068,-1.857 -0.483,-2.824 -0.306,-0.521 -3.064,-5.139 -5.726,-6.547 -1.455,-0.771 -3.215,-0.505 -4.377,0.659 l -1.759,1.759 c -2.862,2.861 -3.897,6.11 -3.077,9.657 0.675,2.921 2.634,6.019 5.823,9.206 l 10.193,10.193 c 3.188,3.188 6.286,5.147 9.207,5.823 0.785,0.182 1.556,0.272 2.311,0.272 2.655,0 5.118,-1.121 7.346,-3.35 l 1.758,-1.759 c 1.165,-1.162 1.429,-2.921 0.659,-4.376 z m -2.073,2.963 -1.758,1.759 c -2.374,2.375 -4.922,3.205 -7.792,2.543 -2.551,-0.59 -5.324,-2.37 -8.244,-5.289 L 19.507,30.3 c -2.919,-2.919 -4.699,-5.692 -5.289,-8.243 -0.664,-2.869 0.168,-5.418 2.542,-7.792 l 1.759,-1.759 c 0.333,-0.334 0.772,-0.508 1.218,-0.508 0.275,0 0.552,0.066 0.81,0.202 1.83,0.969 4.184,4.509 4.93,5.78 0.268,0.47 0.377,0.963 0.287,1.289 -0.047,0.171 -0.148,0.292 -0.328,0.393 l -0.151,0.104 c -0.747,0.622 -2.045,1.734 -2.35,2.185 -0.274,0.405 -0.474,0.804 -0.64,1.201 -0.326,-0.786 -0.579,-1.654 -0.676,-2.596 -0.057,-0.549 -0.55,-0.934 -1.098,-0.892 -0.549,0.058 -0.949,0.549 -0.892,1.099 0.513,4.943 4.354,8.159 4.518,8.293 0.016,0.013 0.035,0.017 0.051,0.029 l 7.34,7.339 c 0.028,0.028 0.057,0.048 0.086,0.075 0.03,0.04 0.046,0.086 0.082,0.122 0.134,0.133 3.339,3.241 8.224,3.749 0.035,0.003 0.07,0.005 0.104,0.005 0.506,0 0.94,-0.383 0.994,-0.896 0.057,-0.55 -0.342,-1.041 -0.892,-1.099 -1.133,-0.117 -2.163,-0.407 -3.069,-0.763 0.324,-0.151 0.65,-0.329 0.979,-0.552 0.452,-0.305 1.563,-1.604 2.186,-2.351 l 0.104,-0.15 c 0.101,-0.18 0.222,-0.281 0.394,-0.328 0.324,-0.094 0.819,0.02 1.278,0.28 1.282,0.752 4.82,3.103 5.791,4.937 0.357,0.673 0.235,1.488 -0.305,2.027 z"
											id="path7374" style="fill:#999999" />
									</g>
									<g id="g7378" transform="translate(2.951849e-4)"></g>
									<g id="g7380" transform="translate(2.951849e-4)"></g>
									<g id="g7382" transform="translate(2.951849e-4)"></g>
									<g id="g7384" transform="translate(2.951849e-4)"></g>
									<g id="g7386" transform="translate(2.951849e-4)"></g>
									<g id="g7388" transform="translate(2.951849e-4)"></g>
									<g id="g7390" transform="translate(2.951849e-4)"></g>
									<g id="g7392" transform="translate(2.951849e-4)"></g>
									<g id="g7394" transform="translate(2.951849e-4)"></g>
									<g id="g7396" transform="translate(2.951849e-4)"></g>
									<g id="g7398" transform="translate(2.951849e-4)"></g>
									<g id="g7400" transform="translate(2.951849e-4)"></g>
									<g id="g7402" transform="translate(2.951849e-4)"></g>
									<g id="g7404" transform="translate(2.951849e-4)"></g>
									<g id="g7406" transform="translate(2.951849e-4)"></g>
								</svg>
								<span>Whatsapp</span>
							</a>
						</li>
						<li class="tapbar__item tapbar__item--home shoppingcart">
							<a href="https://skazochniysvet.ru/cart/" class="tapbar__tab" role="tab">
								<svg version="1.1" viewBox="0 0 77 77" enable-background="new 0 0 512 512" id="svg6288"
									width="77" height="77" xmlns="http://www.w3.org/2000/svg"
									xmlns:svg="http://www.w3.org/2000/svg">
									<defs id="defs6292" />
									<g id="g6286" style="fill:#999999"
										transform="matrix(0.15714286,0,0,0.15714286,-1.7285715,-1.7285715)">
										<g id="g6284" style="fill:#999999">
											<path
												d="M 464.5,301.1 501,123.1 H 141.3 L 128.8,63.9 20.4,11 11,29.7 l 99,47.8 50,238.8 h 289 c 0,0 28.5,17.9 17.5,40.5 -4.9,7 -12.5,15.6 -26.1,15.6 H 152.8 V 393 h 287.7 c 19.8,0 36.5,-10.4 45.9,-27 18.4,-34.4 -21.9,-64.9 -21.9,-64.9 z M 177.8,295.4 145.5,143.8 H 476 l -31.3,151.6 z"
												id="path6278" style="fill:#999999" />
											<path
												d="m 212.2,422.1 c -21.9,0 -39.6,17.6 -39.6,39.4 0,21.8 17.7,39.4 39.6,39.4 21.9,0 39.6,-17.6 39.6,-39.4 0,-21.8 -17.7,-39.4 -39.6,-39.4 z m 0,58.1 c -10.4,0 -18.8,-8.3 -18.8,-18.7 0,-10.4 8.3,-18.7 18.8,-18.7 10.5,0 18.8,8.3 18.8,18.7 0,10.4 -8.4,18.7 -18.8,18.7 z"
												id="path6280" style="fill:#999999" />
											<path
												d="m 424.9,422.1 c -21.9,0 -39.6,17.6 -39.6,39.4 0,21.8 17.7,39.5 39.6,39.5 21.9,0 40.7,-17.6 39.6,-39.4 0,-21.8 -17.7,-39.5 -39.6,-39.5 z m 18.8,39.5 c 0,10.4 -8.3,18.7 -18.8,18.7 -10.5,0 -18.8,-8.3 -18.8,-18.7 0,-10.4 8.3,-18.7 18.8,-18.7 10.5,0 19.8,8.3 18.8,18.7 z"
												id="path6282" style="fill:#999999" />
										</g>
									</g>
								</svg>
							</a>
							<?php echo do_shortcode('[oceanwp_woo_cart style="custom_link" custom_link="https://skazochniysvet.ru/cart/"]'); ?>
							<a href="https://skazochniysvet.ru/cart/" class="tapbar__tab shoppingcart"
								role="tab"><span>Корзина</span></a>
						</li>
					</ul>
				</div>
			</nav>
		</div>
		<?php
	}
}


//Subcategories
function marr_buttons_subcategories()
{
	$current = get_queried_object();// текущий объект
	$parentid = get_queried_object_id(); //ID
	$current_slug = $current->slug;
	$buttons = '';

	if (is_product_category()) {

		//подкатегории
		$args = array(
			'parent' => $parentid, //родитель
			'hide_empty' => true,
			//			'meta_query' => array( array(
//				'key'     => '_stock_status',
//				'value'   => 'outofstock',
//				'compare' => 'NOT LIKE',
//	        ) )
		);
		$terms = get_terms('product_cat', $args);
		if ($terms) {
			$buttons .= '<div class="add-cats"><span><a class="omw-open-modal" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span>';

			foreach ($terms as $term) {
				$buttons .= '<span><a href="' . esc_url(get_term_link($term)) . '" class="' . $term->slug . '">' . $term->name . '</a></span>';
			}
			$buttons .= '</div>';
		}
	} elseif (is_product_tag()) {

		//теги
		$R = array(
			"872" => "Тепло-белые",
			"846" => "Новогодние гирлянды",
			"890" => "20 метров",
			"855" => "100 метров",
			"900" => "Ретро гирлянда",
			"897" => "На батарейках",
			"891" => "Большая гирлянда",
			"862" => "Уличная морозостойкая",
		);

		$args = array(
			'include' => '872,846,890,855,900,897,891,862',
			'exclude' => $parentid,
			'orderby' => 'include'
		);
		$terms = get_terms('product_tag', $args);
		if ($terms) {
			$buttons .= '<div class="add-cats">';

			foreach ($terms as $term) {
				$buttons .= '<span><a href="' . esc_url(get_term_link($term)) . '" class="' . $term->slug . '">' . $R[$term->term_id] . '</a></span>';
			}
			$buttons .= '</div>';
		}

	}

	echo $buttons;
}
add_action('woocommerce_before_main_content', 'marr_buttons_subcategories', 50);



function marr_categories_slider()
{
	$args = array(
		'taxonomy' => 'product_cat',
		'hide_empty' => true,
		'parent' => 0,
		'exclude' => '777,784,705,795,129,1224,1061,144,479,1291,1314,788',
		//'include' => '127,128,129,130,131,132,133,141,144,147,479,705,777,779,784,785,788,789,126,795',
		//'orderby' => 'include',
		'orderby' => 'DESC'
	);

	$all_categories = get_categories($args);

	if (is_product_category() || is_product_tag()) {
		echo '<div id="post-slick-outer" class="container clr"><div class="post-slick-carousel-slider">';

		foreach ($all_categories as $cat) {
			$category_id = $cat->term_id;
			$term_link = get_term_link($category_id, 'product_cat');
			$thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
			$image = wp_get_attachment_image_src($thumbnail_id, 'thumbnail');

			//$term_img = wp_get_attachment_url( $thumbnail_id );
			//if( has_post_thumbnail() ){
			//$term_img = the_post_thumbnail( 'thumbnail', array( 'itemprop' => 'image' ) );
			//}
			echo '<div><div class="slick-inner">
					<a href="' . $term_link . '"><img src="' . $image[0] . '"></a>
					<p class="slide-title"><a href="' . $term_link . '">' . $cat->name . '</a></p>
				</div></div>';
		}
		echo '</div></div>';
	}
}
//add_action( 'ocean_after_page_header', 'marr_categories_slider' );


//GEO
//%customfield(field-name)%


//Related
add_filter('woocommerce_product_related_posts_relate_by_tag', '__return_false');


//Make medium_large images available to insert into post
add_filter('image_size_names_choose', 'fresh_custom_sizes');
function fresh_custom_sizes($sizes)
{
	return array_merge($sizes, array(
		'medium_large' => __('Medium Large'),
		'before-after' => __('Before-After'),
		'shop_catalog' => __('Shop-catalog'),
	));
}



add_action('init', 'remove_login_access_data');
function remove_login_access_data()
{
	update_option('sg_login_access', array());
}


//spam https://contactform7.com/2020/07/18/custom-spam-filtering/
add_filter('wpcf7_spam', function ($spam) {
	if ($spam) {
		return $spam;
	}

	if ($_POST['subject'] != '') {
		$spam = true;
	}
	if (stripos($_POST['tel-91'], '(') == false) {
		$spam = true;
	}
	if (stripos($_POST['textarea-755'], 'http')) {
		$spam = true;
	}

	return $spam;
}, 10, 1);

/*
//security
add_filter('rest_endpoints', function(){
	$toRemove = ['users', 'posts', 'comments'];
	foreach($toRemove as $val)
	{
		if (isset($endpoints['/wp/v2/'.$val])) {
			unset($endpoints['/wp/v2/'.$val]);
		}

		if(isset($endpoints['/wp/v2/'.$val.'/(?P<id>[\d]+)'])) {
			unset($endpoints['/wp/v2/'.$val.'/(?P<id>[\d]+)']);
		}
	}        
	return $endpoints;
});

//delete customers with no purchases woocommerce
add_filter( 'manage_users_columns', 'prefix5487_modify_user_columns' );
function prefix5487_modify_user_columns( $column ) {
	$column['orders'] = __( 'Order count' );
	return $column;
}

add_filter( 'manage_users_custom_column', 'prefix5487_user_order_column_value', 10, 3 );
function prefix5487_user_order_column_value( $val, $column_name, $user_id ) {
	switch ($column_name) {
		case 'orders' :
			return wc_get_customer_order_count( $user_id );
		default:
	}
	return $val;
}

add_filter( 'manage_users_sortable_columns', 'prefix5487_make_registered_column_sortable' );
function prefix5487_make_registered_column_sortable( $columns ) {
	return wp_parse_args( array( 'orders' => 'orders' ), $columns );
}
*/


//weight_units
add_filter('woocommerce_format_weight', 'localize_weight_units');
function localize_weight_units($weight)
{
	if (strpos($weight, 'kg') !== false) {
		return str_replace('kg', 'кг', $weight);
	} else {
		return str_replace('g', 'гр', $weight);
	}
}

add_filter('woocommerce_format_dimensions', 'localize_dimensions_units');
function localize_dimensions_units($dimensions)
{
	if (strpos($dimensions, 'cm') !== false) {
		return str_replace('cm', 'см', $dimensions);
	} elseif (strpos($dimensions, ' mm') !== false) {
		return str_replace(' mm', ' мм', $dimensions);
	} else {
		return str_replace(' m', ' м', $dimensions);
	}
}


//Hide Price & Stock @ Google
//https://www.businessbloomer.com/woocommerce-hide-product-prices-from-google/
//add_filter( 'woocommerce_structured_data_product_offer', '__return_empty_array' );

add_filter('woocommerce_structured_data_product_offer', 'tt_WC_change_schema_availability', 10, 2);
function tt_WC_change_schema_availability($markup_offer, $product)
{
	global $product;
	if (is_product() && !is_admin()) {

		$stockstatus = get_post_meta($product->get_id(), '_stock_status', true);

		if ($stockstatus == 'onbackorder') {
			$output = 'PreOrder';
		} elseif ($stockstatus == 'outofstock') {
			$output = 'OutOfStock';
		} else {
			$output = 'InStock';
		}

		$markup_offer['availability'] = 'http://schema.org/' . $output;
	}
	return $markup_offer;
}


//surbma_before_after
function surbma_before_after_shortcode($atts)
{
	extract(shortcode_atts(array(
		'before_src' => '',
		'before_alt' => '',
		'after_src' => '',
		'after_alt' => '',
		'width' => '',
		'height' => ''
	), $atts));
	return '<div class="twentytwenty-container"><img src="' . $before_src . '" alt="' . $before_alt . '" width="' . $width . '" height="' . $height . '" /><img src="' . $after_src . '" alt="' . $after_alt . '" width="' . $width . '" height="' . $height . '" /></div>';
}
add_shortcode('surbma-before-after', 'surbma_before_after_shortcode');


//Disable CF7 Refill https://gist.github.com/Asikur22/e2bdcd7da7b35ad63bbb90fb1e646f14
function aa_disable_wpcf7_refill()
{
	global $wp_scripts;
	$handle = 'contact-form-7';
	$object_name = 'wpcf7';
	$data = $wp_scripts->get_data($handle, 'data');
	if (!empty($data)) {
		if (!is_array($data)) {
			$data = json_decode(str_replace('var ' . $object_name . ' = ', '', substr($data, 0, -1)), true);
		}
		foreach ($data as $key => $value) {
			$localized_data[$key] = $value;
		}
		unset($localized_data['cached']);
		$wp_scripts->add_data($handle, 'data', '');
		wp_localize_script($handle, $object_name, $localized_data);
	}
}
add_action('wpcf7_enqueue_scripts', 'aa_disable_wpcf7_refill');

function remove_title_for_specific_categories()
{
	if (is_product_category(array('novogodnee-osveshchenie', 'osveshchenie-dlya-elki', 'ulichnoe-osveshchenie-doma', 'podsvetka_derevev', 'novogodnie-ukrashenie-doma'))) {
		remove_action('wp_head', '_wp_render_title_tag', 1);
	}
}
add_action('template_redirect', 'remove_title_for_specific_categories');

/*function custom_meta_tags_for_product_category() {
	if (is_product_category('novogodnee-osveshchenie')) { // Проверка, что это нужная категория
		global $paged;

		// Получаем номер текущей страницы
		$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

		// Описание для первой страницы
		$custom_description = 'Откройте для себя наш каталог новогоднего освещения!💡 ⋆˙𓍊₊ ⊹˚ У нас вы найдете разнообразные гирлянды, светильники и декоративные элементы для создания волшебной атмосферы праздника. Закажите сейчас и сделайте ваш Новый год незабываемым.';

		// Получаем текущий заголовок
		$base_title = wp_title('', false); // Получаем текущий заголовок без добавления имени сайта

		// Для страниц пагинации добавляем приписку
		if ($paged > 1) {
			$title = $base_title . ' | Страница ' . $paged;
			$description = $custom_description . ' | Страница ' . $paged;
		} else {
			$title = $base_title;
			$description = $custom_description;
		}

		// Удаляем предыдущий <title>, добавленный WordPress
		remove_action('wp_head', '_wp_render_title_tag', 1);

		// Установка нового кастомного <title>
		echo '<title>' . esc_html($title) . '</title>';

		// Установка мета Title
		echo '<meta name="title" content="' . esc_attr($title) . '">';

		// Установка Description
		echo '<meta name="description" content="' . esc_attr($description) . '">';
	}
}
add_action('wp_head', 'custom_meta_tags_for_product_category', 1);*/

function custom_meta_tags_for_product_category()
{
	if (is_product_category(array('novogodnee-osveshchenie', 'osveshchenie-dlya-elki', 'ulichnoe-osveshchenie-doma', 'podsvetka_derevev', 'novogodnie-ukrashenie-doma'))) {
		global $paged;

		// Получаем номер текущей страницы
		$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

		// Устанавливаем заголовок и описание для каждой категории
		if (is_product_category('novogodnee-osveshchenie')) {
			$base_title = 'Праздничное освещение к новому году - купить в интернет-магазине “Сказочный Свет”';
			$custom_description = 'Откройте для себя наш каталог новогоднего освещения!💡 ⋆˙𓍊₊ ⊹˚ У нас вы найдете разнообразные гирлянды, светильники и декоративные элементы для создания волшебной атмосферы праздника. Закажите сейчас и сделайте ваш Новый год незабываемым.';
		} elseif (is_product_category('osveshchenie-dlya-elki')) {
			$base_title = 'Освещение для елки - купить комплект по доступной цене в Москве';
			$custom_description = 'Откройте для себя нашу удивительную коллекцию освещения для елки! Яркие гирлянды, уникальные огоньки и стильные украшения, чтобы создать волшебную атмосферу в вашем доме. Закажите прямо сейчас и сделайте свои праздники незабываемыми!';
		} elseif (is_product_category('ulichnoe-osveshchenie-doma')) {
			$base_title = 'Уличное освещение дома - купить уличное освещение для загородного дома по низкой цене';
			$custom_description = 'Откройте для себя наш широкий ассортимент уличного освещения для дома. Современные светильники, устойчивые к любым погодным условиям, обеспечат безопасность и уют вашего двора. Выберите идеальное освещение для вашего дома с гарантией качества и стильного дизайна.';
		} elseif (is_product_category('podsvetka_derevev')) {
			$base_title = 'Подсветка для деревьев - купить деревья с подсветкой по доступной цене';
			$custom_description = 'Откройте для себя нашу коллекцию подсветки для деревьев!🌲 Уникальные решения для создания сказочной атмосферы на вашем участке✨. Яркие и энергосберегающие лампы, легкий монтаж и широкий выбор стилей.';
		} elseif (is_product_category('novogodnie-ukrashenie-doma')) {
			$base_title = 'Новогоднее украшение дома - купить декор для дома по низкой цене в интернет-магазине';
			$custom_description = 'Преобразите свой дом к празднику с нашим каталогом новогодних украшений! Здесь вы найдете уникальные идеи и товары для создания уютной атмосферы на Новый год. Стильные гирлянды, красивые игрушки и оригинальные декорации – все для вашего праздника. Заходите и наполняйте свой дом волшебством!';
		}

		// Для страниц пагинации добавляем приписку
		if ($paged > 1) {
			$title = $base_title . ' | Страница ' . $paged;
			$description = $custom_description . ' | Страница ' . $paged;
		} else {
			$title = $base_title;
			$description = $custom_description;
		}

		// Удаляем предыдущий <title>, добавленный WordPress
		remove_action('wp_head', '_wp_render_title_tag', 1);

		// Установка нового кастомного <title>
		echo '<title>' . esc_html($title) . '</title>';

		// Установка мета Title
		echo '<meta name="title" content="' . esc_attr($title) . '">';

		// Установка Description
		echo '<meta name="description" content="' . esc_attr($description) . '">';
	}
}
add_action('wp_head', 'custom_meta_tags_for_product_category', 1);

function add_custom_text_after_pagination()
{
	if (is_tax('product_cat', 'novogodnee-osveshchenie')) {
		// Проверяем, находимся ли мы на первой странице
		if (!is_paged()) {
			echo '';
		} else {
			// Текст для остальных страниц пагинации
			echo '';
		}
	}
}
add_action('woocommerce_after_main_content', 'add_custom_text_after_pagination', 5);

function enqueue_ajax_pagination_script()
{
	// Подключаем jQuery, если он еще не подключен
	wp_enqueue_script('jquery');

	// Подключаем наш JavaScript файл
	wp_enqueue_script('ajax-pagination-woocommerce', get_template_directory_uri() . '/assets/js/ajax-pagination-woocommerce.js', array('jquery'), null, true);

	// Добавляем параметры для AJAX (если нужно)
	wp_localize_script('ajax-pagination-woocommerce', 'ajaxPagination', array(
		'ajaxUrl' => admin_url('admin-ajax.php'), // URL для AJAX-запросов
	));
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_pagination_script');

function load_more_products()
{
	// Получаем номер страницы из запроса
	$paged = isset($_GET['page']) ? intval($_GET['page']) : 1;

	// Параметры для WP_Query
	$args = array(
		'post_type' => 'product',
		'posts_per_page' => 12, // Количество товаров на странице
		'paged' => $paged,
	);

	// Создаем новый запрос
	$query = new WP_Query($args);

	if ($query->have_posts()) {
		// Выводим товары
		while ($query->have_posts()) {
			$query->the_post();
			wc_get_template_part('content', 'product'); // Используем стандартный шаблон товара
		}
	} else {
		// Если товаров нет
		wp_send_json_error('No more products');
	}

	wp_die(); // Завершаем выполнение
}
add_action('wp_ajax_load_more_products', 'load_more_products');
add_action('wp_ajax_nopriv_load_more_products', 'load_more_products');
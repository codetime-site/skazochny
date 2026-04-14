<?php
/**
 * Post single content
 *
 * @package OceanWP WordPress theme
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>

<?php do_action( 'ocean_before_single_post_content' ); ?>

<div class="entry-content clr"<?php oceanwp_schema_markup( 'entry_content' ); ?>>
	<?php
	the_content();
	
$oglavlenie = '';
$statiya = '';
$gorod = '';
if ( get_field( 'gorod' ) ) { $gorod = ' ' . get_field( 'gorod' ); }
$region = get_field( 'region' );
?>

<?php if ( have_rows( 'blok_1' ) ) : ?>
	<?php while ( have_rows( 'blok_1' ) ) : the_row(); ?>
		<?php 
		if ( get_sub_field( 'zagolovok' ) ) {
			$oglavlenie .= '<li><a class="anchorlink dashed" href="#blok_1">' . get_sub_field( 'zagolovok' ) . '</a></li>';//Оглавление
			$statiya .= '<h2 id="blok_1">' . get_sub_field( 'zagolovok' ) . '</h2>';
			$statiya .= '<div class="tekst">' . get_sub_field( 'tekst' ) . '</div>';
		}
		?>
	<?php endwhile; ?>
<?php endif; ?>

<?php if ( have_rows( 'blok_2' ) ) : ?>
	<?php while ( have_rows( 'blok_2' ) ) : the_row(); ?>
		<?php 
		if ( get_sub_field( 'zagolovok' ) ) {
			$oglavlenie .= '<li><a class="anchorlink dashed" href="#blok_2">' . get_sub_field( 'zagolovok' ) . '</a></li>';//Оглавление
			$statiya .= '<h2 id="blok_2">' . get_sub_field( 'zagolovok' ) . '</h2>';
			$statiya .= '<div class="tekst">' . get_sub_field( 'tekst' ) . '</div>';
		}
		?>
	<?php endwhile; ?>
<?php endif; ?>

<?php
//[products limit="4" columns="4" orderby="popularity" tag="girlyandy-dlya-ukrasheniya-doma-snaruzhi"]
if ( get_field( 'tovary_1' ) ) {
	$term_id = get_field( 'tovary_1' ); //ID
	$term = get_term_by( 'id', $term_id, 'product_tag' ); //product_cat
	if ( $term ) { 
		$term_name = esc_html( $term->name ); 
		$term_slug = $term->slug;
		$term_url = 'https://skazochniysvet.ru/girlyandy/'. $term_slug .'/';
		$oglavlenie .= '<li><a class="anchorlink dashed" href="#tovary_1">' . $term_name . $gorod . '</a></li>';//Оглавление
		$shortcode = '[products limit="4" columns="4" menu_order="0" tag="' . $term_slug . '"]';
		if ( $region == 'Россия' ) {//город России
			$statiya .= '<h2 id="tovary_1"><a class="dashed" href="' . $term_url . '">' . $term_name . ' ' . $gorod . '</a> <span><a class="spu-open-10069 spu-clickable" style="cursor: pointer;"><button type="submit" style="border-color: #fff;border: 2px solid;">Гирлянды оптом</button></a></span></h2>';
		} else {
			$statiya .= '<h2 id="tovary_1"><a class="dashed" href="' . $term_url . '">' . $term_name . ' ' . $gorod . '</a> <span><a class="omw-open-modal button stati" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span></h2>';
		}
		$statiya .= do_shortcode( $shortcode );
		$statiya .= '<div class="lmp_load_more_button br_lmp_button_settings"><a class="lmp_button marr-more" href="' . $term_url . '">Показать еще </a></div>';
	}
}
?>

<?php if ( have_rows( 'blok_3' ) ) : ?>
	<?php while ( have_rows( 'blok_3' ) ) : the_row(); ?>
		<?php 
		if ( get_sub_field( 'zagolovok' ) ) {
			$oglavlenie .= '<li><a class="anchorlink dashed" href="#blok_3">' . get_sub_field( 'zagolovok' ) . '</a></li>';//Оглавление
			$statiya .= '<h2 id="blok_3">' . get_sub_field( 'zagolovok' ) . '</h2>';
			$statiya .= '<div class="tekst">' . get_sub_field( 'tekst' ) . '</div>';
		}
		?>
	<?php endwhile; ?>
<?php endif; ?>

<?php
if ( get_field( 'tovary_2' ) ) {
	$term_id = get_field( 'tovary_2' ); //ID
	$term = get_term_by( 'id', $term_id, 'product_tag' ); //product_tag
	if ( $term ) { 
		$term_name = esc_html( $term->name ); 
		$term_slug = $term->slug;
		$term_url = 'https://skazochniysvet.ru/girlyandy/'. $term_slug .'/';
		$oglavlenie .= '<li><a class="anchorlink dashed" href="#tovary_2">' . $term_name . $gorod . '</a></li>';//Оглавление
		$shortcode = '[products limit="4" columns="4" menu_order="0" tag="' . $term_slug . '"]';
		if ( $region == 'Россия' ) {//город России
			$statiya .= '<h2 id="tovary_2"><a class="dashed" href="' . $term_url . '">' . $term_name . ' ' . $gorod . '</a> <span><a class="spu-open-10069 spu-clickable" style="cursor: pointer;"><button type="submit" style="border-color: #fff;border: 2px solid;">Гирлянды оптом</button></a></span></h2>';
		} else {
			$statiya .= '<h2 id="tovary_2"><a class="dashed" href="' . $term_url . '">' . $term_name . ' ' . $gorod . '</a> <span><a class="omw-open-modal button stati" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span></h2>';
		}
		$statiya .= do_shortcode( $shortcode );
		$statiya .= '<div class="lmp_load_more_button br_lmp_button_settings"><a class="lmp_button marr-more" href="' . $term_url . '">Показать еще </a></div>';
	}
}
?>

<?php if ( have_rows( 'blok_4' ) ) : ?>
	<?php while ( have_rows( 'blok_4' ) ) : the_row(); ?>
		<?php 
		if ( get_sub_field( 'zagolovok' ) ) {
			$oglavlenie .= '<li><a class="anchorlink dashed" href="#blok_4">' . get_sub_field( 'zagolovok' ) . '</a></li>';//Оглавление
			$statiya .= '<h2 id="blok_4">' . get_sub_field( 'zagolovok' ) . '</h2>';
			$statiya .= '<div class="tekst">' . get_sub_field( 'tekst' ) . '</div>';
		}
		?>
	<?php endwhile; ?>
<?php endif; ?>

<?php
if ( get_field( 'tovary_3' ) ) {
	$term_id = get_field( 'tovary_3' ); //ID
	$term = get_term_by( 'id', $term_id, 'product_tag' ); //product_tag
	if ( $term ) { 
		$term_name = esc_html( $term->name ); 
		$term_slug = $term->slug;
		$term_url = 'https://skazochniysvet.ru/girlyandy/'. $term_slug .'/';
		$oglavlenie .= '<li><a class="anchorlink dashed" href="#tovary_3">' . $term_name . $gorod . '</a></li>';//Оглавление
		$shortcode = '[products limit="4" columns="4" menu_order="0" tag="' . $term_slug . '"]';
		if ( $region == 'Россия' ) {//город России
			$statiya .= '<h2 id="tovary_3"><a class="dashed" href="' . $term_url . '">' . $term_name . ' ' . $gorod . '</a> <span><a class="spu-open-10069 spu-clickable" style="cursor: pointer;"><button type="submit" style="border-color: #fff;border: 2px solid;">Гирлянды оптом</button></a></span></h2>';
		} else {
			$statiya .= '<h2 id="tovary_3"><a class="dashed" href="' . $term_url . '">' . $term_name . ' ' . $gorod . '</a> <span><a class="omw-open-modal button stati" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Монтаж гирлянд</a></span></h2>';
		}
		$statiya .= do_shortcode( $shortcode );
		$statiya .= '<div class="lmp_load_more_button br_lmp_button_settings"><a class="lmp_button marr-more" href="' . $term_url . '">Показать еще </a></div>';
	}
}
?>

<?php if ( have_rows( 'blok_5' ) ) : ?>
	<?php while ( have_rows( 'blok_5' ) ) : the_row(); ?>
		<?php 
		if ( get_sub_field( 'zagolovok' ) ) {
			$oglavlenie .= '<li><a class="anchorlink dashed" href="#blok_5">' . get_sub_field( 'zagolovok' ) . '</a></li>';//Оглавление
			$statiya .= '<h2 id="blok_5">' . get_sub_field( 'zagolovok' ) . '</h2>';
			$statiya .= '<div class="tekst">' . get_sub_field( 'tekst' ) . '</div>';
		}
		?>
	<?php endwhile; ?>
<?php endif; ?>

<?php if ( have_rows( 'blok_6' ) ) : ?>
	<?php while ( have_rows( 'blok_6' ) ) : the_row(); ?>
		<?php 
		if ( get_sub_field( 'zagolovok' ) ) {
			$oglavlenie .= '<li><a class="anchorlink dashed" href="#blok_6">' . get_sub_field( 'zagolovok' ) . '</a></li>';//Оглавление
			$statiya .= '<h2 id="blok_6">' . get_sub_field( 'zagolovok' ) . '</h2>';
			$statiya .= '<div class="tekst">' . get_sub_field( 'tekst' ) . '</div>';
		}
		?>
	<?php endwhile; ?>
<?php endif; ?>

<?php
	$oglavlenie .= '<li><a class="anchorlink dashed" href="https://sk-vayar.ru/" target=_blank>Ремонт крыши и фасадные работы</a></li>';//Оглавление			
?>

<?php
//Хвост
$oglavlenie_hvost='';

if ( $region == '--' ) { //кнопка			Монтаж гирлянд в Москве и московской области
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Монтаж гирлянд в Москве и московской области</a></li>';//Оглавление
		$statiya .= '<h2 id="blok_7">Монтаж гирлянд в Москве и московской области</h2>';
		$statiya .= '
		<div class="tekst">
			<p>Компания «Сказочный Свет» уже на протяжении шести лет является одним из лидеров на рынке декоративной и архитектурной подсветки. За эти годы мы реализовали более 500 проектов различной сложности.
			<p>Мы предлагаем Вам сделать праздничным и уникальным фасад частного дома, организации, ресторана или кафе. Так же мы украшаем гирляндами деревья и уличные ёлки. Сами производим 2D и 3D световые фигуры. Выполняем монтаж и демонтаж подсветки. Устанавливаем и оформляем искусственные уличные ёлки. Дизайн-проект вашего объекта сделаем абсолютно БЕСПЛАТНО.		
			<p>Чтобы узнать примерную стоимость позвоните нам, менеджер проведет консультацию по продуктам и ценам. </p>
			<p style="text-align: center;"><a href="tel:+74957484952" style="color: #ff5a89;font-size: 30px;" class="callibri_phone">8 (495) 748-49-52</a></p>
			<br>
			<p>Хотите узнать точную стоимость – Вам потребуется оставить заявку на замер и разработку дизайн-проекта, эти услуги для Вас бесплатные.</p>
		</div>
		<div id="contacts">
			<div class="hole-marr">
				<div class="usliugi-btn">
					<a class="spu-open-10068 spu-clickable" style="cursor: pointer;"><button type="submit">Заявка на монтаж</button></a>
				</div>
			</div>
		</div>		
		';
} elseif ( $region == 'Москва' ) { //Район Москвы или Москва
	if ( $gorod != '' ) {//Район Москвы					Доставка гирлянд, монтаж в районе Митино
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Доставка гирлянд, монтаж в районе ' . $gorod . '</a></li>';//Оглавление
		$statiya .= '<h4 id="blok_7">Доставка гирлянд в районе ' . $gorod . '</h4>';
		$statiya .= '<div class="tekst">
			<p>В каталоге представлено более 1900 моделей гирлянд и светотехники на любой вкус. Заказывая любую из них, вы получаете сертифицированное оборудование, что обеспечивает работу всех гирлянд и иллюминаций несколько сезонов, а также экономию на электроэнергии. 
			<p>Доставка заказов в район ' . $gorod . ' осуществляется с 9:00-23:00 (без выходных), по договоренности с клиентом. Кроме того, вы можете забрать заказ самовывозом с нашего склада.
			<p>Покупая светотехнику в компании "Сказочный свет", вы выбираете высокое качество, надежность и современный внешний вид по превосходной цене. Мы закупаем оборудование крупным оптом у производителей. За счет этого вы получаете цену в разы ниже, чем у компаний, которые покупают оборудование у дилеров мелким оптом.
		</div>';
		$statiya .= '<h4>Заказать монтаж гирлянд в районе ' . $gorod . '</h4><p>Создаём уникальные световые решения:</p>';			
	} else { //Москва			Доставка гирлянд, монтаж гирлянд в Москве
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Доставка гирлянд, монтаж гирлянд в Москве</a></li>';//Оглавление
		$statiya .= '<h4 id="blok_7">Купить гирлянды в Москве</h4>';
		$statiya .= '<div class="tekst">
			<p>В каталоге представлено более 1900 моделей гирлянд и светотехники на любой вкус. Заказывая любую из них, вы получаете сертифицированное оборудование, что обеспечивает работу всех гирлянд и иллюминаций несколько сезонов, а также экономию на электроэнергии. 
			<p>Доставка заказов по Москве осуществляется с 9:00-23:00 (без выходных), по договоренности с клиентом. Кроме того, вы можете забрать заказ самовывозом с нашего склада.
			<p>Покупая светотехнику в компании "Сказочный свет", вы выбираете высокое качество, надежность и современный внешний вид по превосходной цене. Мы закупаем оборудование крупным оптом у производителей. За счет этого вы получаете цену в разы ниже, чем у компаний, которые покупают оборудование у дилеров мелким оптом.
		</div>';
		$statiya .= '<h4>Заказать монтаж гирлянд в Москве</h4><p>Создаём уникальные световые решения:</p>';			
	}
	$statiya .= '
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
		<p style="text-align: center;"><a href="tel:+74957484952" style="color: #ff5a89;font-size: 30px;" class="callibri_phone">8 (495) 748-49-52</a></p>
		<br>
		<p>Хотите узнать точную стоимость – Вам потребуется оставить заявку на замер и разработку дизайн-проекта, эти услуги для Вас бесплатные.</p>
		<div id="contacts">
			<div class="hole-marr">
				<div class="usliugi-btn">
				<a class="omw-open-modal button" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Заявка на монтаж</a></div>
			</div>
		</div>
		';

} elseif ( $region == 'МО' ) { //ГО или МО
	if ( $gorod != '' ) { //ГО			Доставка гирлянд, монтаж в городском округе Фрязино
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Доставка гирлянд, монтаж в городском округе ' . $gorod . '</a></li>';//Оглавление
		$statiya .= '<h4 id="blok_7">Доставка гирлянд в городском округе ' . $gorod . '</h4>';
		$statiya .= '<div class="tekst">
			<p>В каталоге представлено более 1900 моделей гирлянд и светотехники на любой вкус. Заказывая любую из них, вы получаете сертифицированное оборудование, что обеспечивает работу всех гирлянд и иллюминаций несколько сезонов, а также экономию на электроэнергии. 
			<p>Доставка заказов по городскому округу ' . $gorod . ' осуществляется с 9:00-23:00 (без выходных), по договоренности с клиентом. Кроме того, мы выезжаем в соседние города и села.
			<p>Покупая светотехнику в компании "Сказочный свет", вы выбираете высокое качество, надежность и современный внешний вид по превосходной цене. Мы закупаем оборудование крупным оптом у производителей. За счет этого вы получаете цену в разы ниже, чем у компаний, которые покупают оборудование у дилеров мелким оптом.
		</div>';
		$statiya .= '<h4>Заказать монтаж гирлянд в городском округе ' . $gorod . '</h4><p>Создаём уникальные световые решения:</p>';		
	} else { // просто МО				Купить гирлянды в Москве и подмосковье
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Купить гирлянды в Москве и подмосковье</a></li>';//Оглавление
		$statiya .= '<h4 id="blok_7">Купить гирлянды в Москве и подмосковье</h4>';
		$statiya .= '<div class="tekst">
			<p>В каталоге представлено более 1900 моделей гирлянд и светотехники на любой вкус. Заказывая любую из них, вы получаете сертифицированное оборудование, что обеспечивает работу всех гирлянд и иллюминаций несколько сезонов, а также экономию на электроэнергии. 
			<p>Доставка заказов по Москве и подмосковью осуществляется с 9:00-23:00 (без выходных), по договоренности с клиентом. Кроме того, вы можете забрать заказ самовывозом с нашего склада.
			<p>Покупая светотехнику в компании "Сказочный свет", вы выбираете высокое качество, надежность и современный внешний вид по превосходной цене. Мы закупаем оборудование крупным оптом у производителей. За счет этого вы получаете цену в разы ниже, чем у компаний, которые покупают оборудование у дилеров мелким оптом.
		</div>';
		$statiya .= '<h4>Заказать монтаж гирлянд в Москве и подмосковье</h4><p>Создаём уникальные световые решения:</p>';		
	}
	$statiya .= '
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
		<p style="text-align: center;"><a href="tel:+74957484952" style="color: #ff5a89;font-size: 30px;" class="callibri_phone">8 (495) 748-49-52</a></p>
		<br>
		<p>Хотите узнать точную стоимость – Вам потребуется оставить заявку на замер и разработку дизайн-проекта, эти услуги для Вас бесплатные.</p>
		<div id="contacts">
			<div class="hole-marr">
				<div class="usliugi-btn">
					<a class="omw-open-modal button" href="#popup:marquiz_68f7a8abe8ffd20019646e0b">Заявка на монтаж</a>
				</div>
			</div>
		</div>
		';

} else { //город России или Россия
	if ( $gorod != '' ) {//город России		Заказать гирлянды, светотехнику в городе Брянск
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Заказать гирлянды, светотехнику в городе ' . $gorod . '</a></li>';//Оглавление
		$statiya .= '<h4 id="blok_7">Заказать гирлянды, светотехнику в городе ' . $gorod . '</h4>';
		$statiya .= '<div class="tekst">
			<p>В каталоге представлено более 1900 моделей гирлянд и светотехники на любой вкус. Заказывая любую из них, вы получаете сертифицированное оборудование, что обеспечивает работу всех гирлянд и иллюминаций несколько сезонов, а также экономию на электроэнергии. 
			<p>Мы работаем по всей России. Доставка заказов в город ' . $gorod . ' осуществляется транспортными компаниями (Деловые линии, ПЭК, Байкал-Сервис, СДЭК и прочими). Мы подберем для вас наиболее подходящий по стоимости тип доставки. Ваш заказ будет бережно упакован и доставлен в срок.
			<p>Покупая светотехнику в компании "Сказочный свет", вы выбираете высокое качество, надежность и современный внешний вид по превосходной цене. Мы закупаем оборудование крупным оптом у производителей. За счет этого вы получаете цену в разы ниже, чем у компаний, которые покупают оборудование у дилеров мелким оптом.
		</div>';
		$statiya .= '<br><h2>Популярные гирлянды в городе ' . $gorod . '</h2>';
	
	} else { //просто Россия				Купить гирлянды с доставкой по всей России
		$oglavlenie_hvost .= '<li><a class="anchorlink dashed" href="#blok_7">Купить гирлянды с доставкой по всей России</a></li>';//Оглавление
		$statiya .= '<h4 id="blok_7">Купить гирлянды с доставкой по всей России</h4>';
		$statiya .= '<div class="tekst">
			<p>В каталоге представлено более 1900 моделей гирлянд и светотехники на любой вкус. Заказывая любую из них, вы получаете сертифицированное оборудование, что обеспечивает работу всех гирлянд и иллюминаций несколько сезонов, а также экономию на электроэнергии. 
			<p>Мы работаем по всей России. Доставка заказов в регионы России осуществляется транспортными компаниями (Деловые линии, ПЭК, Байкал-Сервис, СДЭК и прочими). Мы подберем для вас наиболее подходящий по стоимости тип доставки. Ваш заказ будет бережно упакован и доставлен в срок.
			<p>Покупая светотехнику в компании "Сказочный свет", вы выбираете высокое качество, надежность и современный внешний вид по превосходной цене. Мы закупаем оборудование крупным оптом у производителей. За счет этого вы получаете цену в разы ниже, чем у компаний, которые покупают оборудование у дилеров мелким оптом.
		</div>';
		$statiya .= '<br><h4>Популярные гирлянды</h4>';		
	}
		$statiya .= do_shortcode( '[product_categories columns="4" limit="8" ids="779,129,130,131,127,128,147,126" orderby="include"]' );
		$statiya .= '
		<div id="contacts">
			<div class="hole-marr">
				<div class="usliugi-btn">
					<a class="spu-open-10069 spu-clickable" style="cursor: pointer;"><button type="submit" style="border-color: #fff;border: 2px solid;">Оптовый прайс</button></a>
				</div>
			</div>
		</div>
		';


}


//вывод
if (!empty ($oglavlenie) ) echo '<div class="oglavlenie"><p>ОГЛАВЛЕНИЕ</p><ul class="soderzh">' . $oglavlenie . $oglavlenie_hvost . '</ul></div>';
echo $statiya;








?>

</div><!-- .entry -->

<?php do_action( 'ocean_after_single_post_content' ); ?>
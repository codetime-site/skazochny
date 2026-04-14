<?
/*
* Template Name: Главная страница
*/

get_header(); ?>
	<?php do_action( 'ocean_before_content_wrap' ); ?>
	<div id="content-wrap" class="container clr">
		<?php do_action( 'ocean_before_primary' ); ?>
		<div id="primary" class="content-area clr">
			<?php do_action( 'ocean_before_content' ); ?>
			<div id="content" class="site-content clr">
				<?php do_action( 'ocean_before_content_inner' ); ?>
<div id="block-slider">
	<div class="left-slider">
		<div id="territory">
		<?php echo do_shortcode( '[widget id="ocean_custom_menu-2"]' ); ?>
		</div>
	</div>
	<div class="right-slider">
		<?php echo do_shortcode( '[smartslider3 slider="9"]' ); ?>
	</div>
</div>
<?php //the_content();?>
<div id="first-content-wrap" class="container clr">
	<div id="block-cat" class="container clr">
	<h1>Интернет-магазин декоративной светотехники</h1>
	<p>Интернет-магазин «Сказочный Свет» предлагает товары для новогоднего оформления с доставкой по Москве, московской области и всей России. Праздничное освещение фасадов, украшение частных домов, уличных ёлок, подсветка деревьев, иллюминация.</p>
	</div>	
	<!-- <div id="block-hits" class="container clr">
		<h2>Распродажа</h2>
		<?php 
			echo do_shortcode( '[products columns="4" limit="4" ids="29012,29011,29010,29009"]' );
		?>
	</div> -->

	<div id="block-hits" class="container clr">
		<h2>Бестселлеры</h2>
		<?php  echo do_shortcode( '[products columns="4" limit="10" ids="14761,86,10538,7855,313,8203,984,11177,10576"]' );?>
	</div>
	<div id="block-about" class="container clr">
		<div class="about-row">
			<div class="about-left">
				<h2>СКАЗОЧНЫЙ СВЕТ</h2>
				<p class="aboutsub">Продажа и монтаж светотехники</p>		
				<p>Компания «Сказочный Свет» более шести  лет назад укрепилась среди лидеров рынка по поставке декоративной светотехники по всей России и за ее пределами. </p>
				<p>Мы продаем праздничную иллюминацию оптом и в розницу. Делаем скидки и помогаем реализовать проект оформителям.</p>
			</div>
			<div class="about-right">
				<h3 class="one"><a href="https://skazochniysvet.ru/dostavka-i-oplata/">Бесплатная доставка по Москве</a></h3>
				<p class="aboutsub">При заказе от 15 000 рублей</p>	
				<h3 class="two"><a href="https://skazochniysvet.ru/dostavka-i-oplata/">Доставка по всей России</a></h3>
				<p class="aboutsub">По выгодным ценам транспортных компаний</p>	
				<h3 class="three"><a href="https://skazochniysvet.ru/kontaktyi/">Возможна экспресс-доставка</a></h3>
				<p class="aboutsub">Цены уточняйте у наших менеджеров</p>	
			</div>
		</div>
	</div>
	
	<div id="block-hits" class="container clr">
		<h2>Популярные гирлянды</h2>
		<?php 
		echo do_shortcode( '[product_categories number="0" parent="0" columns="4" ids="130,129,131,789,128,127,147,126" orderby="include"]' ); 
		?>
		<p style="text-align: right;"><a class="button" href="https://skazochniysvet.ru/katalog/">Смотреть весь каталог</a></p>
	</div>	
<?php 
//$loop = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post__in' => array(12809,12825,12832) ) ); 
$loop = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post__in' => array(12809,12838,12832) ) ); 
$image_size = 'shop_catalog';
?>
<section class="recommended-post">
	<div class="container" id="block-hits"> 	
		<h2 class="blocks">Полезные статьи</h2>
		<div class="post-wrapper"> 
<?php while ( $loop->have_posts() ) : $loop->the_post(); ?>		
			<article class="post">
				<div class="holder">
					<div class="top">
						<div class="post-thumbnail">
							<a href="<?php the_permalink(); ?>" class="post-thumbnail">
							<?php
								if( has_post_thumbnail() ){
									the_post_thumbnail( $image_size, array( 'itemprop' => 'image' ) );
								}
							?>
							</a>
						</div>
						<header class="entry-header">
							<?php
								the_title( '<h4 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h4>' );
							?>                        
						</header>
					</div> <!-- .top -->
				</div> <!-- .holder -->
			</article>
<?php  endwhile; wp_reset_postdata(); ?>				
		</div> <!-- .post-wrapper -->	
   </div> <!-- .container -->
</section>
	<div id="block-uslugi-3" class="white"><div class="uslugi container clr">
		<div class="holiday">
			<div class="inline-left">
				<?php echo do_shortcode( '[surbma-before-after before_src="https://skazochniysvet.ru/wp-content/uploads/2022/07/lighting-do-600x338.jpg" before_alt="До" after_src="https://skazochniysvet.ru/wp-content/uploads/2022/07/lighting-posle-600x338.jpg" after_alt="После" width="600" height="338"]' ); ?>  
			</div>
			<div class="inline-right">
				<div><h2>УКРАШЕНИЕ СВЕТОВЫМИ ГИРЛЯНДАМИ<br><span>фасадов и территорий</span></h2></div>
				<div class="just">
					<p>Мы предлагаем Вам сделать праздничным и уникальным фасад частного дома, организации, ресторана или кафе. Выполняем монтаж и демонтаж подсветки в Москве и подмосковье.</p><p>Дизайн-проект вашего объекта сделаем абсолютно БЕСПЛАТНО.</p>
					<p><a class="button" href="https://skazochniysvet.ru/uslugi/">Узнать подробнее</a></p>
				</div>
			</div>
		</div>
	</div>
</div><!-- #first-content-wrap -->
				<?php do_action( 'ocean_after_content_inner' ); ?>
			</div><!-- #content -->
			<?php do_action( 'ocean_after_content' ); ?>
		</div><!-- #primary -->
		<?php do_action( 'ocean_after_primary' ); ?>
	</div><!-- #content-wrap -->
	<?php do_action( 'ocean_after_content_wrap' ); ?>
<?php get_footer(); ?>
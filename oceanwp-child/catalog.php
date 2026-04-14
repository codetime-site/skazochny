<?php
/*
 * Template name: Шаблон Каталог товаров
 */

get_header(); ?>


	<?php do_action( 'ocean_before_content_wrap' ); ?>

	<div id="content-wrap" class="container clr">

		<div id="primary" class="content-area clr">
			<div id="content" class="site-content clr"> 
				<article class="single-page-article clr">
					<div class="entry clr" itemprop="text">


		
<div id="block-cat" class="container clr">
<h1>Товары для праздничной иллюминации фасадов и улиц</h1>
<ul class="cat-grid">
<?php
//Блок Категории
//$product_cats = array( 'belt-layt', 'dyuralayt', 'gibkiy-neon', 'bahroma', 'girlyanda-dozhd', 'girlyandyi-na-derevya', 'nit', 'girlyanda-iz-sharikov', 'svetodiodnaya-setka', 'sosulki', 'svetodiodnyie-derevya', 'akrilovyie-figuryi', 'girlyandyi-snezhinka' );

global $product, $woocommerce_loop, $wp, $wpdb;

$taxonomy = 'product_cat';
$orderby = 'name';
$order = 'ASC';
$show_count = 0; // 1 for yes, 0 for no
$pad_counts = 0; // 1 for yes, 0 for no
$hierarchical = 1; // 1 for yes, 0 for no
$title = '';
$empty = 1;

$args = array(
    'taxonomy' => $taxonomy,
    'show_count' => $show_count,
    'pad_counts' => $pad_counts,
    'hierarchical' => $hierarchical,
    'title_li' => $title,
    'hide_empty' => $empty,
    'parent' => 0,
	        'include' =>  '127,128,129,130,131,132,133,141,144,147,479,705,777,779,784,785,788,789,126,795',
		    'orderby' => 'include',
);

$all_categories = get_categories( $args );

	foreach ($all_categories as $cat) {
		$category_id = $cat->term_id;
		$term_link = get_term_link( $category_id, 'product_cat' );

	    $thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
	    $term_img = wp_get_attachment_url( $thumbnail_id );

		$args2 = array('taxonomy' => $taxonomy,'parent' => $category_id,'hierarchical' => $hierarchical, 'orderby' => $orderby, 'order' => $order,'hide_empty' => $empty);
		$sub_cats = get_categories( $args2 );
		$categories_cnt = count($sub_cats);

		if ($categories_cnt != 0){

			echo '<li><div><ul class="cat-grid-inner"><li><a href="' . $term_link . '"><img src="' . $term_img . '"></a></li><li><a href="' . $term_link . '"><span class="cat-title">' .$cat->name . '</span></a>';

				if($sub_cats) {
					echo "<ul>";
						foreach($sub_cats as $sub_category) {
							echo '<li><a href="' . get_term_link( $sub_category, $taxonomy ) . '">' . $sub_category->cat_name . '</a></li>';
						 }
					echo "</ul></ul></div></li>";
				}

		} else {
		    echo "<ul class='category'><li>".$cat->name. "</li></ul></div></li>";
		}

	}

?>
</ul></div>

<?php
the_content();
?>


							</div>
					</article>
				</div>
			</div><!-- #primary -->

		<?php do_action( 'ocean_after_primary' ); ?>

	</div><!-- #content-wrap -->

	<?php do_action( 'ocean_after_content_wrap' ); ?>

<?php get_footer(); ?>

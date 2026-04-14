<?php
/**
 * Product attributes
 *
 * Used by list_attributes() in the products class.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-attributes.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! $product_attributes ) {
	return;
}

global $product;
$fullsize = get_post_meta( $product->get_id(), '_fullsize', true );

?>
	 
<div class="woocommerce-product-details__short-description" id="tab-new_full">
	<table class="p-p-table-mini-h"><tbody>

		<?php foreach ( $product_attributes as $product_attribute_key => $product_attribute ) : ?>
		<tr>		
			<td><span class="p-p-dotted-mini-h"><span class="p-p-white-mini-h"><?php echo wp_kses_post( $product_attribute['label'] ); ?></span></span></td>
			<td><span class="val-mini-h"><?php echo wp_kses_post( $product_attribute['value'] ); ?></span></td>
		</tr>
		<?php 
		endforeach; 
		?>


		<?php if ($fullsize) { ?>		
		<tr>		
			<td><span class="p-p-dotted-mini-h"><span class="p-p-white-mini-h">Объем упаковки</span></span></td>
			<td><span class="val-mini-h"><?php echo $fullsize; ?> м<sup>3</sup></span></td>
		</tr>
		<?php } ?>
	
	</tbody></table>

</div>

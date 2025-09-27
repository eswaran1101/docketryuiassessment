<?php
defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}
?>

<div <?php wc_product_class( 'product-grid-custom', $product ); ?>>

    <!-- Product Image -->
    <a href="<?php the_permalink(); ?>" class="product-image">
        <?php echo woocommerce_get_product_thumbnail('large'); ?>
    </a>
<div class="product-details-area">
    <!-- Product Title -->
    <h2 class="product-title">
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </h2>
<div class="product-details">
    <!-- Product Price -->
    <div class="product-price">
        <?php echo $product->get_price_html(); ?>
    </div>

 <div class="note">
    <?php
    $short_description = apply_filters( 'woocommerce_short_description', $post->post_excerpt );
    $trimmed_desc = wp_trim_words( $short_description, 8, '...' ); 
    echo $trimmed_desc;
    ?>
</div>



    <!-- Buttons -->
    <div class="buttons">
        <?php woocommerce_template_loop_add_to_cart(); ?>
        <a href="<?php the_permalink(); ?>" class="button view-details">View All Details</a>
    </div>
</div>
</div>
</div>

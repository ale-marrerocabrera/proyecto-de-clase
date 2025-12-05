<?php
require_once '../includes/config.php';
require_once 'header.php';

$cart = getCart();
$totalProducts = getCartCount();
$totalPrice = getCartTotal();
?>
<script type="module" src="../js/cart.js"></script>
<div class="container">
    <section class="cart">
        <h1 class="cart__title"><?php echo t('cart'); ?></h1>

        <?php if (empty($cart)): ?>
            <div class="cart__empty">
                <p><?php echo t('cart_empty'); ?></p>
                <a href="index.php" class="btn btn--primary"><?php echo t('back_to_store'); ?></a>
            </div>
        <?php else: ?>
            <div class="cart__content">
                <table class="cart__table">
                    <thead>
                        <tr>
                            <th><?php echo t('product_name'); ?></th>
                            <th><?php echo t('price'); ?></th>
                            <th><?php echo t('quantity'); ?></th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cart-items">
                        <?php foreach ($cart as $productId => $quantity): ?>
                            <?php $product = getProductById($productId); ?>
                            <?php if ($product): ?>
                                <tr data-product-id="<?php echo $productId; ?>">
                                    <td>
                                        <span class="cart__product-icon"><?php echo $product['image']; ?></span>
                                        <?php echo htmlspecialchars(getProductName($product, $lang)); ?>
                                    </td>
                                    <td><?php echo number_format($product['price'], 2); ?><?php echo t('currency'); ?></td>
                                    <td><?php echo $quantity; ?></td>
                                    <td><?php echo number_format($product['price'] * $quantity, 2); ?><?php echo t('currency'); ?></td>
                                    <td>
                                        <button 
                                            class="btn btn--danger btn--small"
                                            onclick="removeFromCart(<?php echo $productId; ?>)"
                                        >
                                            <?php echo t('remove'); ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="cart__summary">
                    <div class="cart__summary-row">
                        <span><?php echo t('total_products'); ?>:</span>
                        <span id="summary-count"><?php echo $totalProducts; ?></span>
                    </div>
                    <div class="cart__summary-row cart__summary-row--total">
                        <span><?php echo t('total_price'); ?>:</span>
                        <span id="summary-price"><?php echo number_format($totalPrice, 2); ?><?php echo t('currency'); ?></span>
                    </div>
                </div>

                <div class="cart__actions">
                    <a href="index.php" class="btn btn--secondary"><?php echo t('back_to_store'); ?></a>
                    <button class="btn btn--danger" onclick="clearCart()">
                        <?php echo t('clear_cart'); ?>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once 'footer.php'; ?>

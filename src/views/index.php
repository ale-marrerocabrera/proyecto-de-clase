<?php
require_once '../includes/config.php';
require_once 'header.php';
?>
<?php require_once "components/carousel.php" ?>

<div class="container main">
    <span class="cart__title"><?php echo t("wish_list") ?></span>
    <div class="products__grid cart main container" id="wishList"></div>
</div>

</body>
<?php require_once "footer.php"; ?>
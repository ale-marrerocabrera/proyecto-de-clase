<?php
require_once '../includes/config.php';
require_once 'header.php';

if (!isAdmin()) {
    exit("Tienes que ser admin para entrar a esta página");
}
?>
<script type="module" src="../js/products.js" defer></script>
<script type="module" src="../js/config.js" defer></script>
<div class="form-group container">
    <span class="form-label"><?php echo t("search") ?></span>
    <input type="text" name="" class="form-input" id="searchProducts">
</div>
<div class="products__grid main container" id="manageProducts">
</div>

</body>
<?php require_once "footer.php"; ?>
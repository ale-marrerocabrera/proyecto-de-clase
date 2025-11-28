<?php
require_once '../includes/config.php';
require_once 'header.php';

if (!isAdmin()) {
    exit("Tienes que ser admin para entrar a esta página");
}
?>
<div class="products">
    <div class="product-card">
        <div class="product-card__name">asd</div>
    </div>
</div>

</body>
<?php require_once "footer.php"; ?>
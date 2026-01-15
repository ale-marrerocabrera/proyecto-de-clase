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
<div class="container products-header">
    <button id="openCreateProduct" class="btn btn-primary">
        ➕ Agregar producto
    </button>
</div>
<div class="products__grid main container" id="manageProducts">
</div>

</body>

<div class="modal" id="createProductModal">
    <div class="modal-content">
        <span class="modal-close" id="closeCreateProduct">&times;</span>

        <h2>Crear producto</h2>

        <form id="createProductForm" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Nombre en ingles</label>
                <input type="text" name="nombre_en" required>
            </div>

            <div class="form-group">
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" required>
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" step="0" name="stock" required>
            </div>

            <div class="form-group">
                <label>Imagen</label>
                <input type="file" name="imagen" accept="image/*">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    Guardar producto
                </button>
            </div>
        </form>
    </div>
</div>
<div class="modal" id="updateProductModal" data-id="">
    <div class="modal-content">
        <span class="modal-close" id="closeUpdateProduct">&times;</span>

        <h2>Actualizar producto</h2>

        <form id="updateProductForm" enctype="multipart/form-data" data-id="">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Nombre en ingles</label>
                <input type="text" name="nombre_en" required>
            </div>

            <div class="form-group">
                <label>Precio</label>
                <input type="number" step="0.01" name="precio" required>
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" step="0" name="stock" required>
            </div>

            <div class="form-group">
                <label>Imagen</label>
                <input type="file" name="imagen" accept="image/*">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    Actualizar producto
                </button>
            </div>
        </form>
    </div>
</div>
<?php require_once "footer.php"; ?>
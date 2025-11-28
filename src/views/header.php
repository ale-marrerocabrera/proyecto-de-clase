<?php require_once "../includes/config.php";
require_once "../includes/lang.php";

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" data-theme="<?php echo $theme; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('site_title'); ?></title>
    <link rel="stylesheet" href="../css/styles.css">
    <script type="module" src="../js/config.js" defer></script>
    <script type="module" src="../js/products.js" defer></script>
</head>

<body class="<?php echo $theme; ?>">
    <header class="header">
        <div class="header__container">
            <a href="index.php" class="header__logo"><?php echo t('site_title'); ?></a>
            <nav class="header__nav">
                <?php if (isAdmin()): ?><a href="manage_products.php" class="nav__link"><?php echo t('products');
                                                                                    endif ?></a>
                    <a href="carrito.php" class="nav__link nav__link--cart">
                        <?php echo t('cart'); ?>
                        <span class="cart-badge" id="cart-count"><?php echo getCartCount(); ?></span>
                    </a>
                    <a href="preferencias.php" class="nav__link"><?php echo t('preferences'); ?></a>
                    <?php if (isLoggedIn()): ?>
                        <span class="nav__user">
                            <?php echo t('welcome'); ?>, <?php echo htmlspecialchars(getUsername()); ?>
                            <?php if (isAdmin()): ?>
                                <span class="badge badge--admin">Admin</span>
                            <?php endif; ?>
                        </span>
                        <a href="logout.php" class="nav__link nav__link--logout"><?php echo t('logout'); ?></a>
                    <?php else: ?>
                        <a href="login.php" class="nav__link"><?php echo t('login'); ?></a>
                    <?php endif; ?>
            </nav>
        </div>
    </header>
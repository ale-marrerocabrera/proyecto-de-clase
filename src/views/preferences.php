<?php 
require_once '../includes/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newLang = isset($_POST['language']) ? $_POST['language'] : 'es';
    $newTheme = isset($_POST['theme']) ? $_POST['theme'] : 'light';
    
    if (in_array($newLang, ['es', 'en'])) {
        setcookie('language', $newLang, time() + (365 * 24 * 60 * 60), '/');
        $lang = $newLang;
    }
    
    if (in_array($newTheme, ['light', 'dark'])) {
        setcookie('theme', $newTheme, time() + (365 * 24 * 60 * 60), '/');
        $theme = $newTheme;
    }
    
    require_once '../includes/lang.php';
    
    $message = t('preferences_saved');
}

require_once 'header.php';
?>

<div class="container">
    <section class="preferences">
        <h1 class="preferences__title"><?php echo t('preferences'); ?></h1>

        <?php if ($message): ?>
            <div class="alert alert--success">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="preferences__form">
            <div class="form-group">
                <label for="language" class="form-label"><?php echo t('language'); ?></label>
                <select name="language" id="language" class="form-select">
                    <option value="es" <?php echo $lang === 'es' ? 'selected' : ''; ?>>
                        <?php echo t('spanish'); ?>
                    </option>
                    <option value="en" <?php echo $lang === 'en' ? 'selected' : ''; ?>>
                        <?php echo t('english'); ?>
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="theme" class="form-label"><?php echo t('theme'); ?></label>
                <select name="theme" id="theme" class="form-select">
                    <option value="light" <?php echo $theme === 'light' ? 'selected' : ''; ?>>
                        <?php echo t('light'); ?>
                    </option>
                    <option value="dark" <?php echo $theme === 'dark' ? 'selected' : ''; ?>>
                        <?php echo t('dark'); ?>
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn--primary">
                <?php echo t('save_preferences'); ?>
            </button>
        </form>
    </section>
</div>


<?php

require_once "footer.php";
?>

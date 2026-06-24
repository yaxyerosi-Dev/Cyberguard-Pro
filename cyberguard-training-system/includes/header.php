<?php
if (!isset($pageTitle)) $pageTitle = getSetting('site_name', SITE_NAME);
if (!isset($bodyClass)) $bodyClass = '';
$siteName = getSetting('site_name', SITE_NAME);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e($siteName) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/print.css" media="print">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="<?= BASE_URL ?>/assets/js/theme.js" defer></script>
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body class="<?= e($bodyClass) ?>">
<?php if ($flash): ?>
<div class="toast-container" id="flashToast" data-type="<?= e($flash['type']) ?>" data-message="<?= e($flash['message']) ?>"></div>
<?php endif; ?>

<?php

$voorletters = '';
if ($user) {
    $delen = explode(' ', $user['full_name']);
    $voorletters = strtoupper(substr($delen[0], 0, 1));
    if (count($delen) > 1) {
        $voorletters .= strtoupper(substr(end($delen), 0, 1));
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $taal ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titel) ?> - Easy English</title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<header class="topbar">
    <a class="brand" href="index.php">
        <img class="logo" src="assets/img/logo.png" alt="Easy English logo">
        <span class="brand-name">Easy English</span>
    </a>

    <nav class="main-nav">
        <?php if ($user) { ?>
            <a href="index.php" class="<?= $actief == 'lijsten' ? 'active' : '' ?>"><?= t('Mijn lijsten') ?></a>
            <a href="toetsbouwer.php" class="<?= $actief == 'bouwer' ? 'active' : '' ?>"><?= t('Toets bouwer') ?></a>
            <a href="voortgang.php" class="<?= $actief == 'voortgang' ? 'active' : '' ?>"><?= t('Voortgang') ?></a>
            <?php if ($isAdmin) { ?>
                <a href="beheer.php" class="<?= $actief == 'beheer' ? 'active' : '' ?>"><?= t('Beheer') ?></a>
            <?php } ?>
        <?php } ?>
    </nav>

    <div class="header-right">
        <?php if ($taal == 'nl') { ?>
            <a class="taal-knop" href="taal.php?taal=en" title="English">EN</a>
        <?php } else { ?>
            <a class="taal-knop" href="taal.php?taal=nl" title="Nederlands">NL</a>
        <?php } ?>

        <?php if ($user) { ?>
            <a class="avatar" href="instellingen.php" title="<?= t('Instellingen') ?>"><?= htmlspecialchars($voorletters) ?></a>
        <?php } ?>
    </div>
</header>

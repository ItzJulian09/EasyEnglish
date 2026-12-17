<?php
require '../includes/init.php';

if ($user) {
    header('Location: index.php');
    exit;
}

$fout = '';
$naam = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $naam = trim($_POST['naam']);
    $email = trim($_POST['email']);
    $wachtwoord = $_POST['wachtwoord'];

    $userClass = new User();

    if ($naam == '' || $email == '') {
        $fout = t('Vul je naam en e-mailadres in.');
    } elseif (strlen($wachtwoord) < 8) {
        $fout = t('Je wachtwoord moet minimaal 8 tekens hebben.');
    } elseif (!isset($_POST['akkoord'])) {
        $fout = t('Je moet akkoord gaan met de voorwaarden.');
    } elseif ($userClass->getByEmail($email)) {
        $fout = t('Dit e-mailadres is al in gebruik.');
    } else {
        $_SESSION['user_id'] = $userClass->register($naam, $email, $wachtwoord);
        $_SESSION['melding'] = t('Welkom bij EasyEnglish! Maak je eerste woordenlijst aan.');
        header('Location: index.php');
        exit;
    }
}

$titel = t('Registreren');
$actief = '';
include '../includes/header.php';
?>

<main class="auth-page">
    <div class="auth-card auth-card-wide">
        <div class="card-header-center">
            <h1><?= t('Account aanmaken') ?></h1>
            <p><?= t('Begin direct met het bouwen van jouw Engelse woordenschat') ?></p>
        </div>

        <?php if ($fout != '') { ?>
            <div class="flash flash-error"><?= $fout ?></div>
        <?php } ?>

        <form method="post" class="form-stack">
            <label class="field">
                <span class="field-label"><?= t('Volledige naam') ?></span>
                <input class="input" type="text" name="naam" value="<?= htmlspecialchars($naam) ?>" placeholder="<?= t('bijv. Sven de Vries') ?>" required>
            </label>

            <label class="field">
                <span class="field-label"><?= t('E-mailadres') ?></span>
                <input class="input" type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="<?= t('bijv. sven@voorbeeld.nl') ?>" required>
            </label>

            <label class="field">
                <span class="field-label"><?= t('Wachtwoord') ?></span>
                <input class="input" type="password" name="wachtwoord" placeholder="<?= t('Minimaal 8 tekens') ?>" minlength="8" required>
            </label>

            <label class="checkbox-row">
                <input type="checkbox" name="akkoord" required>
                <span><?= t('Ik ga akkoord met de') ?> <b><?= t('Algemene Voorwaarden') ?></b> <?= t('en het') ?> <b><?= t('Privacybeleid') ?></b> <?= t('van EasyEnglish.') ?></span>
            </label>

            <div class="auth-actions">
                <button class="btn btn-primary" type="submit"><?= t('Account Aanmaken') ?></button>
                <p class="auth-switch"><?= t('Heb je al een account?') ?> <a href="login.php"><?= t('Inloggen') ?></a></p>
            </div>
        </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

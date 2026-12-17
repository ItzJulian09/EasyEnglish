<?php
require '../includes/init.php';

if ($user) {
    header('Location: index.php');
    exit;
}

$fout = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $wachtwoord = $_POST['wachtwoord'];

    $userClass = new User();
    $gevonden = $userClass->login($email, $wachtwoord);

    if ($gevonden) {
        $_SESSION['user_id'] = $gevonden['id'];
        header('Location: index.php');
        exit;
    } else {
        $fout = t('E-mailadres of wachtwoord is niet juist.');
    }
}

$titel = t('Inloggen');
$actief = '';
include '../includes/header.php';
?>

<main class="auth-page">
    <div class="auth-card">
        <div class="card-header-center">
            <h1><?= t('Inloggen bij EasyEnglish') ?></h1>
            <p><?= t('Leer Engels in je eigen tempo') ?></p>
        </div>

        <?php if ($fout != '') { ?>
            <div class="flash flash-error"><?= $fout ?></div>
        <?php } ?>

        <form method="post" class="form-stack">
            <label class="field">
                <span class="field-label"><?= t('E-mailadres') ?></span>
                <input class="input" type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="naam.achternaam@gmail.com" required>
            </label>

            <label class="field">
                <span class="field-label"><?= t('Wachtwoord') ?></span>
                <input class="input" type="password" name="wachtwoord" required>
            </label>

            <div class="auth-actions">
                <button class="btn btn-primary" type="submit"><?= t('Inloggen') ?></button>
                <p class="auth-switch"><?= t('Nog geen account?') ?> <a href="register.php"><?= t('Registreren') ?></a></p>
            </div>
        </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

<?php
require '../includes/init.php';

if (!$user) {
    header('Location: login.php');
    exit;
}

$wordList = new WordList();
$lijst = $wordList->getById($_GET['id']);

$magZien = false;
if ($lijst) {
    if ($lijst['is_public'] == 1 && $lijst['is_published'] == 1) {
        $magZien = true;
    }
    if ($lijst['user_id'] == $user['id'] || $isAdmin) {
        $magZien = true;
    }
}

if (!$magZien) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['start'])) {
    $woorden = $wordList->getWords($lijst['id']);
    if (count($woorden) == 0) {
        $_SESSION['melding'] = t('Deze lijst heeft nog geen woorden.');
        header('Location: index.php');
        exit;
    }
    shuffle($woorden);

    $vragen = [];
    foreach ($woorden as $woord) {
        if ($lijst['direction'] == 'en-nl') {
            $vragen[] = ['vraag' => $woord['english'], 'antwoord' => $woord['dutch']];
        } else {
            $vragen[] = ['vraag' => $woord['dutch'], 'antwoord' => $woord['english']];
        }
    }

    $_SESSION['toets'] = [
        'lijst_id' => $lijst['id'],
        'vragen'   => $vragen,
        'nummer'   => 0,
        'goed'     => 0,
        'fouten'   => [],
        'status'   => '',
        'antwoord' => '',
        'score'    => null,
    ];

    header('Location: toets.php?id=' . $lijst['id']);
    exit;
}

if (!isset($_SESSION['toets']) || $_SESSION['toets']['lijst_id'] != $lijst['id']) {
    header('Location: toets.php?id=' . $lijst['id'] . '&start=1');
    exit;
}

$toets = $_SESSION['toets'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $huidige = $toets['vragen'][$toets['nummer']];

    if (isset($_POST['controleer'])) {
        $gegeven = trim($_POST['antwoord']);
        $toets['antwoord'] = $gegeven;

        if (strtolower($gegeven) == strtolower(trim($huidige['antwoord']))) {
            $toets['goed']++;
            $toets['status'] = 'goed';
        } else {
            $toets['fouten'][] = ['vraag' => $huidige['vraag'], 'gegeven' => $gegeven, 'antwoord' => $huidige['antwoord']];
            $toets['status'] = 'fout';
        }
    }

    if (isset($_POST['overslaan'])) {
        $toets['fouten'][] = ['vraag' => $huidige['vraag'], 'gegeven' => '-', 'antwoord' => $huidige['antwoord']];
        $toets['status'] = 'overgeslagen';
        $toets['antwoord'] = '';
    }

    if (isset($_POST['volgende'])) {
        $toets['nummer']++;
        $toets['status'] = '';
        $toets['antwoord'] = '';

        if ($toets['nummer'] == count($toets['vragen'])) {
            $attempt = new Attempt();
            $toets['score'] = $attempt->save($user['id'], $lijst['id'], $toets['goed'], count($toets['vragen']));
        }
    }

    $_SESSION['toets'] = $toets;
    header('Location: toets.php?id=' . $lijst['id']);
    exit;
}

$aantal = count($toets['vragen']);
$klaar = $toets['score'] !== null;

$titel = t('Typ Toets');
$actief = 'lijsten';
include '../includes/header.php';
?>

<main class="focus-content">

<?php if ($klaar) { ?>
    <div class="typing-card">
        <div class="term-display">
            <p class="term-label"><?= t('Toets afgerond') ?> - <?= htmlspecialchars($lijst['title']) ?></p>
            <p class="result-score"><?= $toets['score'] ?>%</p>
            <p><?= t('Je had') ?> <?= $toets['goed'] ?> <?= t('van de') ?> <?= $aantal ?> <?= t('woorden goed.') ?></p>
        </div>

        <?php if (count($toets['fouten']) > 0) { ?>
            <table class="data-table">
                <tr>
                    <th><?= t('Woord') ?></th>
                    <th><?= t('Jouw antwoord') ?></th>
                    <th><?= t('Goede antwoord') ?></th>
                </tr>
                <?php foreach ($toets['fouten'] as $fout) { ?>
                    <tr>
                        <td class="strong"><?= htmlspecialchars($fout['vraag']) ?></td>
                        <td><?= htmlspecialchars($fout['gegeven']) ?></td>
                        <td class="strong"><?= htmlspecialchars($fout['antwoord']) ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>

        <div class="control-row">
            <a class="btn btn-soft" href="index.php"><?= t('Naar mijn lijsten') ?></a>
            <a class="btn btn-primary" href="toets.php?id=<?= $lijst['id'] ?>&start=1"><?= t('Opnieuw oefenen') ?></a>
        </div>
    </div>

<?php } else { ?>
    <?php $huidige = $toets['vragen'][$toets['nummer']]; ?>

    <div class="typing-card">
        <p class="progress-text"><?= t('Woord') ?> <?= $toets['nummer'] + 1 ?> <?= t('van') ?> <?= $aantal ?></p>

        <div class="term-display">
            <p class="term-label">
                <?= $lijst['direction'] == 'en-nl' ? t('Vertaal naar het Nederlands') : t('Vertaal naar het Engels') ?>
            </p>
            <p class="term"><?= htmlspecialchars($huidige['vraag']) ?></p>
        </div>

        <?php if ($toets['status'] == '') { ?>
            <form method="post" class="typing-form">
                <input class="answer-input" type="text" name="antwoord" autocomplete="off" placeholder="<?= t('Typ hier je antwoord...') ?>" autofocus>
                <div class="control-row">
                    <button class="btn btn-soft" type="submit" name="overslaan"><?= t('Overslaan') ?></button>
                    <button class="btn btn-primary" type="submit" name="controleer"><?= t('Controleer Antwoord') ?></button>
                </div>
            </form>
        <?php } else { ?>
            <input class="answer-input" type="text" value="<?= htmlspecialchars($toets['antwoord']) ?>" readonly>
        <?php } ?>
    </div>

    <?php if ($toets['status'] != '') { ?>
        <form method="post" class="feedback-toast">
            <?php if ($toets['status'] == 'goed') { ?>
                <span class="icon-indicator icon-goed"><img src="assets/icons/check.svg" alt=""></span>
                <div class="feedback-text">
                    <p class="feedback-title"><?= t('Goed zo!') ?></p>
                    <p><?= t('Jouw antwoord:') ?> <b><?= htmlspecialchars($toets['antwoord']) ?></b></p>
                </div>
            <?php } elseif ($toets['status'] == 'fout') { ?>
                <span class="icon-indicator"><img src="assets/icons/alert-circle.svg" alt=""></span>
                <div class="feedback-text">
                    <p class="feedback-title"><?= t('Oeps! Net niet helemaal goed.') ?></p>
                    <p><?= t('Jouw antwoord:') ?> <b><?= htmlspecialchars($toets['antwoord']) ?></b> - <?= t('Juiste spelling is:') ?> <b><?= htmlspecialchars($huidige['antwoord']) ?></b></p>
                </div>
            <?php } else { ?>
                <span class="icon-indicator"><img src="assets/icons/alert-circle.svg" alt=""></span>
                <div class="feedback-text">
                    <p class="feedback-title"><?= t('Overgeslagen') ?></p>
                    <p><?= t('Het goede antwoord is:') ?> <b><?= htmlspecialchars($huidige['antwoord']) ?></b></p>
                </div>
            <?php } ?>

            <button class="btn btn-primary" type="submit" name="volgende" autofocus><?= t('Volgende') ?></button>
        </form>
    <?php } ?>
<?php } ?>

</main>

<?php include '../includes/footer.php'; ?>

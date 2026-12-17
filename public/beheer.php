<?php
require '../includes/init.php';

if (!$isAdmin) {
    header('Location: index.php');
    exit;
}

$wordList = new WordList();

if (isset($_POST['verwijder_id'])) {
    $wordList->deleteAsAdmin($_POST['verwijder_id']);
    $_SESSION['melding'] = t('De toets is verwijderd.');
    header('Location: beheer.php');
    exit;
}

$zoek = '';
if (isset($_GET['zoek'])) {
    $zoek = trim($_GET['zoek']);
}
$lijsten = $wordList->getAllLists($zoek);

$titel = t('Beheer');
$actief = 'beheer';
include '../includes/header.php';
?>

<main class="page">
    <div class="title-area">
        <h1><?= t('Beheer') ?></h1>
        <p><?= t('Alle toetsen van alle gebruikers. Als beheerder kun je elke toets verwijderen.') ?></p>
    </div>

    <?php toonMelding(); ?>

    <form method="get" class="search-input">
        <img src="assets/icons/search.svg" alt="">
        <input type="search" name="zoek" value="<?= htmlspecialchars($zoek) ?>" placeholder="<?= t('Zoek op toetsnaam of maker...') ?>">
    </form>

    <div class="card">
        <table class="data-table">
            <tr>
                <th><?= t('Naam Woordenlijst') ?></th>
                <th><?= t('Gemaakt door') ?></th>
                <th><?= t('Woorden') ?></th>
                <th>Status</th>
                <th></th>
            </tr>
            <?php foreach ($lijsten as $lijst) { ?>
                <tr>
                    <td class="strong"><a href="lijst.php?id=<?= $lijst['id'] ?>"><?= htmlspecialchars($lijst['title']) ?></a></td>
                    <td><?= htmlspecialchars($lijst['full_name']) ?><br><small><?= htmlspecialchars($lijst['email']) ?></small></td>
                    <td><?= $lijst['word_count'] ?></td>
                    <td>
                        <span class="badge">
                            <?php
                            if ($lijst['is_published'] == 0) {
                                echo t('Concept');
                            } elseif ($lijst['is_public'] == 1) {
                                echo t('Openbaar');
                            } else {
                                echo t('Privé');
                            }
                            ?>
                        </span>
                    </td>
                    <td>
                        <form method="post" onsubmit="return confirm('<?= t('Weet je zeker dat je deze toets wilt verwijderen?') ?>');">
                            <input type="hidden" name="verwijder_id" value="<?= $lijst['id'] ?>">
                            <button class="icon-button" type="submit" title="<?= t('Verwijderen') ?>">
                                <img src="assets/icons/trash.svg" alt="<?= t('Verwijderen') ?>">
                            </button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

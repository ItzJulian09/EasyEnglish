<?php
require '../includes/init.php';

if (!$user) {
    header('Location: login.php');
    exit;
}

$wordList = new WordList();
$fout = '';

$id = 0;
$lijstTitel = '';
$omschrijving = '';
$categorie = '';
$richting = 'nl-en';
$openbaar = $user['default_public'];
$woorden = [];

if (isset($_GET['id'])) {
    $lijst = $wordList->getById($_GET['id']);

    if (!$lijst || $lijst['user_id'] != $user['id']) {
        header('Location: index.php');
        exit;
    }

    $id = $lijst['id'];
    $lijstTitel = $lijst['title'];
    $omschrijving = $lijst['description'];
    $categorie = $lijst['category'];
    $richting = $lijst['direction'];
    $openbaar = $lijst['is_public'];
    $woorden = $wordList->getWords($id);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lijstTitel = trim($_POST['titel']);
    $omschrijving = trim($_POST['omschrijving']);
    $categorie = trim($_POST['categorie']);
    $richting = $_POST['richting'];
    $openbaar = isset($_POST['openbaar']) ? 1 : 0;

    $gepubliceerd = ($_POST['knop'] == 'publiceren') ? 1 : 0;

    $woorden = [];
    $nederlands = [];
    $engels = [];
    if (isset($_POST['nederlands'])) {
        $nederlands = $_POST['nederlands'];
        $engels = $_POST['engels'];
    }

    for ($i = 0; $i < count($nederlands); $i++) {
        $nl = trim($nederlands[$i]);
        $en = trim($engels[$i]);

        if ($nl == '' && $en == '') {
            continue;
        }
        if ($nl == '' || $en == '') {
            $fout = t('Vul bij elke rij zowel het Nederlandse als het Engelse woord in.');
        }
        $woorden[] = ['dutch' => $nl, 'english' => $en];
    }

    if ($lijstTitel == '') {
        $fout = t('Geef je toets een titel.');
    } elseif ($gepubliceerd == 1 && count($woorden) == 0) {
        $fout = t('Voeg minimaal één woord toe om te publiceren.');
    }

    if ($fout == '') {
        if ($id == 0) {
            $id = $wordList->create($user['id'], $lijstTitel, $omschrijving, $categorie, $richting, $openbaar, $gepubliceerd);
        } else {
            $wordList->update($id, $lijstTitel, $omschrijving, $categorie, $richting, $openbaar, $gepubliceerd);
        }
        $wordList->saveWords($id, $woorden);

        if ($gepubliceerd == 1) {
            $_SESSION['melding'] = t('Je woordenlijst is gepubliceerd!');
            header('Location: index.php');
        } else {
            $_SESSION['melding'] = t('Concept opgeslagen.');
            header('Location: toetsbouwer.php?id=' . $id);
        }
        exit;
    }
}

$titel = t('Toets bouwer');
$actief = 'bouwer';
include '../includes/header.php';
?>

<main class="page">
    <?php toonMelding(); ?>

    <?php if ($fout != '') { ?>
        <div class="flash flash-error"><?= $fout ?></div>
    <?php } ?>

    <form method="post" class="builder-layout">
        <div class="meta-column">
            <div class="card">
                <h2 class="card-title"><?= t('Toetsgegevens') ?></h2>

                <label class="field">
                    <span class="field-label"><?= t('Titel van de Toets') ?></span>
                    <input class="input" type="text" name="titel" value="<?= htmlspecialchars($lijstTitel) ?>" placeholder="<?= t('bijv. Academische Kernwoorden') ?>" required>
                </label>

                <label class="field">
                    <span class="field-label"><?= t('Categorie') ?></span>
                    <input class="input" type="text" name="categorie" value="<?= htmlspecialchars($categorie) ?>" placeholder="<?= t('bijv. Alledaags') ?>">
                </label>

                <label class="field">
                    <span class="field-label"><?= t('Omschrijving') ?></span>
                    <textarea class="input" name="omschrijving" rows="3" placeholder="<?= t('Waar gaat deze lijst over?') ?>"><?= htmlspecialchars($omschrijving) ?></textarea>
                </label>

                <div class="field">
                    <span class="field-label"><?= t('Taalrichting') ?></span>
                    <div class="segmented">
                        <label>
                            <input type="radio" name="richting" value="nl-en" <?= $richting == 'nl-en' ? 'checked' : '' ?>>
                            <span>NL → EN</span>
                        </label>
                        <label>
                            <input type="radio" name="richting" value="en-nl" <?= $richting == 'en-nl' ? 'checked' : '' ?>>
                            <span>EN → NL</span>
                        </label>
                    </div>
                </div>

                <div class="field">
                    <span class="field-label"><?= t('Zichtbaarheid') ?></span>
                    <label class="switch-row">
                        <span class="switch-label"><img src="assets/icons/globe.svg" alt=""> <?= t('Openbaar maken') ?></span>
                        <input type="checkbox" name="openbaar" class="switch-input" <?= $openbaar ? 'checked' : '' ?>>
                        <span class="switch"></span>
                    </label>
                    <p class="help-text"><?= t('Indien openbaar, kunnen anderen je lijst zoeken en oefenen.') ?></p>
                </div>
            </div>
        </div>

        <div class="words-column">
            <div class="card">
                <div class="words-header">
                    <h2 class="card-title"><?= t('Woordenlijst') ?></h2>
                    <button type="button" class="btn btn-soft" onclick="rijToevoegen()">
                        <img src="assets/icons/plus.svg" alt=""> <?= t('Rij Toevoegen') ?>
                    </button>
                </div>

                <div class="word-row word-row-head">
                    <span><?= t('Nederlands Woord / Zin') ?></span>
                    <span><?= t('Engelse Vertaling') ?></span>
                    <span></span>
                </div>

                <div id="rijen" class="word-rows">
                    <?php foreach ($woorden as $woord) { ?>
                        <div class="word-row">
                            <input class="input input-small" type="text" name="nederlands[]" value="<?= htmlspecialchars($woord['dutch']) ?>">
                            <input class="input input-small" type="text" name="engels[]" value="<?= htmlspecialchars($woord['english']) ?>">
                            <button type="button" class="icon-button icon-button-row" onclick="rijVerwijderen(this)">
                                <img src="assets/icons/trash.svg" alt="<?= t('Verwijderen') ?>">
                            </button>
                        </div>
                    <?php } ?>

                    <div class="word-row">
                        <input class="input input-small" type="text" name="nederlands[]" placeholder="<?= t('Nieuw Nederlands woord...') ?>">
                        <input class="input input-small" type="text" name="engels[]" placeholder="<?= t('Engelse vertaling...') ?>">
                        <button type="button" class="icon-button icon-button-row" onclick="rijVerwijderen(this)">
                            <img src="assets/icons/trash.svg" alt="<?= t('Verwijderen') ?>">
                        </button>
                    </div>
                </div>
            </div>

            <div class="builder-footer">
                <button class="btn btn-outline" type="submit" name="knop" value="concept"><?= t('Concept Opslaan') ?></button>
                <button class="btn btn-primary" type="submit" name="knop" value="publiceren"><?= t('Publiceren') ?></button>
            </div>
        </div>
    </form>
</main>

<script>
    function rijToevoegen() {
        let rij = document.createElement('div');
        rij.className = 'word-row';
        rij.innerHTML =
            '<input class="input input-small" type="text" name="nederlands[]" placeholder="<?= t('Nieuw Nederlands woord...') ?>">' +
            '<input class="input input-small" type="text" name="engels[]" placeholder="<?= t('Engelse vertaling...') ?>">' +
            '<button type="button" class="icon-button icon-button-row" onclick="rijVerwijderen(this)">' +
            '<img src="assets/icons/trash.svg" alt="<?= t('Verwijderen') ?>"></button>';
        document.getElementById('rijen').appendChild(rij);
    }

    function rijVerwijderen(knop) {
        knop.parentElement.remove();
    }
</script>

<?php include '../includes/footer.php'; ?>

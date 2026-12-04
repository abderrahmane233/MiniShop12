<?php
/**
 * admin/produit_formulaire.php - Ajout ET modification d'un produit (CRUD).
 *  - sans paramètre « id » : ajout d'un nouveau produit ;
 *  - avec « id » (ex. ?id=3) : modification du produit existant.
 */
require_once __DIR__ . '/../includes/init.php';

exigerAdministrateur();
$pdo = obtenirConnexion();

// Mode modification : on charge le produit existant
$idProduit = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$produit   = null;

if ($idProduit !== false && $idProduit > 0) {
    $produit = trouverProduitParId($pdo, $idProduit);
    if ($produit === null) {
        definirMessage('erreur', 'Produit introuvable.');
        rediriger('admin/produits.php');
    }
}

$modeModification = $produit !== null;
$erreurs          = [];

// Valeurs affichées dans le formulaire
$nom         = $modeModification ? $produit['nom'] : '';
$description = $modeModification ? $produit['description'] : '';
$prix        = $modeModification ? (string) $produit['prix'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim((string) ($_POST['nom'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $prix        = trim((string) ($_POST['prix'] ?? ''));

    // Le prix peut être saisi avec une virgule (ex. 1250,50)
    $prixNumerique = str_replace(',', '.', str_replace(' ', '', $prix));

    // Validation
    if (!verifierCsrf()) {
        $erreurs[] = 'Requête invalide, veuillez réessayer.';
    }
    if ($nom === '' || mb_strlen($nom, 'UTF-8') > 150) {
        $erreurs[] = 'Le nom est obligatoire (150 caractères maximum).';
    }
    if ($description === '') {
        $erreurs[] = 'La description est obligatoire.';
    }
    if (!is_numeric($prixNumerique) || (float) $prixNumerique < 0 || (float) $prixNumerique > 99999999) {
        $erreurs[] = 'Le prix doit être un nombre positif.';
    }

    // Enregistrement
    if (count($erreurs) === 0) {
        try {
            if ($modeModification) {
                modifierProduit($pdo, (int) $produit['id'], $nom, $description, (float) $prixNumerique);
                definirMessage('succes', 'Produit modifié avec succès.');
            } else {
                ajouterProduit($pdo, $nom, $description, (float) $prixNumerique);
                definirMessage('succes', 'Produit ajouté avec succès.');
            }
            rediriger('admin/produits.php');
        } catch (PDOException $exception) {
            $erreurs[] = 'Erreur lors de l\'enregistrement du produit.';
        }
    }
}

$titrePage = $modeModification ? 'Modifier un produit' : 'Ajouter un produit';
require __DIR__ . '/../includes/entete.php';
?>

<h1><?= echapper($titrePage) ?></h1>

<?php foreach ($erreurs as $erreur): ?>
    <div class="message message-erreur"><?= echapper($erreur) ?></div>
<?php endforeach; ?>

<form method="post" class="formulaire">
    <?= champCsrf() ?>

    <label for="nom">Nom du produit</label>
    <input type="text" id="nom" name="nom" value="<?= echapper($nom) ?>" required maxlength="150">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5" required><?= echapper($description) ?></textarea>

    <label for="prix">Prix (MAD)</label>
    <input type="text" id="prix" name="prix" value="<?= echapper($prix) ?>" required inputmode="decimal">

    <div class="actions">
        <button type="submit" class="bouton"><?= $modeModification ? 'Enregistrer les modifications' : 'Ajouter le produit' ?></button>
        <a class="bouton bouton-secondaire" href="<?= echapper(url('admin/produits.php')) ?>">Annuler</a>
    </div>
</form>

<?php require __DIR__ . '/../includes/pied.php'; ?>

<?php
/**
 * inscription.php - Création d'un compte (nom, e-mail, mot de passe).
 */
require_once __DIR__ . '/includes/init.php';

// Un utilisateur déjà connecté n'a pas besoin de s'inscrire
if (estConnecte()) {
    rediriger('index.php');
}

$pdo     = obtenirConnexion();
$erreurs = [];
$nom     = '';
$email   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom                  = trim((string) ($_POST['nom'] ?? ''));
    $email                = trim((string) ($_POST['email'] ?? ''));
    $motDePasse           = (string) ($_POST['mot_de_passe'] ?? '');
    $confirmationMotPasse = (string) ($_POST['confirmation'] ?? '');

    // Validation des champs
    if (!verifierCsrf()) {
        $erreurs[] = 'Requête invalide, veuillez réessayer.';
    }
    if ($nom === '' || mb_strlen($nom, 'UTF-8') > 100) {
        $erreurs[] = 'Le nom est obligatoire (100 caractères maximum).';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email, 'UTF-8') > 150) {
        $erreurs[] = 'L\'adresse e-mail n\'est pas valide.';
    }
    if (mb_strlen($motDePasse, 'UTF-8') < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmationMotPasse) {
        $erreurs[] = 'La confirmation du mot de passe ne correspond pas.';
    }
    if (count($erreurs) === 0 && trouverUtilisateurParEmail($pdo, $email) !== null) {
        $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
    }

    // Création du compte
    if (count($erreurs) === 0) {
        try {
            creerUtilisateur($pdo, $nom, $email, $motDePasse);
            definirMessage('succes', 'Compte créé avec succès. Vous pouvez vous connecter.');
            rediriger('connexion.php');
        } catch (PDOException $exception) {
            $erreurs[] = 'Impossible de créer le compte pour le moment.';
        }
    }
}

$titrePage = 'Inscription';
require __DIR__ . '/includes/entete.php';
?>

<h1>Inscription</h1>

<?php foreach ($erreurs as $erreur): ?>
    <div class="message message-erreur"><?= echapper($erreur) ?></div>
<?php endforeach; ?>

<form method="post" class="formulaire">
    <?= champCsrf() ?>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?= echapper($nom) ?>" required maxlength="100">

    <label for="email">Adresse e-mail</label>
    <input type="email" id="email" name="email" value="<?= echapper($email) ?>" required maxlength="150">

    <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">

    <label for="confirmation">Confirmer le mot de passe</label>
    <input type="password" id="confirmation" name="confirmation" required minlength="8">

    <button type="submit" class="bouton">Créer mon compte</button>
</form>

<p>Déjà inscrit ? <a href="<?= echapper(url('connexion.php')) ?>">Se connecter</a></p>

<?php require __DIR__ . '/includes/pied.php'; ?>

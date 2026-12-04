<?php
/**
 * connexion.php - Connexion avec option « Se souvenir de mon e-mail » (cookie).
 */
require_once __DIR__ . '/includes/init.php';

// Déjà connecté : retour à l'accueil
if (estConnecte()) {
    rediriger('index.php');
}

$pdo     = obtenirConnexion();
$erreurs = [];

// Message affiché après une déconnexion
if (isset($_GET['deconnecte'])) {
    definirMessage('succes', 'Vous avez été déconnecté.');
}

// Page demandée avant la redirection vers la connexion
$redirection = (string) ($_POST['redirection'] ?? $_GET['redirection'] ?? '');

// L'e-mail est pré-rempli à partir du cookie s'il existe
$emailMemorise = lireCookie(COOKIE_EMAIL_MEMORISE, '') ?? '';
$email         = $emailMemorise;
$souvenir      = $emailMemorise !== '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email       = trim((string) ($_POST['email'] ?? ''));
    $motDePasse  = (string) ($_POST['mot_de_passe'] ?? '');
    $souvenir    = isset($_POST['souvenir_email']);

    if (!verifierCsrf()) {
        $erreurs[] = 'Requête invalide, veuillez réessayer.';
    } else {
        $utilisateur = authentifierUtilisateur($pdo, $email, $motDePasse);

        if ($utilisateur === null) {
            // Message volontairement vague : on ne révèle pas si l'e-mail existe
            $erreurs[] = 'E-mail ou mot de passe incorrect.';
        } else {
            // Cookie « Se souvenir de mon e-mail »
            if ($souvenir) {
                definirCookie(COOKIE_EMAIL_MEMORISE, $email, DUREE_COOKIE_30_JOURS);
            } else {
                supprimerCookie(COOKIE_EMAIL_MEMORISE);
            }

            // Session : régénération de l'identifiant + stockage de l'utilisateur
            connecterUtilisateur($utilisateur);
            definirMessage('succes', 'Bienvenue ' . $utilisateur['nom'] . ' !');
            redirigerVers(cheminRetourSur($redirection, 'index.php'));
        }
    }
}

$titrePage = 'Connexion';
require __DIR__ . '/includes/entete.php';
?>

<h1>Connexion</h1>

<?php foreach ($erreurs as $erreur): ?>
    <div class="message message-erreur"><?= echapper($erreur) ?></div>
<?php endforeach; ?>

<form method="post" class="formulaire">
    <?= champCsrf() ?>
    <input type="hidden" name="redirection" value="<?= echapper($redirection) ?>">

    <label for="email">Adresse e-mail</label>
    <input type="email" id="email" name="email" value="<?= echapper($email) ?>" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <label class="case">
        <input type="checkbox" name="souvenir_email" value="1" <?= $souvenir ? 'checked' : '' ?>>
        Se souvenir de mon e-mail
    </label>

    <button type="submit" class="bouton">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="<?= echapper(url('inscription.php')) ?>">S'inscrire</a></p>

<?php require __DIR__ . '/includes/pied.php'; ?>

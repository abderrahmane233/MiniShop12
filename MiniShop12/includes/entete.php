<?php
/**
 * includes/entete.php
 * En-tête HTML commun : menu de navigation, thème et messages.
 * Variable attendue : $titrePage (facultative).
 */
$titrePage      = $titrePage ?? 'MiniShop';
$themeActuel    = obtenirTheme();
$nouveauTheme   = $themeActuel === 'sombre' ? 'clair' : 'sombre';
$utilisateur    = utilisateurCourant();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= echapper($titrePage) ?> - MiniShop</title>
    <link rel="stylesheet" href="<?= echapper(url('assets/css/style.css')) ?>">
</head>
<body class="theme-<?= echapper($themeActuel) ?>">

<header class="entete">
    <div class="conteneur entete-contenu">
        <a class="logo" href="<?= echapper(url('index.php')) ?>">MiniShop</a>

        <nav class="menu">
            <a href="<?= echapper(url('index.php')) ?>">Catalogue</a>

            <?php if ($utilisateur !== null): ?>
                <a href="<?= echapper(url('panier.php')) ?>">Panier (<?= compterArticlesPanier() ?>)</a>
                <a href="<?= echapper(url('commandes.php')) ?>">Mes commandes</a>
                <?php if (estAdministrateur()): ?>
                    <a href="<?= echapper(url('admin/produits.php')) ?>">Administration</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?= echapper(url('connexion.php')) ?>">Connexion</a>
                <a href="<?= echapper(url('inscription.php')) ?>">Inscription</a>
            <?php endif; ?>
        </nav>

        <div class="outils">
            <!-- Choix du thème (mémorisé dans un cookie pendant 30 jours) -->
            <form method="post" action="<?= echapper(url('preferences.php')) ?>" class="formulaire-en-ligne">
                <?= champCsrf() ?>
                <input type="hidden" name="theme" value="<?= echapper($nouveauTheme) ?>">
                <input type="hidden" name="retour" value="<?= echapper($_SERVER['REQUEST_URI'] ?? '/') ?>">
                <button type="submit" class="bouton bouton-secondaire">Thème <?= echapper($nouveauTheme) ?></button>
            </form>

            <?php if ($utilisateur !== null): ?>
                <span class="nom-utilisateur"><?= echapper($utilisateur['nom']) ?></span>
                <form method="post" action="<?= echapper(url('deconnexion.php')) ?>" class="formulaire-en-ligne">
                    <?= champCsrf() ?>
                    <button type="submit" class="bouton bouton-danger">Déconnexion</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="conteneur">
    <?php foreach (recupererMessages() as $message): ?>
        <div class="message message-<?= echapper($message['type']) ?>">
            <?= echapper($message['texte']) ?>
        </div>
    <?php endforeach; ?>

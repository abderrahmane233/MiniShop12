<?php
/**
 * commander.php - Validation de la commande.
 * Enregistrement dans les tables « commandes » et « lignes_commande »
 * avec une transaction PDO, puis vidage du panier.
 */
require_once __DIR__ . '/includes/init.php';

exigerConnexion();

// Cette page n'accepte que la méthode POST avec un jeton CSRF valide
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf()) {
    definirMessage('erreur', 'Requête invalide.');
    rediriger('panier.php');
}

$pdo    = obtenirConnexion();
$lignes = detaillerPanier($pdo);

if (count($lignes) === 0) {
    definirMessage('erreur', 'Votre panier est vide.');
    rediriger('panier.php');
}

try {
    $total       = calculerTotalPanier($lignes);
    $idCommande  = enregistrerCommande($pdo, (int) utilisateurCourant()['id'], $lignes, $total);

    viderPanier();
    definirMessage('succes', 'Commande n° ' . $idCommande . ' enregistrée avec succès. Merci !');
    rediriger('commandes.php');
} catch (PDOException $exception) {
    // La transaction a été annulée (rollBack) : rien n'est enregistré
    definirMessage('erreur', 'Impossible d\'enregistrer la commande. Veuillez réessayer.');
    rediriger('panier.php');
}

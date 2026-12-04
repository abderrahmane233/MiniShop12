<?php
/**
 * admin/produit_supprimer.php - Suppression d'un produit (CRUD : delete).
 * Accepte uniquement une requête POST avec jeton CSRF valide.
 */
require_once __DIR__ . '/../includes/init.php';

exigerAdministrateur();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf()) {
    definirMessage('erreur', 'Requête invalide.');
    rediriger('admin/produits.php');
}

$idProduit = filter_var($_POST['id_produit'] ?? null, FILTER_VALIDATE_INT);

if ($idProduit === false || $idProduit <= 0) {
    definirMessage('erreur', 'Identifiant de produit invalide.');
    rediriger('admin/produits.php');
}

try {
    $pdo = obtenirConnexion();
    supprimerProduit($pdo, $idProduit);
    // Le produit supprimé est aussi retiré du panier de l'administrateur
    retirerDuPanier($idProduit);
    definirMessage('succes', 'Produit supprimé.');
} catch (PDOException $exception) {
    definirMessage('erreur', 'Impossible de supprimer ce produit.');
}

rediriger('admin/produits.php');

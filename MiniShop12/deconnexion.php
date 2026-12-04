<?php
/**
 * deconnexion.php - Déconnexion (destruction complète de la session).
 * Accepte uniquement une requête POST avec jeton CSRF valide.
 */
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf()) {
    deconnecterUtilisateur();
    rediriger('connexion.php?deconnecte=1');
}

// Accès direct ou jeton invalide : retour à l'accueil
rediriger('index.php');

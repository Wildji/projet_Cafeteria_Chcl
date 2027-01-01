<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estConnecte(): bool
{
    return isset($_SESSION['utilisateur_id']);
}

function exigerConnexion(): void
{
    if (!estConnecte()) {
        header('Location: /projet_cafeteria_chcl/projet_Cafeteria_Chcl/index.php');
        exit;
    }
}

function exigerRole(string $role_requis): void
{
    exigerConnexion();

    if ($_SESSION['role'] !== $role_requis) {
        http_response_code(403);
        exit("Accès refusé : vous n'avez pas l'autorisation.");
    }
}

function verifierCompteActif(): void
{
    if (estConnecte() && ($_SESSION['etat'] ?? '') !== 'actif') {
        session_unset();
        session_destroy();
        header('Location: /projet_cafeteria_chcl/projet_Cafeteria_Chcl/index.php');
        exit;
    }
}

function authentifier(
    PDO $connexion,
    string $email,
    string $password
): bool {
    $requete = $connexion->prepare(
        "SELECT id, nom, prenom, email, mot_de_passe, role, etat
        FROM utilisateurs WHERE email= :email LIMIT 1"
    );

    $requete->execute(['email' => $email]);
    $user = $requete->fetch();

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['mot_de_passe'])) {
        return false;
    }

    if (!$user['etat'] !== 'actif') {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['utilisateur_id'] = $user['id'];
    $_SESSION['nom'] = $user['nom'];
    $_SESSION['prenom'] = $user['prenom'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['etat'] = $user['etat'];

    return true;
}

function genererJetonCSRF(): string
{
    if (empty($_SESSION['jeton_csrf'])) {
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

function verifierJetonCSRF(string $jeton_recu): bool
{
    return isset($_SESSION['jeton_csrf']) && hash_equals($_SESSION['jeton_csrf'], $jeton_recu);
}

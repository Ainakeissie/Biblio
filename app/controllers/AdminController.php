<?php

class AdminController
{
    public static function liste(): void
    {
        $db = Flight::db();
        $recherche = trim((string) ($_GET['recherche'] ?? ''));
        $utilisateurs = Utilisateur::lister($db, $recherche);

        Flight::render('admin/utilisateurs', [
            'utilisateurs' => $utilisateurs,
            'recherche' => $recherche,
        ]);
    }

    public static function changerRole(string $id): void
    {
        csrfVerifier($_POST['csrf'] ?? null);
        $db = Flight::db();

        $role = trim((string) ($_POST['role'] ?? ''));
        $rolesAutorises = ['membre', 'gestionnaire', 'admin'];
        if (!in_array($role, $rolesAutorises, true)) {
            flash('erreur', 'Rôle inconnu');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        if ((int) $id === (int) idConnecte()) {
            flash('erreur', 'Vous ne pouvez pas changer votre propre rôle');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        $utilisateur = Utilisateur::trouver($db, (int) $id);
        if ($utilisateur === null) {
            Flight::notFound();
            return;
        }

        if ($utilisateur->role === 'admin' && $role !== 'admin' && Utilisateur::compterAdmins($db) <= 1) {
            flash('erreur', 'Impossible de retirer le rôle du dernier administrateur.');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        Utilisateur::changerRole($db, (int) $id, $role);
        flash('succes', 'Rôle modifié. Le changement sera effectif à la prochaine connexion de la personne.');
        Flight::redirect('/admin/utilisateurs');
    }
}

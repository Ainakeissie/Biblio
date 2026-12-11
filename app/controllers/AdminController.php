<?php

class AdminController
{
    public static function liste(): void
    {
        $recherche = trim((string) ($_GET['recherche'] ?? ''));
        $utilisateurs = UtilisateurService::lister($recherche);

        Flight::render('admin/utilisateurs', [
            'utilisateurs' => $utilisateurs,
            'recherche' => $recherche,
        ]);
    }

    public static function journal(): void
    {
        $db = Flight::db();
        $filtres = [
            'action' => trim((string) ($_GET['action'] ?? '')),
            'utilisateur_id' => (int) ($_GET['utilisateur_id'] ?? 0),
            'date_debut' => trim((string) ($_GET['date_debut'] ?? '')),
            'date_fin' => trim((string) ($_GET['date_fin'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $parPage = 20;

        $total = AuditLog::compter($db, $filtres);
        $nbPages = max(1, (int) ceil($total / $parPage));
        if ($page > $nbPages) {
            $page = $nbPages;
        }
        $journaux = AuditLog::lister($db, $filtres, $page, $parPage);
        $actions = AuditLog::actions($db);
        $utilisateurs = AuditLog::utilisateurs($db);

        Flight::render('admin/journal', [
            'journaux' => $journaux,
            'actions' => $actions,
            'utilisateurs' => $utilisateurs,
            'filtres' => $filtres,
            'page' => $page,
            'nbPages' => $nbPages,
            'total' => $total,
        ]);
    }

    public static function changerRole(string $id): void
    {
        csrfVerifier($_POST['csrf'] ?? null);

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

        $utilisateur = UtilisateurService::trouver((int) $id);
        if ($utilisateur === null) {
            Flight::notFound();
            return;
        }

        if ($utilisateur->role === 'admin' && $role !== 'admin' && UtilisateurService::compterAdmins() <= 1) {
            flash('erreur', 'Impossible de retirer le rôle du dernier administrateur.');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        UtilisateurService::changerRole((int) $id, $role);
        flash('succes', 'Rôle modifié. Le changement sera effectif à la prochaine connexion de la personne.');
        Flight::redirect('/admin/utilisateurs');
    }
}

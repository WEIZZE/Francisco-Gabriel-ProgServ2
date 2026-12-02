<?php

namespace FootX;

class PronosticManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    /**
     * Ajoute un pronostic.
     */
    public function addPronostic(
        string $prediction,
        ?int $scoreDomicile,
        ?int $scoreExterieur,
        int $idUtilisateur,
        int $idMatch
    ): void {

        $sql = "
            INSERT INTO pronostic
            (
                prediction,
                score_prediction_domicile,
                score_prediction_exterieur,
                points_a_gagner,
                points_obtenus,
                id_statut_pronostic,
                id_utilisateur,
                id_match
            )
            VALUES
            (
                :prediction,
                :scoreDomicile,
                :scoreExterieur,
                0,
                0,
                1,
                :idUtilisateur,
                :idMatch
            )
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':prediction',
            $prediction
        );

        $stmt->bindValue(
            ':scoreDomicile',
            $scoreDomicile
        );

        $stmt->bindValue(
            ':scoreExterieur',
            $scoreExterieur
        );

        $stmt->bindValue(
            ':idUtilisateur',
            $idUtilisateur
        );

        $stmt->bindValue(
            ':idMatch',
            $idMatch
        );

        $stmt->execute();
    }

    /**
     * Retourne le pronostic d'un utilisateur
     * pour un match donné.
     */
    public function getPronostic(
        int $idUtilisateur,
        int $idMatch
    ): ?Pronostic {

        $sql = "
            SELECT *
            FROM pronostic
            WHERE id_utilisateur = :idUtilisateur
            AND id_match = :idMatch
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':idUtilisateur',
            $idUtilisateur
        );

        $stmt->bindValue(
            ':idMatch',
            $idMatch
        );

        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Pronostic(
            (int)$ligne['id'],
            $ligne['prediction'],
            $ligne['score_prediction_domicile'],
            $ligne['score_prediction_exterieur'],
            (int)$ligne['points_a_gagner'],
            (int)$ligne['id_statut_pronostic'],
            (int)$ligne['id_utilisateur'],
            (int)$ligne['id_match']
        );
    }

    /**
     * Retourne tous les pronostics
     * d'un utilisateur.
     */
    public function getPronosticsUtilisateur(
        int $idUtilisateur
    ): array {

        $sql = "
            SELECT *
            FROM pronostic
            WHERE id_utilisateur = :idUtilisateur
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':idUtilisateur',
            $idUtilisateur
        );

        $stmt->execute();

        $pronostics = [];

        while ($ligne = $stmt->fetch()) {

            $pronostics[] = new Pronostic(
                (int)$ligne['id'],
                $ligne['prediction'],
                $ligne['score_prediction_domicile'],
                $ligne['score_prediction_exterieur'],
                (int)$ligne['points_a_gagner'],
                (int)$ligne['id_statut_pronostic'],
                (int)$ligne['id_utilisateur'],
                (int)$ligne['id_match']
            );
        }

        return $pronostics;
    }

    /**
     * Modifier un pronostic existant.
     */
    public function modifierPronostic(
        string $prediction,
        ?int $scoreDomicile,
        ?int $scoreExterieur,
        int $idUtilisateur,
        int $idMatch
    ): void {

        $sql = "
            UPDATE pronostic
            SET
                prediction = :prediction,
                score_prediction_domicile = :scoreDomicile,
                score_prediction_exterieur = :scoreExterieur
            WHERE id_utilisateur = :idUtilisateur
            AND id_match = :idMatch
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':prediction',
            $prediction
        );

        $stmt->bindValue(
            ':scoreDomicile',
            $scoreDomicile
        );

        $stmt->bindValue(
            ':scoreExterieur',
            $scoreExterieur
        );

        $stmt->bindValue(
            ':idUtilisateur',
            $idUtilisateur
        );

        $stmt->bindValue(
            ':idMatch',
            $idMatch
        );

        $stmt->execute();
    }
}

<?php

namespace FootX;

use DateTime;

class MatchsManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    /**
     * Récupère tous les matchs.
     */
    public function getMatchs(): array {
        $sql = "
            SELECT *
            FROM matchs
            ORDER BY date, heure_debut
        ";

        $stmt = $this->database
            ->getPdo()
            ->query($sql);

        $matchs = [];

        while ($ligne = $stmt->fetch()) {

            $matchs[] = new Matchs(
                (int)$ligne['id'],
                new DateTime($ligne['date']),
                new DateTime($ligne['heure_debut']),
                new DateTime($ligne['heure_fin']),
                $ligne['score_domicile'],
                $ligne['score_exterieur'],
                (int)$ligne['id_statut_match'],
                (int)$ligne['id_competition'],
                (int)$ligne['id_equipe_d'],
                (int)$ligne['id_equipe_e']
            );
        }

        return $matchs;
    }

    /**
     * Récupère un match par son id.
     */
    public function getMatchParId(
        int $id
    ): ?Matchs {

        $sql = "
            SELECT *
            FROM matchs
            WHERE id = :id
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':id',
            $id
        );

        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Matchs(
            (int)$ligne['id'],
            new DateTime($ligne['date']),
            new DateTime($ligne['heure_debut']),
            new DateTime($ligne['heure_fin']),
            $ligne['score_domicile'],
            $ligne['score_exterieur'],
            (int)$ligne['id_statut_match'],
            (int)$ligne['id_competition'],
            (int)$ligne['id_equipe_d'],
            (int)$ligne['id_equipe_e']
        );
    }

    /**
     * Récupère les matchs du jour.
     */
    public function getMatchsDuJour(): array {
        $sql = "
            SELECT *
            FROM matchs
            WHERE date = CURDATE()
            ORDER BY heure_debut
        ";

        $stmt = $this->database
            ->getPdo()
            ->query($sql);

        $matchs = [];

        while ($ligne = $stmt->fetch()) {

            $matchs[] = new Matchs(
                (int)$ligne['id'],
                new DateTime($ligne['date']),
                new DateTime($ligne['heure_debut']),
                new DateTime($ligne['heure_fin']),
                $ligne['score_domicile'],
                $ligne['score_exterieur'],
                (int)$ligne['id_statut_match'],
                (int)$ligne['id_competition'],
                (int)$ligne['id_equipe_d'],
                (int)$ligne['id_equipe_e']
            );
        }

        return $matchs;
    }

    /**
     * Récupère les matchs d'une compétition.
     */
    public function getMatchsParCompetition(
        int $idCompetition
    ): array {

        $sql = "
            SELECT *
            FROM matchs
            WHERE id_competition = :idCompetition
            ORDER BY date, heure_debut
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':idCompetition',
            $idCompetition
        );

        $stmt->execute();

        $matchs = [];

        while ($ligne = $stmt->fetch()) {

            $matchs[] = new Matchs(
                (int)$ligne['id'],
                new DateTime($ligne['date']),
                new DateTime($ligne['heure_debut']),
                new DateTime($ligne['heure_fin']),
                $ligne['score_domicile'],
                $ligne['score_exterieur'],
                (int)$ligne['id_statut_match'],
                (int)$ligne['id_competition'],
                (int)$ligne['id_equipe_d'],
                (int)$ligne['id_equipe_e']
            );
        }

        return $matchs;
    }

    public function getMatchsPronosticsDuJour(
        string $debutJourUTC,
        string $finJourUTC
    ): array {

        $sql = "
        SELECT
            m.id,
            m.id_competition,
            m.date,
            m.heure_debut,
            d.nom AS domicile,
            d.logo AS logo_domicile,
            e.nom AS exterieur,
            e.logo AS logo_exterieur
        FROM matchs AS m
        JOIN equipes AS d
            ON d.id = m.id_equipe_d
        JOIN equipes AS e
            ON e.id = m.id_equipe_e
        JOIN statut_match AS s
            ON s.id = m.id_statut_match
        WHERE m.id_competition IN (
            2001,
            2021,
            2014
        )
        AND s.libelle = 'a venir'
        AND TIMESTAMP(
            m.date,
            m.heure_debut
        ) >= :debut
        AND TIMESTAMP(
            m.date,
            m.heure_debut
        ) < :fin
        AND TIMESTAMP(
            m.date,
            m.heure_debut
        ) > DATE_ADD(
            UTC_TIMESTAMP(),
            INTERVAL 5 MINUTE
        )
        ORDER BY
            m.date,
            m.heure_debut,
            m.id
    ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':debut',
            $debutJourUTC
        );

        $stmt->bindValue(
            ':fin',
            $finJourUTC
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }
}

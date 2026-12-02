<?php

namespace FootX;

use DateTime;

class MatchsManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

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
}

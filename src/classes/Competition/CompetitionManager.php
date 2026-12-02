<?php

namespace FootX;

use DateTime;

class CompetitionManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    /**
     * Retourne toutes les compétitions.
     */
    public function getCompetitions(): array {
        $sql = "
            SELECT *
            FROM competition
            ORDER BY nom
        ";

        $stmt = $this->database
            ->getPdo()
            ->query($sql);

        $competitions = [];

        while ($ligne = $stmt->fetch()) {

            $competitions[] = new Competition(
                (int)$ligne['id'],
                $ligne['nom'],
                $ligne['logo'],
                (int)$ligne['annee'],
                new DateTime($ligne['date_de_debut']),
                new DateTime($ligne['date_de_fin'])
            );
        }

        return $competitions;
    }

    /**
     * Retourne une compétition selon son id.
     */
    public function getCompetitionParId(
        int $id
    ): ?Competition {

        $sql = "
            SELECT *
            FROM competition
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

        return new Competition(
            (int)$ligne['id'],
            $ligne['nom'],
            $ligne['logo'],
            (int)$ligne['annee'],
            new DateTime($ligne['date_de_debut']),
            new DateTime($ligne['date_de_fin'])
        );
    }

    /**
     * Retourne une compétition selon son nom.
     */
    public function getCompetitionParNom(
        string $nom
    ): ?Competition {

        $sql = "
            SELECT *
            FROM competition
            WHERE nom = :nom
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':nom',
            $nom
        );

        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Competition(
            (int)$ligne['id'],
            $ligne['nom'],
            $ligne['logo'],
            (int)$ligne['annee'],
            new DateTime($ligne['date_de_debut']),
            new DateTime($ligne['date_de_fin'])
        );
    }
}

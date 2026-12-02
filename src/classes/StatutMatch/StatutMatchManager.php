<?php

namespace FootX;

class StatutMatchManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getStatutsMatch(): array {
        $sql = "
            SELECT *
            FROM statut_match
            ORDER BY id
        ";

        $stmt = $this->database
            ->getPdo()
            ->query($sql);

        $statuts = [];

        while ($ligne = $stmt->fetch()) {

            $statuts[] = new StatutMatch(
                (int)$ligne['id'],
                $ligne['libelle']
            );
        }

        return $statuts;
    }

    public function getStatutParId(
        int $id
    ): ?StatutMatch {

        $sql = "
            SELECT *
            FROM statut_match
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

        return new StatutMatch(
            (int)$ligne['id'],
            $ligne['libelle']
        );
    }

    public function getStatutParLibelle(
        string $libelle
    ): ?StatutMatch {

        $sql = "
            SELECT *
            FROM statut_match
            WHERE libelle = :libelle
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':libelle',
            $libelle
        );

        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return new StatutMatch(
            (int)$ligne['id'],
            $ligne['libelle']
        );
        
    }
}

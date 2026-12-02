<?php

namespace FootX;

class StatutPronosticManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getStatutsPronostic(): array {
        $sql = "
            SELECT *
            FROM statut_pronostic
            ORDER BY id
        ";

        $stmt = $this->database
            ->getPdo()
            ->query($sql);

        $statuts = [];

        while ($ligne = $stmt->fetch()) {

            $statuts[] = new StatutPronostic(
                (int)$ligne['id'],
                $ligne['libelle']
            );
        }

        return $statuts;
    }

    public function getStatutParId(
        int $id
    ): ?StatutPronostic {

        $sql = "
            SELECT *
            FROM statut_pronostic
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

        return new StatutPronostic(
            (int)$ligne['id'],
            $ligne['libelle']
        );
    }

    public function getStatutParLibelle(
        string $libelle
    ): ?StatutPronostic {

        $sql = "
            SELECT *
            FROM statut_pronostic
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

        return new StatutPronostic(
            (int)$ligne['id'],
            $ligne['libelle']
        );
    }
}

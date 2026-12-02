<?php

namespace FootX;

class EquipeManager {
    private Database $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getEquipes(): array {
        $sql = "
            SELECT *
            FROM equipes
            ORDER BY nom
        ";

        $stmt = $this->database
            ->getPdo()
            ->query($sql);

        $equipes = [];

        while ($ligne = $stmt->fetch()) {

            $equipes[] = new Equipe(
                (int)$ligne['id'],
                $ligne['nom'],
                $ligne['logo']
            );
        }

        return $equipes;
    }

    public function choisirEquipe(
        int $idUtilisateur,
        int $idEquipe
    ): void {

        $sql = "
            UPDATE utilisateur
            SET id_equipe = :idEquipe
            WHERE id = :idUtilisateur
        ";

        $stmt = $this->database
            ->getPdo()
            ->prepare($sql);

        $stmt->bindValue(
            ':idEquipe',
            $idEquipe
        );

        $stmt->bindValue(
            ':idUtilisateur',
            $idUtilisateur
        );

        $stmt->execute();
    }
}

<?php
declare(strict_types=1);

namespace Bungalows\model;

use PDO;

final class Bungalow
{
    public function __construct(private PDO $db) {
        $this->db = $db;
    }


    public function getNomById(int $id): ?string
    {
        $stmt = $this->db->prepare(
            'SELECT nom FROM bungalow WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
        $result = $stmt->fetchColumn();

        return $result !== false ? (string) $result : null;
    }

    
    public function getAllNom(): array
    {
        $stmt = $this->db->query(
            'SELECT nom FROM bungalow ORDER BY nom'
        );

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    
    public function getCapaciteById(int $id): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT capacite FROM bungalow WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
        $result = $stmt->fetchColumn();

        return $result !== false ? (int) $result : null;
    }

    public function getCapaciteByNom(string $nom): ?int
{
    $stmt = $this->db->prepare(
        'SELECT capacite FROM bungalow WHERE nom = :nom'
    );

    $stmt->execute(['nom' => $nom]);

    $result = $stmt->fetchColumn();

    return $result !== false ? (int) $result : null;
}

   
    public function getPrixDeBaseByID(int $id): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT prix_base FROM bungalow WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
        $result = $stmt->fetchColumn();

        return $result !== false ? (int) $result : null;
    }
}

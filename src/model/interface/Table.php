<?php
declare(strict_types=1);

namespace Bungalows\model\interface;

use Flight;
use InvalidArgumentException;
use PDO;
use RuntimeException;

/**
 * Accès générique à une table.
 * Une seule méthode sert tous les attributs au lieu d'un getter par colonne.
 * Les classes filles déclarent seulement le nom de la table et ses colonnes.
 */
abstract class Table
{
    protected string $table;
    /** @var list<string> Colonnes autorisées : protège la requête et documente le schéma. */
    protected array $colonnes;

    protected PDO $db;

    /** La base vient du conteneur Flight, ou est passée explicitement (pratique pour les tests). */
    public function __construct(?PDO $db = null)
    {
        $db ??= Flight::get('db');
        if (!$db instanceof PDO) {
            throw new RuntimeException('Appelez Modeles::enregistrer() ou passez un PDO au constructeur.');
        }
        $this->db = $db;
    }

    /** Toutes les colonnes d'une ligne, ou null si elle n'existe pas. */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

        return $ligne !== false ? $ligne : null;
    }

    /** Toutes les lignes, avec toutes leurs colonnes. */
    public function getAll(): array
    {
        return $this->db
            ->query("SELECT * FROM {$this->table} ORDER BY id")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Une seule colonne d'une ligne : getAttribut(3, 'net').
     * Retourne null si la ligne n'existe pas ou si la valeur est SQL NULL.
     */
    public function getAttribut(int $id, string $attribut): mixed
    {
        $this->verifierColonne($attribut);

        $stmt = $this->db->prepare("SELECT {$attribut} FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $valeur = $stmt->fetchColumn();

        return $valeur === false ? null : $valeur;
    }

    /** Toutes les lignes dont une colonne vaut $valeur, avec toutes leurs colonnes. */
    public function getAllBy(string $attribut, mixed $valeur): array
    {
        $this->verifierColonne($attribut);

        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$attribut} = :valeur ORDER BY id");
        $stmt->execute(['valeur' => $valeur]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function verifierColonne(string $attribut): void
    {
        if (!in_array($attribut, $this->colonnes, true)) {
            throw new InvalidArgumentException("Colonne inconnue dans {$this->table} : {$attribut}");
        }
    }
}

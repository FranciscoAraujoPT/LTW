<?php
declare(strict_types=1);

class Category
{
    public int $id;
    public string $name;

    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->query('SELECT id, name FROM categories ORDER BY name ASC');
        $categories = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = new Category((int) $row['id'], $row['name']);
        }
        return $categories;
    }

    public static function getById(PDO $db, int $id): ?Category
    {
        $stmt = $db->prepare('SELECT id, name FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new Category((int) $row['id'], $row['name']);
        }
        return null;
    }

    public static function existsName(PDO $db, string $name, ?int $excludeId = null): bool
    {
        $query = 'SELECT 1 FROM categories WHERE LOWER(name) = LOWER(?)';
        $params = [$name];
        if ($excludeId !== null) {
            $query .= ' AND id != ?';
            $params[] = $excludeId;
        }
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn() !== false;
    }

    public static function add(PDO $db, string $name): bool
    {
        if (self::existsName($db, $name)) {
            return false;
        }
        $stmt = $db->prepare('INSERT INTO categories (name) VALUES (?)');
        return $stmt->execute([$name]);
    }

    public static function update(PDO $db, int $id, string $newName): bool
    {
        if (self::existsName($db, $newName, $id)) {
            return false;
        }
        $stmt = $db->prepare('UPDATE categories SET name = ? WHERE id = ?');
        return $stmt->execute([$newName, $id]);
    }

    public static function delete(PDO $db, int $id): bool
    {
        $stmt = $db->prepare('DELETE FROM service_categories WHERE category_id = ?');
        $stmt->execute([$id]);

        $stmt = $db->prepare('DELETE FROM categories WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
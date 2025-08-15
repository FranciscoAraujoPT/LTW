<?php
declare(strict_types=1);

class Service
{
    public int $id;
    public string $title;
    public DateTime $published;
    public array $categories;
    public int $user_id;
    public string $image;
    public float $price;
    public string $introduction;
    public string $fulltext;

    public function __construct(
        int $id,
        string $title,
        DateTime $published,
        array $categories,
        int $user_id,
        string $image,
        float $price,
        string $introduction,
        string $fulltext
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->published = $published;
        $this->categories = $categories;
        $this->user_id = $user_id;
        $this->image = $image;
        $this->price = $price;
        $this->introduction = $introduction;
        $this->fulltext = $fulltext;
    }


    public static function fetchCategories(PDO $db, int $serviceId): array
    {
        $stmt = $db->prepare('
            SELECT categories.name
            FROM categories
            INNER JOIN service_categories ON categories.id = service_categories.category_id
            WHERE service_categories.service_id = ?
        ');
        $stmt->execute([$serviceId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }


    public static function getServices(PDO $db, int $count = 0): array
    {
        $query = 'SELECT id, title, published, user_id, image, price, introduction, fulltext FROM services';
        if ($count > 0) {
            $query .= ' LIMIT :count';
        }
        $stmt = $db->prepare($query);
        if ($count > 0) {
            $stmt->bindValue(':count', $count, PDO::PARAM_INT);
        }
        $stmt->execute();

        $services = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories = self::fetchCategories($db, (int) $row['id']);
            $services[] = new self(
                (int) $row['id'],
                $row['title'],
                new DateTime($row['published']),
                $categories,
                (int) $row['user_id'],
                $row['image'],
                (float) $row['price'],
                $row['introduction'],
                $row['fulltext']
            );
        }

        return $services;
    }


    public static function getService(PDO $db, int $id): ?self
    {
        $stmt = $db->prepare('
            SELECT id, title, published, user_id, image, price, introduction, fulltext
            FROM services
            WHERE id = ?
        ');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $categories = self::fetchCategories($db, (int) $row['id']);
            return new self(
                (int) $row['id'],
                $row['title'],
                new DateTime($row['published']),
                $categories,
                (int) $row['user_id'],
                $row['image'],
                (float) $row['price'],
                $row['introduction'],
                $row['fulltext']
            );
        }

        return null;
    }


    public static function getServicesByUserId(PDO $db, int $userId): array
    {
        $stmt = $db->prepare('
            SELECT id, title, published, user_id, image, price, introduction, fulltext
            FROM services
            WHERE user_id = ?
        ');
        $stmt->execute([$userId]);

        $services = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories = self::fetchCategories($db, (int) $row['id']);
            $services[] = new self(
                (int) $row['id'],
                $row['title'],
                new DateTime($row['published']),
                $categories,
                (int) $row['user_id'],
                $row['image'],
                (float) $row['price'],
                $row['introduction'],
                $row['fulltext']
            );
        }

        return $services;
    }

    // Função para contar resultados de pesquisa (agora com a lógica de busca "começa com")
    public static function countSearchServices(PDO $db, string $search, string $category): int
    {
        $query = '
        SELECT COUNT(DISTINCT services.id)
        FROM services
        LEFT JOIN service_categories ON services.id = service_categories.service_id
        LEFT JOIN categories ON service_categories.category_id = categories.id
        WHERE 1=1
        ';
        $params = [];

        if (!empty($search)) {
            $query .= ' AND services.title LIKE :search';
            $params[':search'] = $search . '%'; // CORRIGIDO AQUI: busca "começa com"
        }

        if (!empty($category)) {
            $query .= ' AND categories.name = :category';
            $params[':category'] = $category;
        }

        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }


    // Função unificada para buscar serviços (com ou sem paginação e com a lógica de busca "começa com")
    public static function searchServices(PDO $db, string $search, string $category, string $order, int $limit = 0, int $offset = 0): array
    {
        $query = '
            SELECT DISTINCT services.id, services.title, services.published, services.user_id, services.image, services.price, services.introduction, services.fulltext
            FROM services
            LEFT JOIN service_categories ON services.id = service_categories.service_id
            LEFT JOIN categories ON service_categories.category_id = categories.id
            WHERE 1=1
        ';
        $params = [];

        if (!empty($search)) {
            $query .= ' AND services.title LIKE :search';
            $params[':search'] = $search . '%'; // CORRIGIDO AQUI: busca "começa com"
        }

        if (!empty($category)) {
            $query .= ' AND categories.name = :category';
            $params[':category'] = $category;
        }

        switch ($order) {
            case 'oldest':
                $query .= ' ORDER BY services.published ASC';
                break;
            case 'title':
                $query .= ' ORDER BY services.title ASC';
                break;
            case 'newest':
            default:
                $query .= ' ORDER BY services.published DESC';
                break;
        }

        if ($limit > 0) { // Aplica LIMIT e OFFSET se forem fornecidos
            $query .= ' LIMIT :limit OFFSET :offset';
            $params[':limit'] = $limit;
            $params[':offset'] = $offset;
        }

        $stmt = $db->prepare($query);

        foreach ($params as $key => $value) {
            $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $value, $paramType);
        }

        $stmt->execute();

        $services = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories = self::fetchCategories($db, (int) $row['id']);
            $services[] = new self(
                (int) $row['id'],
                $row['title'],
                new DateTime($row['published']),
                $categories,
                (int) $row['user_id'],
                $row['image'],
                (float) $row['price'],
                $row['introduction'],
                $row['fulltext']
            );
        }

        return $services;
    }


    public static function getServiceCategories(PDO $db, int $serviceId): array
    {
        $stmt = $db->prepare('SELECT category_id FROM service_categories WHERE service_id = ?');
        $stmt->execute([$serviceId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getAllCategories(PDO $db): array
    {
        $stmt = $db->query('SELECT name FROM categories ORDER BY name ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }


    public static function getServicesPaginated(PDO $db, int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $db->prepare('
        SELECT id, title, published, user_id, image, price, introduction, fulltext
        FROM services
        ORDER BY published DESC
        LIMIT :limit OFFSET :offset
        ');

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        $services = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $categories = self::fetchCategories($db, (int) $row['id']);
            $services[] = new self(
                (int) $row['id'],
                $row['title'],
                new DateTime($row['published']),
                $categories,
                (int) $row['user_id'],
                $row['image'],
                (float) $row['price'],
                $row['introduction'],
                $row['fulltext']
            );
        }

        return $services;
    }

    public static function getTotalServicesCount(PDO $db): int
    {
        $stmt = $db->query('SELECT COUNT(*) FROM services');
        return (int) $stmt->fetchColumn();
    }

}
?>
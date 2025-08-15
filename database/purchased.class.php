<?php
declare(strict_types=1);

class Purchased
{
    public int $id;
    public int $user_id;
    public int $service_id;
    public DateTime $purchased_at;
    public bool $delivered;

    public function __construct(
        int $id,
        int $user_id,
        int $service_id,
        DateTime $purchased_at,
        bool $delivered
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->service_id = $service_id;
        $this->purchased_at = $purchased_at;
        $this->delivered = $delivered;
    }

    /**
     * Create a new purchase record in the database
     */
    public static function create(PDO $db, int $userId, int $serviceId): Purchased
    {
        $stmt = $db->prepare('
            INSERT INTO purchases (user_id, service_id)
            VALUES (:user_id, :service_id)
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':service_id', $serviceId, PDO::PARAM_INT);
        $stmt->execute();

        $id = (int) $db->lastInsertId();

        return self::getById($db, $id);
    }

    /**
     * Get a purchase record by ID
     */
    public static function getById(PDO $db, int $id): ?Purchased
    {
        $stmt = $db->prepare('
            SELECT * FROM purchases WHERE id = :id
        ');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Purchased(
                (int) $row['id'],
                (int) $row['user_id'],
                (int) $row['service_id'],
                new DateTime($row['purchased_at']),
                (bool) $row['delivered']
            );
        }

        return null;
    }

    /**
     * Get all purchases for a user
     */
    public static function getByUser(PDO $db, int $userId): array
    {
        $stmt = $db->prepare('
            SELECT * FROM purchases WHERE user_id = :user_id ORDER BY purchased_at DESC
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $results = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[] = new Purchased(
                (int) $row['id'],
                (int) $row['user_id'],
                (int) $row['service_id'],
                new DateTime($row['purchased_at']),
                (bool) $row['delivered']
            );
        }

        return $results;
    }

    /**
     * Mark a purchase as delivered
     */
    public function markDelivered(PDO $db): void
    {
        $stmt = $db->prepare('UPDATE purchases SET delivered = 1 WHERE id = :id');
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        $stmt->execute();
        $this->delivered = true;
    }

    public static function getBySellerId(PDO $db, int $sellerId): array
    {
        $stmt = $db->prepare('
            SELECT p.*, s.title, s.image, s.price, s.introduction, s.fulltext, s.published, s.user_id AS seller_user_id, u.name AS buyer_name
            FROM purchases p
            JOIN services s ON p.service_id = s.id
            JOIN users u ON p.user_id = u.id
            WHERE s.user_id = :seller_id
            ORDER BY p.purchased_at DESC
        ');

        $stmt->bindValue(':seller_id', $sellerId, PDO::PARAM_INT);
        $stmt->execute();

        $sales = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Fetch categories for the service
            $categories = Service::fetchCategories($db, (int) $row['service_id']);

            $service = new Service(
                (int) $row['service_id'],
                $row['title'],
                new DateTime($row['published']),
                $categories,
                (int) $row['seller_user_id'],
                $row['image'],
                (float) $row['price'],
                $row['introduction'],
                $row['fulltext']
            );

            $sales[] = [
                'purchase' => new Purchased(
                    (int) $row['id'],
                    (int) $row['user_id'],
                    (int) $row['service_id'],
                    new DateTime($row['purchased_at']),
                    (bool) $row['delivered']
                ),
                'service' => $service,
                'buyer_name' => $row['buyer_name']
            ];
        }

        return $sales;
    }
}
?>
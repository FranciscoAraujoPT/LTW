<?php
declare(strict_types=1);

class Comment
{
    public int $id;
    public int $serviceId;
    public int $user_id;
    public DateTime $published;
    public string $text;
    public int $rating; 

    public function __construct(int $id, int $serviceId, int $user_id, DateTime $published, string $text, int $rating) // Adicionar $rating
    {
        $this->id = $id;
        $this->serviceId = $serviceId;
        $this->user_id = $user_id;
        $this->published = $published;
        $this->text = $text;
        $this->rating = $rating; 
    }

    static function getCommentsByService(PDO $db, int $serviceId): array
    {
       
        $stmt = $db->prepare('SELECT id, service_id, user_id, published, text, rating FROM comments WHERE service_id = ? ORDER BY published DESC');
        $stmt->execute([$serviceId]);

        $comments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $comments[] = new Comment(
                (int) $row['id'],
                (int) $row['service_id'],
                (int) $row['user_id'],
                new DateTime($row['published']),
                $row['text'],
                (int) $row['rating'] 
            );
        }

        return $comments;
    }

    function save(PDO $db): void
    {
        if ($this->id > 0) {
            
            $stmt = $db->prepare('UPDATE comments SET text = ?, rating = ? WHERE id = ?');
            $stmt->execute([$this->text, $this->rating, $this->id]);
        } else {
            
            $stmt = $db->prepare('INSERT INTO comments (service_id, user_id, published, text, rating) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                $this->serviceId,
                $this->user_id,
                $this->published->format('Y-m-d H:i:s'),
                $this->text,
                $this->rating 
            ]);
            $this->id = (int) $db->lastInsertId();
        }
    }

    static function getComment(PDO $db, int $id): ?Comment
    {
        
        $stmt = $db->prepare('SELECT id, service_id, user_id, published, text, rating FROM comments WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Comment(
                (int) $row['id'],
                (int) $row['service_id'],
                (int) $row['user_id'],
                new DateTime($row['published']),
                $row['text'],
                (int) $row['rating'] 
            );
        }
        return null;
    }

    
    static function getAverageRating(PDO $db, int $serviceId): float
    {
        $stmt = $db->prepare('SELECT AVG(rating) AS average_rating FROM comments WHERE service_id = ?');
        $stmt->execute([$serviceId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return round((float)($result['average_rating'] ?? 0.0), 1); 
    }
}
?>
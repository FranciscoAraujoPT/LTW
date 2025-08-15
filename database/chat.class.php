<?php
declare(strict_types=1);

class Chat
{
    public int $sender_id;
    public int $receiver_id;
    public string $content;
    public string $sent_at;

    public function __construct(int $sender_id, int $receiver_id, string $content, string $sent_at)
    {
        $this->sender_id = $sender_id;
        $this->receiver_id = $receiver_id;
        $this->content = $content;
        $this->sent_at = $sent_at;
    }

    static function getChatId(PDO $db, int $user1, int $user2): ?string
    {
        $stmt = $db->prepare('
            SELECT chat_id FROM chats
            WHERE (user1_id = ? AND user2_id = ?)
               OR (user1_id = ? AND user2_id = ?)
            LIMIT 1
        ');
        $stmt->execute([$user1, $user2, $user2, $user1]);

        $chat = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($chat) {
            return $chat['chat_id'];
        }

        return null;
    }

    static function getChatMessages(PDO $db, string $chatId): array
    {
        $stmt = $db->prepare('
            SELECT * FROM messages
            WHERE chat_id = ?
            ORDER BY sent_at ASC
        ');
        $stmt->execute([$chatId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static function sendMessage(PDO $db, int $senderId, int $receiverId, string $content, string $chatId): void
    {
        $stmt = $db->prepare('
            INSERT INTO messages (chat_id, sender_id, receiver_id, content, sent_at)
            VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
        ');
        $stmt->execute([$chatId, $senderId, $receiverId, $content]);
    }

    static function createChat(PDO $db, int $senderId, int $receiverId): string
    {
        $chatId = md5(min($senderId, $receiverId) . '-' . max($senderId, $receiverId));

        $stmt = $db->prepare('SELECT 1 FROM chats WHERE chat_id = ?');
        $stmt->execute([$chatId]);
        $exists = $stmt->fetchColumn();

        if (!$exists) {
            $stmt = $db->prepare('INSERT INTO chats (chat_id, user1_id, user2_id) VALUES (?, ?, ?)');
            $stmt->execute([$chatId, $senderId, $receiverId]);
        }

        return $chatId;
    }

    static function getUserChats(PDO $db, int $userId): array
    {
        $stmt = $db->prepare('
            SELECT 
                c.chat_id, 
                c.user1_id, 
                c.user2_id, 
                u1.username AS user1_username, 
                u2.username AS user2_username,
                u1.avatar AS user1_avatar,
                u2.avatar AS user2_avatar
            FROM chats c
            LEFT JOIN users u1 ON c.user1_id = u1.id
            LEFT JOIN users u2 ON c.user2_id = u2.id
            WHERE c.user1_id = :userId OR c.user2_id = :userId
        ');

        $stmt->bindValue(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    static function getNewChatMessages(PDO $db, string $chatId, int $lastMessageId): array
    {
        $stmt = $db->prepare(
            'SELECT * FROM messages WHERE chat_id = ? AND id > ? ORDER BY sent_at ASC'
        );
        $stmt->execute([$chatId, $lastMessageId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
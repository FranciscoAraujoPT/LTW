<?php
declare(strict_types=1);

class User
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $password;
    public string $avatar;
    public int $is_admin;

    public function __construct(int $id, string $name, string $username, string $email, string $password, string $avatar, int $is_admin)
    {
        $this->id = $id;
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->avatar = $avatar;
        $this->is_admin = $is_admin;
    }

    public function signup(PDO $db): void
    {
        $stmt = $db->prepare('
            INSERT INTO users (name, username, email, password, avatar, is_admin)
            VALUES (?, ?, ?, ?, ?, ?)
        ');

        $stmt->execute([
            $this->name,
            $this->username,
            strtolower($this->email),
            $this->password,
            $this->avatar,
            $this->is_admin
        ]);

        $this->id = (int) $db->lastInsertId();
    }

    public static function getUserByEmail(PDO $db, string $email): ?User
    {
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$userData) {
            return null;
        }

        return new User(
            (int) $userData['id'],
            $userData['name'],
            $userData['username'],
            $userData['email'],
            $userData['password'],
            $userData['avatar'],
            (int) $userData['is_admin']
        );
    }

    public static function existsEmail(PDO $db, string $email): bool
    {
        $stmt = $db->prepare('SELECT 1 FROM users WHERE lower(email) = ?');
        $stmt->execute([strtolower($email)]);
        return $stmt->fetchColumn() !== false;
    }

    public static function getUser(PDO $db, int $id): ?User
    {
        $stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return null;
        }

        return new User(
            (int) $user['id'],
            $user['name'],
            $user['username'],
            $user['email'],
            $user['password'],
            $user['avatar'],
            (int) $user['is_admin']
        );
    }

    public static function searchUsers(PDO $db, string $search = ''): array
    {
        if (!empty($search)) {
            $stmt = $db->prepare("SELECT * FROM users WHERE name LIKE ? OR username LIKE ? ORDER BY name ASC");
            // AQUI É A MUDANÇA: REMOVA O '%' DO INÍCIO
            $stmt->execute([$search . '%', $search . '%']);
        } else {
            $stmt = $db->query("SELECT * FROM users ORDER BY name ASC");
        }

        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $userObjects = [];

        foreach ($users as $user) {
            $userObjects[] = new User(
                (int) $user['id'],
                $user['name'],
                $user['username'],
                $user['email'],
                $user['password'],
                $user['avatar'],
                (int) $user['is_admin']
            );
        }

        return $userObjects;
    }


    public static function updateUser(PDO $db, int $id, string $name, string $username, string $email): void
    {
        $stmt = $db->prepare('UPDATE users SET name = ?, username = ?, email = ? WHERE id = ?');
        $stmt->execute([$name, $username, $email, $id]);
    }

    public static function updateUserWithPassword(PDO $db, int $id, string $name, string $username, string $email, string $password): void
    {
        $stmt = $db->prepare('UPDATE users SET name = ?, username = ?, email = ?, password = ? WHERE id = ?');
        $stmt->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function getUsersPage(PDO $db, int $limit, int $offset): array
    {
        $stmt = $db->prepare("SELECT * FROM users ORDER BY name ASC LIMIT ? OFFSET ?");
        $stmt->execute([$limit, $offset]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $userObjects = [];
        foreach ($users as $user) {
            $userObjects[] = new User(
                (int) $user['id'],
                $user['name'],
                $user['username'],
                $user['email'],
                $user['password'],
                $user['avatar'],
                (int) $user['is_admin']
            );
        }
        return $userObjects;
    }

    public static function countUsers(PDO $db): int
    {
        $stmt = $db->query("SELECT COUNT(*) FROM users");
        return (int) $stmt->fetchColumn();
    }

    // Counts users where name or username contains $search
    public static function countUsersBySearch(PDO $db, string $search): int
    {
        $searchTerm = '%' . $search . '%';
        $stmt = $db->prepare('SELECT COUNT(*) FROM users WHERE name LIKE ? OR username LIKE ?');
        $stmt->execute([$searchTerm, $searchTerm]);
        return (int) $stmt->fetchColumn();
    }

    // Gets a page of users where name or username contains $search
    public static function getUsersPageBySearch(PDO $db, int $perPage, int $offset, string $search): array
    {
        $searchTerm = '%' . $search . '%';
        $stmt = $db->prepare('SELECT * FROM users WHERE name LIKE ? OR username LIKE ? ORDER BY name LIMIT ? OFFSET ?');
        $stmt->execute([$searchTerm, $searchTerm, $perPage, $offset]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $userObjects = [];
        foreach ($users as $user) {
            $userObjects[] = new User(
                (int) $user['id'],
                $user['name'],
                $user['username'],
                $user['email'],
                $user['password'],
                $user['avatar'],
                (int) $user['is_admin']
            );
        }
        return $userObjects;
    }
}
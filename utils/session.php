<?php
declare(strict_types=1);

class Session
{
    private array $messages;

    public function __construct()
    {
        session_start();

        $this->messages = isset($_SESSION['messages']) ? $_SESSION['messages'] : array();
        unset($_SESSION['messages']);
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['id']);
    }

    public function logout(): void
    {
        $_SESSION = array(); // limpa todos os dados da sessão
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public function getId(): ?int
    {
        return $_SESSION['id'] ?? null;
    }

    public function getName(): ?string
    {
        return $_SESSION['name'] ?? null;
    }

    public function setId(int $id): void
    {
        $_SESSION['id'] = $id;
    }

    public function setName(string $name): void
    {
        $_SESSION['name'] = $name;
    }

    public function addMessage(string $type, string $text): void
    {
        $_SESSION['messages'][] = ['type' => $type, 'text' => $text];
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function setAvatar(string $avatar): void
    {
        $_SESSION['avatar'] = $avatar;
    }

    public function getAvatarPath(): string
    {
        return $_SESSION['avatar'] ?? '/images/default_user_image.jpg';
    }
    public function isAdmin(): bool
    {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    }
    public function setAdmin(int $is_admin)
    {
        $_SESSION['is_admin'] = $is_admin;
    }

    public function generateCSRFToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function verifyCSRFToken($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
?>
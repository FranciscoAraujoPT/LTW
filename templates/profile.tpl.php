<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
?>

<?php function drawCreators(Session $session)
{ ?>
    <main class="creators-page">
        <h1>Discover Creators</h1>

        <form id="search-form" class="search-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
            <input type="text" name="search" placeholder="Search creators..." id="search-input">
            <button type="submit">Search</button>
        </form>

        <div id="creators-grid" class="creators-grid">
        </div>

        <div id="pagination" class="pagination">
        </div>
    </main>
<?php } ?>

<?php function drawProfile(Session $session, User $user, array $services)
{ ?>
    <main class="profile-container">
        <section class="profile-header">
            <img src="<?= htmlspecialchars($user->avatar) ?>" alt="Profile Picture" class="profile-pic" loading="lazy">
            <h1><?= htmlspecialchars($user->name) ?></h1>
            <p><?= htmlspecialchars($user->email) ?></p>
        </section>

        <section class="user-services">
            <h2><?= htmlspecialchars($user->name) ?>'s Services</h2>
            <div class="cards-grid">
                <?php foreach ($services as $service): ?>
                    <a href="service.php?id=<?= htmlspecialchars((string) $service->id) ?>" class="card">
                        <img src="<?= htmlspecialchars($service->image ?? '../images/default_user_image.jpg') ?>"
                            alt="<?= htmlspecialchars($service->title) ?>" class="card-img" loading="lazy">
                        <h3><?= htmlspecialchars($service->title) ?></h3>
                        <p><?= htmlspecialchars($service->introduction) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php if ($session->getId() == $user->id) { ?>
            <a href="create_service.php" class="create-service-btn" title="Create New Service">+</a>
        <?php } ?>
    </main>
<?php } ?>

<?php function drawEditProfile(Session $session, User $user, string $message)
{
    $backLink = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    ?>
    <div class="edit-profile">
        <h1>Edit Profile</h1>

        <?php if ($message): ?>
            <div class="form-message"><?= htmlspecialchars($message) ?></div>
            <?php if ($message === 'Successfully updated!'): ?>
                <script>
                    setTimeout(() => {
                        window.location.href = 'profile.php?id=<?= $user->id ?>';
                    }, 2000);
                </script>
            <?php endif; ?>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="profile-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">

            <label>
                Name:
                <input type="text" name="name" value="<?= htmlspecialchars($user->name) ?>" required>
            </label>

            <label>
                Username:
                <input type="text" name="username" value="<?= htmlspecialchars($user->username) ?>" required>
            </label>

            <label>
                Email:
                <input type="email" name="email" value="<?= htmlspecialchars($user->email) ?>" required>
            </label>

            <label>
                Password (optional):
                <input type="password" name="password" placeholder="Leave blank to keep current password">
            </label>

            <label>
                Profile picture:
                <input type="file" name="avatar" accept="image/*">
            </label>

            <button type="submit">Save Changes</button>
        </form>

        <p><a href="<?= htmlspecialchars($backLink) ?>" class="back-link">← Go back</a></p>
    </div>
<?php } ?>
<?php function drawAdmin(Session $session, string $message, array $categories, array $users, int $currentPage, int $totalPages)
{ ?>
    <main class="services-page">
        <h1>Admin Dashboard</h1>

        <?php if ($message): ?>
            <p
                class="<?= (str_contains($message, 'User') && str_contains($message, 'promoted')) || (str_contains($message, 'added successfully')) || (str_contains($message, 'updated')) || (str_contains($message, 'deleted successfully')) ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <h2>Promote User to Admin</h2>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
            <input type="number" name="user_id" placeholder="User ID" required>
            <button type="submit" name="make_admin">Promote</button>
        </form>

        <h2>Add New Service Category</h2>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
            <input type="text" name="category" placeholder="Category name" required>
            <button type="submit" name="new_category">Add</button>
        </form>

        <h2>Edit Existing Category</h2>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
            <input type="number" name="category_id" placeholder="Category ID to edit" required>
            <input type="text" name="new_category_name" placeholder="New category name" required>
            <button type="submit" name="edit_category">Edit</button>
        </form>

        <h2>Delete Category</h2>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
            <input type="number" name="delete_category_id" placeholder="Category ID to delete" required>
            <button type="submit" name="delete_category" class="delete-btn">Delete</button>
        </form>

        <h2>All Categories</h2>
        <ul>
            <?php foreach ($categories as $cat): ?>
                <li><?= htmlspecialchars($cat['name']) ?> (ID: <?= $cat['id'] ?>)</li>
            <?php endforeach; ?>
        </ul>

        <h2>Users List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Is Admin?</th>
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= $user['is_admin'] ? 'Yes' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="?page=<?= $currentPage - 1 ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= ($i == $currentPage) ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= $currentPage + 1 ?>">Next</a>
            <?php endif; ?>
        </div>
    </main>
<?php } ?>
<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/comments.class.php');
require_once(__DIR__ . '/../database/service.class.php');
require_once(__DIR__ . '/../database/connection.db.php');


?>

<?php function drawServices()
{ ?>
    <main>
        <div class="service-list" id="service-list"></div>
        <div id="pagination"></div>
    </main>
<?php } ?>

<?php function drawService(PDO $db, Session $session, Service $service, array $comments, int $userId, bool $canComment)
{

    $averageRating = Comment::getAverageRating($db, $service->id);
    ?>
    <main class="service-detail">
        <div class="service-card">
            <img src="<?= htmlspecialchars($service->image ?: 'https://picsum.photos/seed/user1/300/300') ?>"
                alt="<?= htmlspecialchars($service->title) ?>" class="service-image" loading="lazy" />
            <div class="service-group">
                <div class="service-info">
                    <h1><?= htmlspecialchars($service->title) ?></h1>
                    <?php
                    $serviceAuthor = User::getUser($db, $service->user_id);
                    ?>
                    <p><strong>By:</strong>
                        <a href="profile.php?id=<?= htmlspecialchars((string) $service->user_id) ?>" class="author-link">
                            <?= htmlspecialchars($serviceAuthor->name) ?>
                        </a>
                    </p>

                    <p><strong>Published:</strong> <?= htmlspecialchars($service->published->format('Y-m-d')) ?></p>

                    <div class="tags">
                        <?php foreach ($service->categories as $category): ?>
                            <a href="/pages/all_services.php?tag=<?= htmlspecialchars($category) ?>"
                                class="tag"><?= htmlspecialchars($category) ?></a>
                        <?php endforeach; ?>
                    </div>

                    <div class="average-rating">
                        <span>Average Rating:</span>
                        <div class="stars-display" data-rating="<?= $averageRating ?>">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?= ($i <= floor($averageRating)) ? 'filled' : '' ?>">★</span>
                            <?php endfor; ?>
                            <span class="rating-value">(<?= htmlspecialchars(number_format($averageRating, 1)) ?>)</span>
                        </div>
                    </div>

                    <article class="service-description">
                        <?= nl2br(htmlspecialchars($service->fulltext)) ?>
                    </article>
                </div>

                <div class="service-buttons">
                    <?php if ($service->user_id != $userId) { ?>
                        <button class="buy-button" data-name="<?= htmlspecialchars($service->title) ?>"
                            data-price="<?= number_format($service->price, 2, '.', '') ?>">
                            Buy Service for <?= number_format($service->price, 2) ?>€
                        </button>
                        <a href="../actions/start_chat.php?user_id=<?= htmlspecialchars((string) $service->user_id) ?>">
                            <button class="chat-button">Chat with the Creator</button>
                        </a>
                    <?php } else { ?>
                        <a href="../pages/create_service.php?id=<?= htmlspecialchars((string) $service->id) ?>">
                            <button class="edit-button">Edit Service</button>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>

        <section class="comments-section">
            <h2>Comments</h2>

            <?php if (count($comments) > 0): ?>
                <?php foreach ($comments as $comment): ?>
                    <?php
                    $commentUser = User::getUser($db, $comment->user_id);
                    ?>
                    <div class="comment">
                        <p class="comment-author">
                            <?= htmlspecialchars($commentUser->name) ?> said:
                        </p>
                        <div class="comment-stars-display" data-rating="<?= $comment->rating ?>">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?= ($i <= $comment->rating) ? 'filled' : '' ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="comment-text"><?= nl2br(htmlspecialchars($comment->text)) ?></p>
                        <small class="comment-date"><?= htmlspecialchars($comment->published->format('Y-m-d H:i')) ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-comments">No comments yet.</p>
            <?php endif; ?>

            <?php if ($canComment || $userId == $service->user_id): ?>
                <form method="POST" action="../actions/add_comment.php" class="comment-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                    <input type="hidden" name="service_id" value="<?= htmlspecialchars((string) $service->id) ?>">

                    <div class="rating-stars" id="comment-rating-stars">
                        <span class="star" data-value="1">★</span>
                        <span class="star" data-value="2">★</span>
                        <span class="star" data-value="3">★</span>
                        <span class="star" data-value="4">★</span>
                        <span class="star" data-value="5">★</span>
                        <input type="hidden" name="rating" id="rating-input" value="0" required>
                    </div>

                    <textarea name="comment" required placeholder="Leave a comment..." rows="4"></textarea>
                    <button type="submit">Submit Comment</button>
                </form>
            <?php elseif ($userId): ?>
                <p class="comment-note">You need to purchase this service before commenting.</p>
            <?php else: ?>
                <p class="comment-note">You must be logged in to comment.</p>
            <?php endif; ?>
        </section>
    </main>
<?php } ?>


<?php function drawServiceSearch(string $search, string $tagFilter, string $order)
{
    $db = getDatabaseConnection();
    $categories = Service::getAllCategories($db);
    ?>
    <main class="services-page">
        <form method="GET" class="filter-form">
            <input type="text" name="search" placeholder="Search services..." value="<?= htmlspecialchars($search) ?>">
            <select name="tag">
                <option value="">All Categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= htmlspecialchars($category) ?>" <?= $tagFilter == $category ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="order">
                <option value="newest" <?= $order == 'newest' ? 'selected' : '' ?>>Newest First</option>
                <option value="oldest" <?= $order == 'oldest' ? 'selected' : '' ?>>Oldest First</option>
                <option value="title" <?= $order == 'title' ? 'selected' : '' ?>>Alphabetical</option>
            </select>
            <button type="submit">Apply</button>
        </form>
    </main>
<?php } ?>

<?php function drawPurchasedServices(array $purchases)
{ ?>
    <div class="purchased-services">
        <h2>My Purchased Services</h2>
        <?php if (empty($purchases)): ?>
            <p class="no-purchases">No purchases yet.</p>
        <?php else: ?>
            <div class="services-grid">
                <?php foreach ($purchases as $entry):
                    $purchase = $entry['purchase'];
                    $service = $entry['service'];
                    $creator = $entry['creator']; ?>
                    <div class="service-card">
                        <a href="service.php?id=<?= $service->id ?>">
                            <img src="<?= htmlspecialchars($service->image) ?>" alt="Service Image" loading="lazy">
                            <div class="service-details">
                                <h3><?= htmlspecialchars($service->title) ?></h3>
                                <p><?= htmlspecialchars($service->introduction) ?></p>
                                <p><strong>Price:</strong> <?= $service->price ?>€</p>
                                <p><strong>Purchased on:</strong>
                                    <?= htmlspecialchars($purchase->purchased_at->format("Y-m-d H:i")) ?>
                                </p>
                                <p><strong>Status:</strong> <?= $purchase->delivered ? "Delivered ✅" : "Pending ❌" ?></p>
                            </div>
                        </a>
                        <div class="service-actions">
                            <a class="chat-btn" href="../actions/start_chat.php?user_id=<?= $service->user_id ?>">Chat
                                with <?= htmlspecialchars($creator->name) ?></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php } ?>


<?php function drawCreatorDashboard(Session $session, array $sales)
{ ?>
    <main class="seller-dashboard">
        <h2>My Sales</h2>

        <?php if (empty($sales)): ?>
            <p class="no-sales">No sales yet.</p>
        <?php else: ?>
            <div class="sales-grid">
                <?php foreach ($sales as $entry):
                    $purchase = $entry['purchase'];
                    $service = $entry['service'];
                    $buyerName = $entry['buyer_name'];
                    ?>
                    <div class="sale-card">
                        <a href="service.php?id=<?= $service->id ?>">
                            <img src="<?= htmlspecialchars($service->image) ?>" alt="Service Image" loading="lazy">
                            <div class="sale-details">
                                <h3><?= htmlspecialchars($service->title) ?></h3>
                                <p><strong>Buyer:</strong> <?= htmlspecialchars($buyerName) ?></p>
                                <p><strong>Price:</strong> €<?= number_format((float) $service->price, 2) ?></p>
                                <p><strong>Purchased:</strong> <?= htmlspecialchars($purchase->purchased_at->format('Y-m-d H:i')) ?>
                                </p>
                                <p><strong>Status:</strong>
                                    <?= $purchase->delivered ? "<span class='delivered'>Delivered ✅</span>" : "<span class='pending'>Pending ❌</span>" ?>
                                </p>
                                <div class="sale-actions">
                                    <form method="post" action="/actions/toggle_delivered.php" style="display:inline;">
                                        <input type="hidden" name="csrf_token"
                                            value="<?= htmlspecialchars($session->generateCSRFToken()) ?>"> <input type="hidden"
                                            name="purchase_id" value="<?= $purchase->id ?>">
                                        <?php if (!$purchase->delivered): ?>
                                            <button type="submit" class="deliver-btn">Mark as Delivered</button>
                                        <?php else: ?>
                                            <button type="submit" class="deliver-btn" style="background-color: #d9534f;">Cancel
                                                Delivered</button>
                                        <?php endif; ?>
                                    </form>

                                    <a href="../actions/start_chat.php?user_id=<?= $purchase->user_id ?>" class="chat-btn">Chat with
                                        <?= htmlspecialchars($buyerName) ?></a>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
<?php } ?>

<?php function drawEditServiceForm(PDO $db, Session $session, ?Service $service)
{
    $selectedCategoryIds = $service ? Service::getServiceCategories($db, $service->id) : [];
    ?>
    <div class="edit-service-container">
        <h2><?= $service ? 'Edit Service' : 'Create New Service' ?></h2>
        <form action="/actions/save_service.php" method="POST" enctype="multipart/form-data" class="edit-service-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
            <?php if ($service): ?>
                <input type="hidden" name="id" value="<?= $service->id ?>">
            <?php endif; ?>

            <label>Title</label>
            <input type="text" name="title" required value="<?= $service ? htmlspecialchars($service->title) : '' ?>">

            <label>Categories</label>
            <div class="category-selector" id="category-selector"
                data-selected='<?= json_encode(array_map('intval', $selectedCategoryIds)) ?>'>
                <div class="selected-categories" id="selected-categories"></div>
                <input type="text" id="category-search" class="category-input"
                    placeholder="Type to search or add categories..." autocomplete="off" />
                <div class="suggestions" id="suggestions" style="display:none;"></div>
            </div>

            <div id="hidden-category-inputs">
                <?php foreach ($selectedCategoryIds as $catId): ?>
                    <input type="hidden" name="categories[]" value="<?= $catId ?>">
                <?php endforeach; ?>
            </div>

            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" required value="<?= $service ? $service->price : '' ?>">

            <label>Introduction</label>
            <textarea name="introduction"
                required><?= $service ? htmlspecialchars($service->introduction) : '' ?></textarea>

            <label>Full Description</label>
            <textarea name="fulltext" required><?= $service ? htmlspecialchars($service->fulltext) : '' ?></textarea>

            <label>Image <?= $service ? '(leave blank to keep current)' : '' ?></label>
            <input type="file" name="image" <?= $service ? '' : 'required' ?>>

            <button type="submit"><?= $service ? 'Update Service' : 'Create Service' ?></button>
        </form>
    </div>
<?php } ?>
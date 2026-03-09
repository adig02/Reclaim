<?php
$pageTitle = "Reclaim | Admin Console";
$pageDesc = "Reclaim Admin Console used to list found items and view lost reports";

require_once './inc/Sessions.php';
Session::adminOnlyPage();

require_once './templates/header.php';

// show admin name
$adminName = htmlspecialchars(Session::get('name')); ?>
    <section class="console-hero">
        <h2>Welcome, <?= $adminName ?>!</h2>
        <p>Manage found items, review user reports, and maintain records.</p>
    </section>
    <section class="console-grid">
        <a class="console-card" href="admin_log_found_item.php">
            <article>
                <div class="icon-container">
                    <i class="fa-solid fa-plus fa-2x"></i>
                </div>
                <h3>Log Found Item</h3>
                <p>Add a new found item to the system with detailed information and photos.</p>
            </article>
        </a>
        <a class="console-card" href="admin_items_manage.php">
            <article>
                <div class="icon-container">
                    <i class="fa-solid fa-pencil fa-2x"></i>
                </div>
                <h3>Manage Existing Items</h3>
                <p>Update details, status, information for items already in the database or delete them entirely.</p>
            </article>
        </a>
        <a class="console-card" href="found_items.php">
            <article>
                <div class="icon-container">
                    <i class="fa-solid fa-magnifying-glass fa-2x"></i>
                </div>
                <h3>View All Items</h3>
                <p>Browse verified found items.</p>
            </article>
        </a>
        <a class="console-card" href="admin_lost_reports.php">
            <article>
                <div class="icon-container">
                    <i class="fa-solid fa-exclamation fa-2x"></i>
                </div>
                <h3>View Lost Reports</h3>
                <p>Browse user-submitted reports of lost items and match them with found inventory.</p>
            </article>
        </a>
    </section>
<?php require_once './templates/footer.php'; ?>
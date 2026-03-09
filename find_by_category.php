<?php

require_once './inc/Sessions.php';
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

$db = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

// grab the category using $_GET
$category = isset($_GET['category']) ? strtolower(trim($_GET['category'])) : '';

$items = [];
$pageTitle = "Reclaim | Found Items";
$pageDesc = "Browse found items.";

// only query if a category was provided
if ($category !== '') {
    $items = $crud->getItembyCategory($category);
    if ($items && count($items) > 0) {
        $catTitle = ucfirst($category);
        $pageTitle = "Reclaim | View {$catTitle}";
        $pageDesc = "View all {$catTitle} items found.";
    } else {
        $pageDesc = "No items found in this category.";
    }
}

// adding the header
require './templates/header.php'; ?>
    <section class="hero-template found-items">
        <div>
            <h2>Found <?php echo htmlspecialchars($category); ?></h2>
            <i class="fa-solid fa-magnifying-glass fa-2x"></i>
        </div>
        <p>Browse verified found items currently held by the Lost & Found office.</p>
    </section>
    <section class="tips-report"></section>
    <section class="recently-found">
        <div class="recently-found-container">
            <?php if ($items && count($items) > 0): ?>
                <?php foreach ($items as $item): ?>
                    <?php
                    $found_item_name = ucfirst(strtolower(trim(htmlspecialchars($item["found_item_name"]))));
                    $location_found = ucfirst(strtolower(trim(htmlspecialchars($item["location_found"]))));
                    $date_found = trim(htmlspecialchars($item["date_found"]));
                    $date_clean = date("M j, Y", strtotime($date_found));
                    $found_image_path = htmlspecialchars($item["found_image_path"]);
                    $id = htmlspecialchars($item["item_id"]);
                    ?>
                    <article class="card">
                        <img src="<?php echo $found_image_path; ?>"
                             alt="<?php echo $found_item_name; ?>"/>
                        <div class="card-content">
                            <div>
                                <h3><?php echo $found_item_name; ?></h3>
                                <p>Location Found: <?php echo $location_found; ?></p>
                                <p>Date Found: <?php echo $date_clean; ?></p>
                            </div>
                            <a class="btn" href="view_item.php?id=<?php echo $id; ?>">View Details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="alert alert-warning">No <?php echo htmlspecialchars($category); ?> found.</p>
            <?php endif; ?>
        </div>
    </section>
    <div class="back-div">
        <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
    </div>
<?php
// adding the cta
// if user is logged in hide cta
if (!Session::isLoggedIn()){
    require './templates/misplaced_cta.php';
}
// adding the footer
require './templates/footer.php'; ?>
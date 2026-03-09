<?php

require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

$db = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

// grab the id from URL using $_GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// call the getItem method to fetch a single item
$item = $crud->getItem($id);

// default metadata
$pageTitle = "Reclaim | View Item";
$pageDesc  = "View item details.";

// if item exists, sanitize variables for output
if ($item !== false && $item !== null) {
    $item_name = htmlspecialchars(trim($item['found_item_name']));
    #using nl2br to keep line breaks
    $item_desc = nl2br(htmlspecialchars($item['found_description']));
    $item_category = htmlspecialchars(trim($item['found_category']));
    $item_location = htmlspecialchars(trim($item['location_found']));
    $item_date_found = htmlspecialchars($item['date_found']);
    $formatted_date = date("M j, Y", strtotime($item['date_found']));
    $item_image_path = htmlspecialchars($item['found_image_path']);
    $item_status = htmlspecialchars($item['found_item_status']);

    // defining the title & description using the item's name
    $pageDesc = "View item details for {$item_name}";
} else {
    // Item not found
    $pageDesc = "Item not found.";
    $read_error = "<p class='alert alert-danger'>Item Not Found</p>";
}

require './templates/header.php'; ?>
    <section class="single-item-container">
        <?php if ($item === false || $item === null): ?>
            <?php echo $read_error; ?>
            <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
        <?php else: ?>
            <article class="single-item-card card">
                <div class="single-item-image">
                    <img src="<?php echo $item_image_path; ?>" alt="Found item: <?php echo $item_name; ?>">
                </div>
                <div class="single-item-content">
                    <h2><?php echo ucfirst($item_name); ?></h2>
                    <div>
                        <h4>Item Details:</h4>
                        <ul class="item-details-ul">
                            <li class="item-box">
                                <div class="item-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div>
                                    <p><strong>Category</strong></p>
                                    <p><?php echo ucfirst($item_category); ?></p>
                                </div>
                            </li>
                            <li class="item-box">
                                <div class="item-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div>
                                    <p><strong>Location Found</strong></p>
                                    <p><?php echo ucfirst($item_location); ?></p>
                                </div>
                            </li>
                            <li class="item-box">
                                <div class="item-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div>
                                    <p><strong>Date Found</strong></p>
                                    <p><?php echo $formatted_date; ?></p>
                                </div>
                            </li>
                            <li class="item-box">
                                <div class="item-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <div>
                                    <p><strong>Status</strong></p>
                                    <p><?php echo ucfirst($item_status); ?></p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="single-item-description">
                        <h4>Description</h4>
                        <p class="item-box"><?php echo $item_desc; ?></p>
                    </div>
                    <a class="btn btn-secondary" href="javascript:window.history.back();">&larr; Back</a>
                </div>
            </article>
        <?php endif; ?>
    </section>
<?php
require './templates/footer.php'; ?>
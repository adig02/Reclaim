<?php
// setting the custom metadata
$pageTitle = "Reclaim | Home";
$pageDesc = "A smarter way to manage lost and found.";

// including required files
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

# database connection and crud
$db  = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

$foundItems = $crud->viewRecentItems();

// adding the header
require './templates/header.php'; ?>
    <section class="home-hero">
        <h1>Helping people and property find their way back.</h1>
        <p>A simple lost & found platform for campuses and institutions.</p>
        <div class="hero-buttons-container">
            <a class="btn hero-btn" href="report_lost.php">Report a Lost Item</a>
            <a class="btn hero-btn-2" href="found_items.php">Browse Found Items</a>
        </div>
    </section>
    <section class="how-it-works">
        <div>
            <h2>How it Works</h2>
            <p>Three simple steps to reunite with your belongings</p>
        </div>
        <ol class="steps">
            <li>
                <img src="./img/Report%20Icon.png" alt="Report icon">
                <h3>Report</h3>
                <p>Lost something? Submit a report with what, where, and when.</p>
                <div>
                    <a href="report_lost.php">Report Now</a>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </li>
            <li>
                <img src="./img/Search%20Icon%2050.png" alt="Review icon">
                <h3>Review</h3>
                <p>Our staff reviews reports and posts verified found items daily.</p>
                <div>
                    <a href="found_items.php">Browse Items</a>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </li>
            <li>
                <img src="./img/Checkmark%20Icon%2050.png" alt="Reclaim icon">
                <h3>Reclaim</h3>
                <p>Think you see your item? Visit the contact page and use the contact form to provide proof.</p>
                <div>
                    <a href="contact.php">Reclaim</a>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </li>
        </ol>
    </section>
    <section class="recently-found">
        <div class="recently-found-header">
            <h2>Recently Found Items</h2>
            <p>Browse the latest items waiting to be reunited with their owners</p>
        </div>
        <div class="recently-found-container">
            <!-- if records exist, loop through each one and insert into card layout -->
            <?php if ($foundItems && count($foundItems) > 0): ?>
                <?php foreach ($foundItems as $item): ?>
                    <?php
                    // sanitizing variables to be used later 
                    $found_item_name = ucfirst(strtolower(trim(htmlspecialchars($item["found_item_name"]))));
                    $location_found = ucfirst(strtolower(trim(htmlspecialchars($item["location_found"]))));
                    $date_found = trim(htmlspecialchars($item["date_found"]));
                    // convert date to a nicer format
                    $date_clean = date("M j, Y", strtotime($date_found));
                    $found_image_path = htmlspecialchars($item["found_image_path"]);
                    $id = htmlspecialchars($item["item_id"]);
                    ?>
                    <article class="card">
                        <img src="<?php echo $found_image_path; ?>"
                             alt="<?php echo $found_item_name; ?>" />
                        <div class="card-content">
                            <div>
                                <h3><?php echo $found_item_name; ?></h3>
                                <p>Location Found: <?php echo $location_found; ?></p>
                                <p>Date Found: <?php echo $date_clean; ?></p>
                            </div>
                            <a class="btn details-btn" href="view_item.php?id=<?php echo $id; ?>">View Details</a>
                        </div>
                    </article>
                <?php endforeach; ?>
                <!-- if no items exist, show not found message -->
            <?php else: ?>
                <p class="alert alert-warning">No items found.</p>
            <?php endif; ?>
        </div>
    </section>
    <section class="categories">
        <h2>Browse by category</h2>
        <div class="categories-container">
            <a class="categories-item" href="find_by_category.php?category=electronics">
                <h3>Electronics</h3>
                <img src="./img/icons8-electronics-96.png" alt="category for electronics"/>
            </a>
            <a class="categories-item" href="find_by_category.php?category=bags">
                <h3>Bags</h3>
                <img src="./img/icons8-backpack-96.png" alt="category for bags"/>
            </a>
            <a class="categories-item" href="find_by_category.php?category=keys">
                <h3>Keys</h3>
                <img src="./img/icons8-keys-96.png" alt="category for keys"/>
            </a>
            <a class="categories-item" href="find_by_category.php?category=ids">
                <h3>IDs</h3>
                <img src="./img/icons8-id-96.png" alt="category for ids"/>
            </a>
            <a class="categories-item" href="find_by_category.php?category=clothing">
                <h3>Clothing</h3>
                <img src="./img/icons8-jacket-96.png" alt="category for clothing"/>
            </a>
            <a class="categories-item" href="find_by_category.php?category=jewelry">
                <h3>Jewelry</h3>
                <img src="./img/icons8-jewelry-96.png" alt="category for jewelry"/>
            </a>
            <a class="categories-item" href="find_by_category.php?category=other">
                <h3>Other</h3>
                <img src="./img/icons8-other-96.png" alt="category for other items"/>
            </a>
        </div>
    </section>
<?php require './templates/misplaced_cta.php';
require './templates/footer.php'; ?>


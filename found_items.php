<?php
// setting the custom metadata
$pageTitle = "Reclaim | Found Items";
$pageDesc = "Browse verified found items currently held by the Lost & Found office.";

// include required files
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';
require_once './inc/Sessions.php';

$db  = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

$foundItems = $crud->viewAllItems();

// adding the header
require './templates/header.php';

?>
    <section class="hero-template found-items">
        <div>
            <h2>Found Items</h2>
            <i class="fa-solid fa-magnifying-glass fa-2x"></i>
        </div>
        <p>Browse verified found items currently held by the Lost & Found office.</p>
    </section>
    <section class="tips-report"></section>
    <section class="recently-found">
        <div class="recently-found-container">
            <?php if ($foundItems && count($foundItems) > 0): ?>
                <?php foreach ($foundItems as $item): ?>
                    <?php
                    // sanitize all values
                    $found_item_name = ucfirst(strtolower(trim(htmlspecialchars($item["found_item_name"]))));
                    $location_found = ucfirst(strtolower(trim(htmlspecialchars($item["location_found"]))));
                    $date_found = trim(htmlspecialchars($item["date_found"]));
                    // convert date to a nicer format
                    $date_clean = date("M j, Y", strtotime($date_found));
                    $found_image_path = htmlspecialchars($item["found_image_path"]);
                    $id = intval($item["item_id"]);
                    ?>
                    <article class="card">
                        <img src="<?php echo $found_image_path; ?>" alt="<?php echo $found_item_name; ?>"/>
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
        <?php if (Session::isLoggedIn()): ?>
            <a class='btn btn-secondary back' href='javascript:window.history.back();'>&larr; Back</a>
        <?php endif; ?>
    </section>
<?php
// adding the cta
// if user is logged in hide cta
if (!Session::isLoggedIn()){
    require './templates/misplaced_cta.php';
}
// adding the footer
require './templates/footer.php'; ?>
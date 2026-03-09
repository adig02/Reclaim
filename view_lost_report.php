<?php
// Page metadata
$pageTitle = "Reclaim | View Lost Report";
$pageDesc  = "View lost item report details.";

require_once './inc/Sessions.php';
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

Session::adminOnlyPage();

$db  = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

// grab the id from URL using $_GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// call a method to fetch a single lost report by id
// adjust method name if yours is different
$report = $crud->getLostReport($id);

// if report exists, sanitize variables for output
if ($report !== false && $report !== null) {
    $lost_item_name = htmlspecialchars(trim($report['lost_item_name'] ?? ''));
    $lost_category = htmlspecialchars(trim($report['lost_category'] ?? ''));
    $location_lost = htmlspecialchars(trim($report['location_lost'] ?? ''));
    $lost_item_status = htmlspecialchars(trim($report['lost_item_status'] ?? 'open'));

    $date_lost_raw = trim((string)($report['date_lost'] ?? ''));
    $formatted_date = $date_lost_raw ? date("M j, Y", strtotime($date_lost_raw)) : "N/A";

    // using nl2br to keep line breaks for longer text
    $lost_description = nl2br(htmlspecialchars($report['lost_description'] ?? 'Not provided.'));
    $lost_proof_notes = nl2br(htmlspecialchars($report['lost_proof_notes'] ?? 'Not provided.'));

    $lost_image_path = htmlspecialchars(trim($report['lost_image_path']));

    $lost_name_raw = trim($report['lost_name'] ?? '');
    $lost_name = $lost_name_raw !== '' ? htmlspecialchars(ucwords(strtolower($lost_name_raw))) : 'N/A';

    $lost_email = htmlspecialchars(strtolower(trim($report['lost_email'] ?? 'N/A')));
    $lost_phone = htmlspecialchars(trim($report['lost_phone'] ?? 'N/A'));

    $created_at_raw = trim((string)($report['created_at'] ?? ''));
    $created_at = $created_at_raw ? date("M j, Y g:i a", strtotime($created_at_raw)) : 'N/A';

    // updating meta with custom item name
    $pageDesc = "View lost report for {$lost_item_name}";
} else {
    // if report not found, use different meta description
    $pageDesc  = "Lost report not found.";
    $read_error = "<p class='alert alert-danger'>Lost Report Not Found</p>";
}

require './templates/header.php'; ?>
<section class="single-item-container">
    <?php if ($report === false || $report === null): ?>
        <?php echo $read_error; ?>
        <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
    <?php else: ?>
        <article class="single-item-card card">
            <div class="single-item-image">
                <img src="<?php echo $lost_image_path; ?>" alt="Lost item report: <?php echo htmlspecialchars($lost_item_name); ?>">
            </div>
            <div class="single-item-content">
                <h2><?php echo ucfirst($lost_item_name); ?></h2>
                <div>
                    <h4>Lost Item Details</h4>
                    <ul class="item-details-ul">
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-tag"></i>
                            </div>
                            <div>
                                <p><strong>Category</strong></p>
                                <p><?php echo ucwords(strtolower($lost_category)); ?></p>
                            </div>
                        </li>
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p><strong>Location Lost</strong></p>
                                <p><?php echo ucwords(strtolower($location_lost)); ?></p>
                            </div>
                        </li>
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <div>
                                <p><strong>Date Lost</strong></p>
                                <p><?php echo $formatted_date; ?></p>
                            </div>
                        </li>
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <div>
                                <p><strong>Status</strong></p>
                                <p><?php echo ucfirst($lost_item_status); ?></p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4>Reporter Details</h4>
                    <ul class="item-details-ul">
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <p><strong>Name</strong></p>
                                <p><?php echo $lost_name; ?></p>
                            </div>
                        </li>
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p><strong>Email</strong></p>
                                <p><?php echo $lost_email; ?></p>
                            </div>
                        </li>
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p><strong>Phone</strong></p>
                                <p><?php echo $lost_phone; ?></p>
                            </div>
                        </li>
                        <li class="item-box">
                            <div class="item-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <p><strong>Submitted</strong></p>
                                <p><?php echo $created_at; ?></p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="single-item-description">
                    <h4>Description</h4>
                    <p class="item-box"><?php echo $lost_description; ?></p>
                </div>
                <div class="single-item-description">
                    <h4>Proof Notes</h4>
                    <p class="item-box"><?php echo $lost_proof_notes; ?></p>
                </div>
                <a class="btn btn-secondary" href="javascript:window.history.back();">&larr; Back</a>
                <a class="btn btn-secondary" href="admin_items_manage.php">Match Item</a>
            </div>
        </article>
    <?php endif; ?>
</section>
<?php
require './templates/footer.php'; ?>

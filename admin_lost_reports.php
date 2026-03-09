<?php
$pageTitle = "Reclaim | Admin View Lost Reports";
$pageDesc  = "Admin page used to view lost item reports";

require_once './inc/Sessions.php';
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

Session::adminOnlyPage();

$db   = new Database();
$pdo  = $db->getConnection();
$crud = new CRUD($pdo);

// fetch all lost reports submitted by users
$lostReports = $crud->viewAllLostReports();

require_once './templates/header.php';
?>
<section class="hero-template">
    <h2>View Lost Reports</h2>
    <p>Review lost item reports submitted by users. This page is read-only.</p>
</section>
<section class="lost-table-section">
    <?php
    if (isset($_GET['status']) && $_GET['status'] === 'notfound'): ?>
        <p class="alert alert-danger">The requested lost report could not be found.</p>
    <?php endif; ?>
    <?php if ($lostReports && count($lostReports) > 0): ?>
        <table class="item-table">
            <thead>
            <tr>
                <th>Item Name</th>
                <th>Category</th>
                <th>Location Lost</th>
                <th>Date Lost</th>
                <th>Reported By</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($lostReports as $report):
                $report_id = intval($report['report_id']);
                $lost_item_name = ucwords(strtolower(trim($report['lost_item_name'] ?? '')));
                $lost_category = ucwords(strtolower(trim($report['lost_category'] ?? '')));
                $location_lost = ucwords(strtolower(trim($report['location_lost'] ?? '')));

                $date_lost = trim((string)($report['date_lost'] ?? ''));
                $date_formatted = $date_lost ? date("M j, Y", strtotime($date_lost)) : "N/A";

                $lost_name_raw = trim($report['lost_name'] ?? '');
                $lost_name = $lost_name_raw !== '' ? ucwords(strtolower($lost_name_raw)) : 'N/A';

                ?>
                <tr>
                    <td><?php echo htmlspecialchars($lost_item_name); ?></td>
                    <td><?php echo htmlspecialchars($lost_category); ?></td>
                    <td><?php echo htmlspecialchars($location_lost); ?></td>
                    <td><?php echo htmlspecialchars($date_formatted); ?></td>
                    <td><?php echo htmlspecialchars($lost_name); ?></td>
                    <td class="item-table-actions">
                        <!-- View single lost report page -->
                        <a href="view_lost_report.php?id=<?php echo $report_id; ?>" class="btn">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
    <?php else: ?>
        <p class="alert alert-warning">No lost reports found.</p>
        <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
    <?php endif; ?>
</section>

<?php require_once './templates/footer.php'; ?>

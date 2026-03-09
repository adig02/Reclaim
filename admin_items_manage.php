<?php
$pageTitle = "Reclaim | Admin Manage Items Page";
$pageDesc = "Admin manage items page used to view/manage items";

require_once './inc/Sessions.php';
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

Session::adminOnlyPage();

$db = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

$items = $crud->viewAllItems();

// Handle delete click
if (isset($_GET['delete_id'])) {
    $deleteId = filter_var($_GET['delete_id'], FILTER_SANITIZE_NUMBER_INT);

    if ($crud->deleteItem(intval($deleteId))) {
        header("Location: admin_items_manage.php?deleted=1");
        exit;
    } else {
        header("Location: admin_items_manage.php?deleted=0");
        exit;
    }
}

require_once './templates/header.php'; ?>

    <section class="hero-template">
        <h2>Manage Found Items</h2>
        <p>Update item details, change status, and manage records in the system.</p>
    </section>
    <section class="lost-table-section">
        <?php // error message for invalid update id
        if (isset($_GET['status']) && $_GET['status'] === 'notfound'): ?>
        <p class="alert alert-danger">The requested item could not be found.</p>
        <?php endif; ?>
        <?php if ($items && count($items) > 0):
            // delete message handling
            if (isset($_GET['deleted'])): ?>
                <?php if ($_GET['deleted'] == '1'): ?>
                    <p class="alert alert-success">Item Deleted Successfully.</p>
                <?php else: ?>
                    <p class="alert alert-danger">Failed to delete item. Please try again.</p>
                <?php endif;
            endif;
            // update message handling
            if (isset($_GET['updated'])): ?>
                <p class="alert alert-success">Item Updated Successfully.</p>
            <?php endif; ?>
            <table class="item-table">
                <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Location Found</th>
                    <th>Date Found</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item):
                    $id = intval($item['item_id']);
                    $found_item_name = ucwords(strtolower(trim($item['found_item_name'])));
                    $found_category = ucwords(strtolower(trim($item['found_category'])));
                    $location_found = ucwords(strtolower(trim($item['location_found'])));
                    $found_item_status = ucfirst(strtolower(trim($item['found_item_status'])));
                    $date_found = $item['date_found'];
                    $date_formatted = date("M j, Y", strtotime($date_found));
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($found_item_name); ?></td>
                        <td><?php echo htmlspecialchars($found_category); ?></td>
                        <td><?php echo htmlspecialchars($location_found); ?></td>
                        <td><?php echo $date_formatted; ?></td>
                        <td><?php echo htmlspecialchars($found_item_status); ?></td>
                        <td class="item-table-actions">
                            <!-- View item single page -->
                            <a href="view_item.php?id=<?php echo $id; ?>" class="btn">View</a>
                            <!-- Update -->
                            <a href="admin_item_update.php?id=<?= $id; ?>" class="btn">Update</a>
                            <!-- Delete -->
                            <a href="admin_items_manage.php?delete_id=<?= $id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
        <?php else: ?>
            <p class="alert alert-warning">No items found.</p>
            <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
        <?php endif; ?>
    </section>
<?php
require_once './templates/footer.php';
?>
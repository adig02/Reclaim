<?php

$pageTitle = "Reclaim | Admin Update Items Page";
$pageDesc = "Admin update items page used to update/delete items";

require_once './inc/Sessions.php';
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';

Session::adminOnlyPage();

$db = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);

$errors = [];

// ensure id exists
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: admin_items_manage.php');
    exit;
}

$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

// delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_delete'])) {

    if ($crud->deleteItem((int)$id)) {
        header('Location: admin_items_manage.php?deleted=1');
        exit;
    } else {
        $errors['delete_error'] = "Failed to delete the item.";
    }
}

// update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_update'])) {

    $form_data = [
            'found_item_name' => trim($_POST['found_item_name'] ?? ''),
            'found_description' => trim($_POST['found_description'] ?? ''),
            'found_category' => $_POST['found_category'] ?? '',
            'location_found' => trim($_POST['location_found'] ?? ''),
            'date_found' => $_POST['date_found'] ?? '',
            'found_item_status' => $_POST['found_item_status'] ?? 'open',
    ];

    $updateResult = $crud->updateItem((int)$id, $form_data);

    if ($updateResult === true) {
        header('Location: admin_items_manage.php?updated=1');
        exit;
    } else {
        $errors = $crud->errors;
        // keep the form filled with previously submitted data
        $record = array_merge(['item_id' => $id], $form_data);
    }
}

if (!isset($record)) {
    $record = $crud->getItem((int)$id);

    if (!$record) {
        header('Location: admin_items_manage.php?status=notfound');
        exit;
    }
}

require_once './templates/header.php';
?>
    <section class="console-hero">
        <h2>Update a Found Item!</h2>
        <p>Make changes in the form below to update item details</p>
    </section>
    <section class="found-items-form">
        <form action="admin_item_update.php?id=<?php echo intval($id); ?>" method="post" class="lost-form card">
            <?php if (!empty($errors['update_error'])): ?>
                <p class="alert alert-danger"> <?php echo htmlspecialchars($errors['update_error']); ?> </p>
            <?php endif; ?>
            <?php if (!empty($errors['delete_error'])): ?>
                <p class="alert alert-danger"> <?php echo htmlspecialchars($errors['delete_error']); ?> </p>
            <?php endif; ?>
            <div class="form-group">
                <label for="found_item_name">Item Name</label>
                <input type="text" id="found_item_name" name="found_item_name"
                       value="<?php echo htmlspecialchars($record['found_item_name'] ?? ''); ?>"
                       class="<?php echo isset($errors['found_item_name']) ? 'input-error' : ''; ?>">
                <?php if (isset($errors['found_item_name'])): ?>
                    <p class="error-text"><?php echo htmlspecialchars($errors['found_item_name']); ?></p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="found_description">Description</label>
                <textarea id="found_description" name="found_description" rows="3"><?php echo htmlspecialchars($record['found_description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="found_category">Category</label>
                <select id="found_category" name="found_category" class="<?php echo isset($errors['found_category']) ? 'input-error' : ''; ?>">
                    <?php $categories = ['electronics', 'clothing', 'jewelry', 'ids', 'bags', 'keys', 'other'];
                    foreach ($categories as $category): ?>
                        <option value="<?php echo $category; ?>" <?php echo (($record['found_category'] ?? '') === $category) ? 'selected' : ''; ?>>
                            <?php echo ucfirst($category); ?>
                        </option>
                    <?php endforeach; ?>
                </select> <?php if (isset($errors['found_category'])): ?>
                    <p class="error-text"><?php echo htmlspecialchars($errors['found_category']); ?></p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="location_found">Location Found</label>
                <input type="text" id="location_found" name="location_found"
                       value="<?php echo htmlspecialchars($record['location_found'] ?? ''); ?>"
                       class="<?php echo isset($errors['location_found']) ? 'input-error' : ''; ?>">
                <?php if (isset($errors['location_found'])): ?>
                    <p class="error-text"><?php echo htmlspecialchars($errors['location_found']); ?></p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="date_found">Date Found</label>
                <input type="date" id="date_found" name="date_found"
                       value="<?php echo htmlspecialchars($record['date_found'] ?? ''); ?>"
                       class="<?php echo isset($errors['date_found']) ? 'input-error' : ''; ?>">
                <?php if (isset($errors['date_found'])): ?>
                    <p class="error-text"><?php echo htmlspecialchars($errors['date_found']); ?></p>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="found_item_status">Status</label>
                <select id="found_item_status" name="found_item_status"><?php
                    $statuses = ['open', 'returned', 'archived'];
                    foreach ($statuses as $status):?>
                        <option value="<?php echo $status; ?>" <?php echo (($record['found_item_status'] ?? '') === $status) ? 'selected' : ''; ?>> <?php echo ucfirst($status); ?> </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" name="submit_update" class="btn btn-primary">Save Changes</button>
                <button type="submit" name="submit_delete" class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to delete this item?');">Delete Item
                </button>
            </div>
        </form>
        <a class="btn btn-secondary back" href="javascript:window.history.back();">&larr; Back</a>
    </section>
<?php require_once './templates/footer.php'; ?>
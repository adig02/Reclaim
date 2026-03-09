<?php
$pageTitle = "Reclaim | Admin Log Items";
$pageDesc = "Admin Console form page used to log found items. Items logged are viewable by users on main website.";

require_once './inc/Sessions.php';
require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';
Session::adminOnlyPage();

// initializing connecting to the database + creating an instance of CRUD
$db = new Database();
$pdo = $db->getConnection();
$crud = new CRUD($pdo);
$success = false; // tracks if found item record was created successfully

// checking if profile form was submitted & getting the data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $found_item_name = trim($_POST["found_item_name"] ?? '');
    $found_category = trim($_POST["found_category"] ?? '');
    $date_found = trim($_POST["date_found"] ?? '');
    $location_found = trim($_POST["location_found"] ?? '');
    $found_item_status = trim($_POST["found_item_status"] ?? '');
    $found_description = trim($_POST["found_description"] ?? '');
    $found_image_file = $_FILES['found_image_file'] ?? null;

    try {
        if ($crud->CreateFoundItem($found_item_name, $found_description, $found_category, $location_found, $date_found, $found_image_file, $found_item_status)) {
            $success = true;
            # clear all previously submitted values in case admin needs to enter more
            $_POST = [];
        }
    } catch (Exception $e) {
        $crud->errors[] = "Could not log item: " . $e->getMessage();
    }
}

require_once './templates/header.php'; ?>
<section class="console-hero">
    <h2>Log a Found Item!</h2>
    <p>Fill in the details below to register a newly found object.</p>
</section>
<section class="found-items-form">
    <form class="lost-form card" method="post" enctype="multipart/form-data">
        <!-- success message if all data submitted correctly -->
        <?php if ($success): ?>
            <p class="alert alert-success">Item Created. </p>
        <?php endif ?>
        <fieldset>
            <legend>Item Details</legend>
            <!-- Found Item Name-->
            <?php if (!empty($crud->errors['found_item_name'])): ?>
                <p class="input-error"><?= $crud->errors['found_item_name']; ?></p>
            <?php endif; ?>
            <label for="found_item_name">Item Name*</label>
            <input type="text" id="found_item_name" name="found_item_name" placeholder="Enter the item name" required
                   value="<?= htmlspecialchars($_POST['found_item_name'] ?? '') ?>">

            <!-- Found Item Category-->
            <?php if (!empty($crud->errors['found_category'])): ?>
                <p class="input-error"><?= $crud->errors['found_category']; ?></p>
            <?php endif; ?>
            <label for="found_category">Category *</label>
            <select id="found_category" name="found_category" required>
                <option value="">Select a category</option>
                <option value="electronics" <?= (($_POST['found_category'] ?? '') === "electronics") ? "selected" : "" ?>>
                    Electronics
                </option>
                <option value="clothing" <?= (($_POST['found_category'] ?? '') === "clothing") ? "selected" : "" ?>>
                    Clothing
                </option>
                <option value="jewelry" <?= (($_POST['found_category'] ?? '') === "jewelry") ? "selected" : "" ?>>
                    Jewelry
                </option>
                <option value="ids" <?= (($_POST['found_category'] ?? '') === "ids") ? "selected" : "" ?>>IDs</option>
                <option value="bags" <?= (($_POST['found_category'] ?? '') === "bags") ? "selected" : "" ?>>Bags
                </option>
                <option value="keys" <?= (($_POST['found_category'] ?? '') === "keys") ? "selected" : "" ?>>Keys
                </option>
                <option value="other" <?= (($_POST['found_category'] ?? '') === "other") ? "selected" : "" ?>>Other
                </option>
            </select>

            <!-- Found Item Description -->
            <label for="found_description">Description *</label>
            <textarea id="found_description" name="found_description" rows="4"
                      placeholder="Provide a detailed description of the item..."><?= htmlspecialchars($_POST['found_description'] ?? '') ?></textarea>

            <!-- Found Item Img-->
            <?php if (!empty($crud->errors['img_validation_error'])): ?>
                <p class="input-error"><?= $crud->errors['img_validation_error']; ?></p>
            <?php endif; ?>
            <label for="found_image_file">Item Image *</label>
            <input type="file" id="found_image_file" name="found_image_file" accept=".jpg,.jpeg,.png,.gif" required>

            <!-- Found Item Status (open by default)-->
            <?php if (!empty($crud->errors['found_item_status'])): ?>
                <p class="input-error"><?= $crud->errors['found_item_status']; ?></p>
            <?php endif; ?>
            <label for="found_item_status">Item Status *</label>
            <select id="found_item_status" name="found_item_status" required>
                <option value="" disabled selected>Select status</option>
                <option value="open" <?= (($_POST['found_item_status'] ?? '') === "open") ? "selected" : "" ?>>Open
                </option>
                <option value="returned" <?= (($_POST['found_item_status'] ?? '') === "returned") ? "selected" : "" ?>>
                    Returned
                </option>
                <option value="archived" <?= (($_POST['found_item_status'] ?? '') === "archived") ? "selected" : "" ?>>
                    Archived
                </option>
            </select>
        </fieldset>
        <fieldset>
            <legend>Location & Date</legend>
            <!-- Found Lost Date -->
            <?php if (!empty($crud->errors['date_found'])): ?>
                <p class="input-error"><?= $crud->errors['date_found']; ?></p>
            <?php endif; ?>
            <label for="date_found">Date Found *</label>
            <input type="date" id="date_found" name="date_found" required
                   value="<?= htmlspecialchars($_POST['date_found'] ?? '') ?>">

            <!-- Item Found Location -->
            <?php if (!empty($crud->errors['location_found'])): ?>
                <p class="input-error"><?= $crud->errors['location_found']; ?></p>
            <?php endif; ?>
            <label for="location_found">Location Found *</label>
            <input type="text" id="location_found" name="location_found" placeholder="Where was this item found?"
                   value="<?= htmlspecialchars($_POST['location_found'] ?? '') ?>" required>
        </fieldset>
        <div class="form-actions">
            <button type="submit" class="btn">Submit Item</button>
            <a class="btn btn-secondary back" href="admin_console.php">&larr; Back</a>
        </div>
    </form>
</section>
<?php require_once './templates/footer.php'; ?>
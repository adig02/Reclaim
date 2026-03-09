<?php
require_once 'Validation.php';

/**
 * Handles create, read, update, and delete operations for:
 * - Admin accounts (login/register)
 * - Found items (Reclaim_lost_items)
 * - Lost reports (Reclaim_lost_reports)
 */
class CRUD{
    private $pdo;
    public array $errors = [];
    public function __construct($pdo){
        $this->pdo = $pdo;
    }

// --------------------------------------- LOGIN/REGISTER ADMIN CRUD FUNCTIONS -----------------------------------------
    /**
     * Finds an admin by their email address
     * @param string $email
     * @return array|false Associative row array on success, false on failure or not found.
     */
    public function findByEmail($email){
        $this->errors = [];

        try {
            $stmt = $this->pdo->prepare("SELECT * FROM Reclaim_admins WHERE email = ?");
            $stmt->execute([$email]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->errors['database_error'] = "Database error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Inserts a new admin record when registering
     * @param string $name the user's full name (required)
     * @param string $email the user's email (valid email, required)
     * @param int $age the user's age (required, 18+)
     * @param string $gender the user's gender (required)
     * @param string $password_hash the hashed admin password to be used for login verification
     * @return bool true on success, false on failure
     */
    public function registerAdmin($name, $email, $age, $gender, $password_hash){
        $this->errors = [];

        // checking for empty inputs when they are required, checking unique email values & email format, & checking age
        // each independently adds an error msg to errors[]

        // empty fields validation
        $this->errors = array_merge($this->errors, Validation::checkEmpty($_POST, ['register_name', 'register_email', 'age', 'gender', 'register_password', 'confirm_password']));
        // email validation
        $this->errors = array_merge($this->errors, Validation::validUniqueEmail($email, $this->pdo));
        // age validation
        $this->errors = array_merge($this->errors, Validation::validAge($age));

        // if any errors found, return false & don't register the user
        if (!empty($this->errors)) {
            return false;
        }

        // otherwise try to insert data
        try {
            $sql = "INSERT INTO Reclaim_admins (name, email, age, gender, password_hash) VALUES (:name, :email, :age, :gender, :password_hash)";
            $stmt = $this->pdo->prepare($sql);
            // bind values to placeholders to avoid SQL injection
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':age', $age);
            $stmt->bindParam(':gender', $gender);
            $stmt->bindParam(':password_hash', $password_hash);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->errors['database_error'] = "Database error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Logs in an admin
     * @param string $email
     * @param string $password
     * @return array|false admin data array on success, false on failure
     */
    public function login($email, $password){
        $this->errors = [];

        // empty fields validation
        $this->errors = array_merge($this->errors, Validation::checkEmpty($_POST, ['email', 'password']));
        // if any errors don't attempt to login
        if (!empty($this->errors)) {
            return false;
        }

        // find the user (Read method)
        $admin = $this->findByEmail($email);
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Password is correct
            return $admin;
        } else {
            $this->errors['login_error'] = "Invalid email or password.";
            return false;
        }
    }

    /**
     * Inserts a lost item record (filled out by users & viewed by admins in the console)
     * @param string $lost_item_name the item's name (required)
     * @param string $lost_category the items category (required)
     * @param string $date_lost the date the item was lost by the user (required)
     * @param string $location_lost the item's lost location (required)
     * @param string $lost_description the items description
     * @param string $lost_proof_notes the items ownership proof notes
     * @param array $lost_image_file the $_FILES array for the item image (required)
     * @param string $lost_name the user's name (required)
     * @param string $lost_email the user's email (required)
     * @param string $lost_phone the user's phone number
     * @return bool true on success, false on failure
     */
    public function CreateLostItem($lost_item_name, $lost_category, $date_lost, $location_lost, $lost_description, $lost_proof_notes, array $lost_image_file, $lost_name, $lost_email, $lost_phone){
        $this->errors = [];
        // checking for empty inputs when they are required, checking valid dates, and valid image
        // each independently adds an error msg to errors[]
        $this->errors = array_merge($this->errors, Validation::checkEmpty($_POST, ['lost_item_name', 'lost_category', 'location_lost', 'date_lost', 'lost_name', 'lost_email']));
        $this->errors = array_merge($this->errors, Validation::validEmail($lost_email));

        $lost_image_path = null;
        $imgResult = Validation::validateImg($lost_image_file);

        if (is_array($imgResult)) {
            $this->errors = array_merge($this->errors, $imgResult);
        } else {
            $lost_image_path = $imgResult;
        }

        // if any errors found at any point, return false & don't create a lost log
        if (!empty($this->errors) || empty($lost_image_path)) {
            return false;
        }

        // otherwise try to insert data
        try {
            $sql = "INSERT INTO Reclaim_lost_reports (lost_item_name, lost_category, date_lost, location_lost, lost_description, lost_proof_notes, lost_image_path, lost_name, lost_email, lost_phone) VALUES (:lost_item_name, :lost_category, :date_lost, :location_lost, :lost_description, :lost_proof_notes, :lost_image_path, :lost_name, :lost_email, :lost_phone)";
            $stmt = $this->pdo->prepare($sql);
            // bind values to placeholders to avoid SQL injection
            $stmt->bindParam(':lost_item_name', $lost_item_name);
            $stmt->bindParam(':lost_category', $lost_category);
            $stmt->bindParam(':date_lost', $date_lost);
            $stmt->bindParam(':location_lost', $location_lost);
            $stmt->bindParam(':lost_description', $lost_description);
            $stmt->bindParam(':lost_proof_notes', $lost_proof_notes);
            $stmt->bindParam(':lost_image_path', $lost_image_path);
            $stmt->bindParam(':lost_name', $lost_name);
            $stmt->bindParam(':lost_email', $lost_email);
            $stmt->bindParam(':lost_phone', $lost_phone);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->errors['database_error'] = "Database error: " . $e->getMessage();
            if (!empty($lost_image_path) && file_exists($lost_image_path)) {
                unlink($lost_image_path);
            }
            return false;
        }
    }

    // ---------------------------------------- ADMIN & USER CRUD FUNCTIONS -----------------------------------------------
    /**
     * Inserts a found item record
     * @param string $item_name the item's name (required)
     * @param string $description the items description (required)
     * @param string $category the items category (required)
     * @param string $location_found the item's found location (required)
     * @param string $date_found the date the item was found/record recorded (required)
     * @param array $found_image_file the $_FILES array for the item image
     * @param string $item_status the item's current status
     * @return bool true on success, false on failure
     */
    public function CreateFoundItem($item_name, $description, $category, $location_found, $date_found, array $found_image_file, $item_status){
        $this->errors = [];

        // empty fields validation
        $this->errors = array_merge($this->errors, Validation::checkEmpty($_POST, ['found_item_name', 'found_description', 'found_category', 'location_found', 'date_found', 'found_item_status']));

        $image_path = null;
        $imgResult = Validation::validateImg($found_image_file);

        if (is_array($imgResult)) {
            // imgResult contains ['img_validation_error' => 'message']
            $this->errors = array_merge($this->errors, $imgResult);
        } else {
            // string path
            $image_path = $imgResult;
        }

        // If any errors found at any point, return false & don't create a found log
        if (!empty($this->errors) || empty($image_path)) {
            return false;
        }

        // otherwise try to insert data
        try {
            $sql = "INSERT INTO Reclaim_lost_items (found_item_name, found_description, found_category, location_found, date_found, found_image_path, found_item_status) VALUES (:item_name, :description, :category, :location_found, :date_found, :image_path, :item_status)";
            $stmt = $this->pdo->prepare($sql);
            // bind values to placeholders to avoid SQL injection
            $stmt->bindParam(':item_name', $item_name);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':location_found', $location_found);
            $stmt->bindParam(':date_found', $date_found);
            $stmt->bindParam(':image_path', $image_path);
            $stmt->bindParam(':item_status', $item_status);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->errors['database_error'] = "Database error: " . $e->getMessage();
            if (!empty($image_path) && file_exists($image_path)) {
                unlink($image_path);
            }
            return false;
        }
    }

    /**
     * Read all found items to display in admin console, and user found page
     * @return array|false Array of rows on success, false on error.
     */
    public function viewAllItems(){
        $this->errors = [];
        try {
            $sql = "SELECT * FROM Reclaim_lost_items ORDER BY item_id DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->errors[] = "Database read error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Read all recently found items (limit 3) to display on user recently found page
     * @return array|false Array of rows on success, false on error.
     */
    public function viewRecentItems(){
        $this->errors = [];
        try {
            $sql = "SELECT * FROM Reclaim_lost_items ORDER BY item_id DESC LIMIT 3";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->errors[] = "Database read error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Get a single found item by id
     * @param int $id
     * @return array|false Associative row array on success, false if not found or on error.
     */
    public function getItem($id){
        $this->errors = [];
        try {
            $sql = "SELECT * FROM Reclaim_lost_items WHERE item_id = :id LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
        } catch (PDOException $e) {
            $this->errors[] = "Database getItem read error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Get a single found item by category
     * @param string $category
     * @return array|false Array of rows on success, false on error.
     */
    public function getItembyCategory($category){
        $this->errors = [];
        try {
            $sql = "SELECT * FROM Reclaim_lost_items WHERE found_item_status = 'open' AND found_category = :category ORDER BY date_found DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':category', $category);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->errors[] = "Database get Item by category read error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Update an existing found item record.
     * @param int $id
     * @param array $data
     * @return bool True on success, false on failure.
     */
    public function updateItem($id, $data){
        $this->errors = [];

        // empty fields validation
        $this->errors = array_merge($this->errors, Validation::checkEmpty($_POST, ['found_item_name', 'found_description', 'found_category', 'location_found', 'date_found', 'found_item_status']
            )
        );

        // if any validation errors at this point, fail immediately
        if (!empty($this->errors)) {
            return false;
        }

        try {
            $sql = "UPDATE Reclaim_lost_items 
                    SET 
                        found_item_name = :found_item_name,
                        found_description = :found_description,
                        found_category = :found_category,
                        location_found = :location_found,
                        date_found = :date_found,
                        found_item_status = :found_item_status
                    WHERE item_id = :id";

            $stmt = $this->pdo->prepare($sql);

            $stmt->bindValue(':found_item_name', $data['found_item_name'], PDO::PARAM_STR);
            $stmt->bindValue(':found_description', $data['found_description'] ?? "", PDO::PARAM_STR);
            $stmt->bindValue(':found_category', $data['found_category'], PDO::PARAM_STR);
            $stmt->bindValue(':location_found', $data['location_found'], PDO::PARAM_STR);
            $stmt->bindValue(':date_found', $data['date_found'], PDO::PARAM_STR);
            $stmt->bindValue(':found_item_status', $data['found_item_status'], PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                if ($stmt->rowCount() === 0) {
                    // No values actually changed
                    $this->errors['update_error'] = "No changes were made. Please modify at least one field before saving.";
                    return false;
                }
                return true;
            }

            $this->errors['update_error'] = "Failed to update item.";
            return false;

        } catch (PDOException $e) {
            $this->errors['update_error'] = "Database update error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Delete a found item by ID.
     * @param int $id
     * @return bool True on success, false on failure.
     */
    public function deleteItem(int $id){
        $this->errors = [];

        // invalid id
        if ($id <= 0) {
            $this->errors['delete_error'] = "Invalid ID.";
            return false;
        }

        try {
            $sql = "DELETE FROM Reclaim_lost_items WHERE item_id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            if ($stmt->execute()) {
                if ($stmt->rowCount() === 0) {
                    $this->errors['delete_error'] = "Item not found.";
                    return false;
                }
                return true;
            }
            $this->errors['delete_error'] = "Failed to delete item.";
            return false;

        } catch (PDOException $e) {
            $this->errors['delete_error'] = "Database delete error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Read all lost reports to display in the admin user lost view reports page
     * @return array|false Array of rows on success, false on error.
     */
    public function viewAllLostReports(){
        $this->errors = [];

        try {
            $sql = "SELECT * FROM Reclaim_lost_reports
                WHERE lost_item_status IN ('open', 'matched')
                ORDER BY report_id DESC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->errors[] = "Database read error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Get a single lost report by ID.
     * @param int $id
     * @return array|false Associative row array on success, false if not found or on error.
     */
    public function getLostReport(int $id)
    {
        try {
            $sql = "SELECT * 
                FROM Reclaim_lost_reports 
                WHERE report_id = :id 
                LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $report = $stmt->fetch(PDO::FETCH_ASSOC);

            // if no row found, return false (same pattern as getItem)
            return $report ?: false;

        } catch (PDOException $e) {
            $this->errors[] = "Database getLostReport read error: " . $e->getMessage();
            return false;
        }
    }
}
?>
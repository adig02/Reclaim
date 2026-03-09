<?php
class Session{
    public static function start(){
        // check is session already active, if not starts a new session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value){
        $_SESSION[$key] = $value;
    }

    public static function get($key){
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }

    public static function destroy(){
        session_unset();
        session_destroy();
    }

    public static function isLoggedIn(){
        return isset($_SESSION['admin_id']);
    }

    public static function adminOnlyPage() {
        self::start();
        if (!self::isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }
    // the function above kicks out a user who is trying to access an admin only page, but does not have a valid login session
    // use Session::adminOnlyPage(); // blocks access if not logged in

}
?>
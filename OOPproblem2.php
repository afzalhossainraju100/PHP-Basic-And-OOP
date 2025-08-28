<?php
class User {
    protected $username;
    protected $email;
    public function __construct($username, $email) {
        $this->username = $username;
        $this->email = $email;
    }
    public function login() {
        return "User {$this->username} has logged in.";
    }
}
final class Admin extends User {
    public function banUser($user) {
        return "Admin {$this->username} has banned the user: {$user}.";
    }
}
$admin = new Admin("SuperAdmin", "admin@site.com");
echo $admin->login(); 
echo "<br>";
echo $admin->banUser("JohnDoe");
?>

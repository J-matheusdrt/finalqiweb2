<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $name;
    public $email;
    public $phone;
    private $password;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($name, $email, $password, $phone) {
        $query = 'INSERT INTO ' . $this->table . ' 
            (name, email, password, phone) 
            VALUES (:name, :email, :password, :phone)';

        $stmt = $this->conn->prepare($query);

        // Clean data
        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));
        $phone = htmlspecialchars(strip_tags($phone));
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Bind data
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':phone', $phone);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            $this->name = $name;
            $this->email = $email;
            $this->phone = $phone;
            return true;
        }
        return false;
    }

    public function authenticate($email, $password) {
        if ($this->findByEmail($email)) {
            return password_verify($password, $this->password);
        }
        return false;
    }

    public function findByEmail($email) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE email = :email LIMIT 1';
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->password = $row['password'];
            return true;
        }
        return false;
    }
}
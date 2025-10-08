<?php
require_once __DIR__ . '/../config/Database.php';

class Product {
    private $conn;
    private $table = 'products';

    public $id;
    public $category_id;
    public $name;
    public $description;
    public $price;
    public $image_url;
    public $stock;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function read() {
        $query = 'SELECT 
            p.id, 
            p.category_id, 
            p.name, 
            p.description, 
            p.price, 
            p.image_url, 
            p.stock,
            c.name as category_name
        FROM ' . $this->table . ' p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function readByCategory($category_slug) {
        $query = 'SELECT 
            p.id, 
            p.name, 
            p.description, 
            p.price, 
            p.image_url, 
            p.stock
        FROM ' . $this->table . ' p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE c.slug = :category_slug
        ORDER BY p.created_at DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category_slug', $category_slug);
        $stmt->execute();

        return $stmt;
    }

    public function find($id) {
        $stmt = $this->conn->prepare('SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByImage($image_url) {
        $stmt = $this->conn->prepare('SELECT * FROM ' . $this->table . ' WHERE image_url = :image_url LIMIT 1');
        $stmt->bindParam(':image_url', $image_url);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
            (category_id, name, description, price, image_url, stock) 
            VALUES (:category_id, :name, :description, :price, :image_url, :stock)';

        $stmt = $this->conn->prepare($query);

        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->stock = htmlspecialchars(strip_tags($this->stock));

        // Bind data
        $stmt->bindParam(':category_id', $this->category_id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':stock', $this->stock);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
<?php
require_once __DIR__ . '/../config/Database.php';

class CartItem {
    private $conn;
    private $table = 'cart_items';

    public $id;
    public $cart_id;
    public $product_id;
    public $quantity;
    public $price;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function add($cart_id, $product_id, $quantity, $price) {
        // If the product already exists in the same cart, increment the quantity instead of inserting a duplicate row.
        $check = $this->conn->prepare("SELECT id, quantity FROM {$this->table} WHERE cart_id = :cart_id AND product_id = :product_id LIMIT 1");
        $check->bindParam(':cart_id', $cart_id);
        $check->bindParam(':product_id', $product_id);
        $check->execute();
        $row = $check->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $newQty = (int)$row['quantity'] + (int)$quantity;
            $upd = $this->conn->prepare("UPDATE {$this->table} SET quantity = :quantity, price = :price, updated_at = CURRENT_TIMESTAMP WHERE id = :id");
            $upd->bindParam(':quantity', $newQty);
            $upd->bindParam(':price', $price);
            $upd->bindParam(':id', $row['id']);
            $ok = $upd->execute();
            return $ok ? 'updated' : false;
        }

        $query = "INSERT INTO {$this->table} (cart_id, product_id, quantity, price) VALUES (:cart_id, :product_id, :quantity, :price)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cart_id', $cart_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':price', $price);
        return $stmt->execute() ? 'inserted' : false;
    }

    public function update($id, $quantity) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET quantity = :quantity WHERE id = :id");
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getByCart($cart_id) {
        $stmt = $this->conn->prepare("SELECT ci.*, p.name, p.image_url FROM {$this->table} ci JOIN products p ON ci.product_id = p.id WHERE ci.cart_id = :cart_id");
        $stmt->bindParam(':cart_id', $cart_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

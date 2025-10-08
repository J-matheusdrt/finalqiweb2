<?php
require_once __DIR__ . '/../config/Database.php';

class Order {
    private $conn;
    private $table = 'orders';

    public $id;
    public $user_id;
    public $total_amount;
    public $status;
    public $items = [];

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create() {
        // Start transaction
        $this->conn->beginTransaction();

        try {
            // Create order
            $query = 'INSERT INTO ' . $this->table . ' 
                (user_id, total_amount, status) 
                VALUES (:user_id, :total_amount, :status)';

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':user_id', $this->user_id);
            $stmt->bindParam(':total_amount', $this->total_amount);
            $stmt->bindParam(':status', $this->status);

            $stmt->execute();
            $this->id = $this->conn->lastInsertId();

            // Create order items
            foreach($this->items as $item) {
                $query = 'INSERT INTO order_items 
                    (order_id, product_id, quantity, price) 
                    VALUES (:order_id, :product_id, :quantity, :price)';

                $stmt = $this->conn->prepare($query);

                $stmt->bindParam(':order_id', $this->id);
                $stmt->bindParam(':product_id', $item['product_id']);
                $stmt->bindParam(':quantity', $item['quantity']);
                $stmt->bindParam(':price', $item['price']);

                $stmt->execute();
            }

            // Commit transaction
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getUserOrders($user_id) {
        $query = 'SELECT 
            o.id, 
            o.total_amount, 
            o.status, 
            o.created_at,
            oi.product_id,
            oi.quantity,
            oi.price,
            p.name as product_name
        FROM ' . $this->table . ' o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = :user_id
        ORDER BY o.created_at DESC';

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt;
    }
}
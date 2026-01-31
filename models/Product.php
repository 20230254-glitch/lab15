<?php
// Product Model

class Product
{
    private $conn;
    private $table = 'lab14_product';

    public $id;
    public $name;
    public $price;
    public $image;
    public $created_at;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Count all products
    public function countAll()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $result = $this->conn->query($query);
        if ($result) {
            $row = $result->fetch_assoc();
            return (int)$row['total'];
        }
        return 0;
    }

    // Get products by page with LIMIT and OFFSET
    public function getPage($limit, $offset)
    {
        $query = "SELECT id, name, price, image, created_at FROM " . $this->table . " 
                  ORDER BY created_at DESC 
                  LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        
        $result = $this->conn->query($query);
        
        if ($result) {
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            return $products;
        }
        return [];
    }

    // Get all products
    public function getAll()
    {
        $query = "SELECT id, name, price, image, created_at FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $result = $this->conn->query($query);
        
        if ($result) {
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            return $products;
        }
        return [];
    }

    // Get single product by ID
    public function getById($id)
    {
        $query = "SELECT id, name, price, image, created_at FROM " . $this->table . " 
                  WHERE id = " . (int)$id;
        
        $result = $this->conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    // Create product
    public function create($name, $price, $image)
    {
        $name = $this->conn->real_escape_string($name);
        $price = (float)$price;
        $image = $this->conn->real_escape_string($image);

        $query = "INSERT INTO " . $this->table . " (name, price, image, created_at) 
                  VALUES ('" . $name . "', " . $price . ", '" . $image . "', NOW())";

        if ($this->conn->query($query)) {
            return $this->conn->insert_id;
        }
        return false;
    }

    // Update product
    public function update($id, $name, $price, $image = null)
    {
        $id = (int)$id;
        $name = $this->conn->real_escape_string($name);
        $price = (float)$price;

        if ($image !== null) {
            $image = $this->conn->real_escape_string($image);
            $query = "UPDATE " . $this->table . " 
                      SET name = '" . $name . "', price = " . $price . ", image = '" . $image . "' 
                      WHERE id = " . $id;
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET name = '" . $name . "', price = " . $price . " 
                      WHERE id = " . $id;
        }

        return $this->conn->query($query) !== false;
    }

    // Delete product
    public function delete($id)
    {
        $id = (int)$id;
        $query = "DELETE FROM " . $this->table . " WHERE id = " . $id;
        return $this->conn->query($query) !== false;
    }

    // Get image path
    public function getImagePath($image)
    {
        if (empty($image) || $image === 'default.png') {
            return 'assets/images/default.png';
        }
        return 'public/uploads/' . $image;
    }
}

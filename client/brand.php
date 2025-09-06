<?php

include '../dbconnect.php';

class Brand
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchBrand()
    {
        try {
            $stmt = $this->conn->prepare('SELECT brand_id, brand_name, brand_category_id FROM app.category ca join app.brands br on br.brand_category_id = ca.category_id');
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode($result);
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function addBrand($id, $name)
    {
        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO app.brands(brand_category_id, brand_name) VALUES (:id, :name)'
            );
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            if ($stmt->execute()) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(array("message" => "true"));
            } else {
                echo json_encode(array("message" => "false"));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function removeBrand($id)
    {
        try {
            $stmt = $this->conn->prepare(
                'DELETE FROM app.brands WHERE brands.brand_id=:id'
            );
            $stmt->bindParam(':id', $id);
            if ($stmt->execute()) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(array("message" => "true"));
            } else {
                echo json_encode(array("message" => "false"));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array("error" => $e->getMessage()));
        }
    }
}

$brand = new Brand($conn);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['fetchBrand'])) {
        $brand->fetchBrand();
    }

    if (isset($_GET['removeBrand'])) {
        $brand->removeBrand($_GET['id']);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['id']) && isset($data['nameBrand'])) {
        $brand->addBrand($data['id'], $data['nameBrand']);
    }
}

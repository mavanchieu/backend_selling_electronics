<?php

include '../dbconnect.php';

class Promotion
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchPromotion()
    {
        try {
            $stmt = $this->conn->prepare('SELECT  * FROM app.promotions');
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

    public function addPromotion($promotion)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO app.promotions(pr_name, pr_info, pr_condition, pr_discount, pr_start_date, pr_end_date) VALUES(:name, :info, :condition, :discount, :start, :end)");
            $stmt->bindParam(':name', $promotion['name']);
            $stmt->bindParam(':info', $promotion['info']);
            $stmt->bindParam(':condition', $promotion['condition']);
            $stmt->bindParam(':discount', $promotion['discount']);
            $stmt->bindParam(':start', $promotion['start']);
            $stmt->bindParam(':end', $promotion['end']);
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

    public function removeOnePromotion($id)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM app.promotions where pr_id=:id");
            $stmt->bindParam(':id', $id);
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
}

$promotion = new Promotion($conn);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['fetchPromotion'])) {
        $promotion->fetchPromotion();
    }

    if (isset($_GET['remove'])) {
        $promotion->removeOnePromotion($_GET['id']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    print_r($data);
    if (isset($data['promotion'])) {
        $promotion->addPromotion($data['promotion']);
    }
}

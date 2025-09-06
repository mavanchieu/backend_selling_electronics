<?php

include '../dbconnect.php';

class Statiscal
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchStatiscal()
    {
        try {
            $stmt = $this->conn->prepare('SELECT *, COUNT(st_user_id) as Count FROM app.statistical GROUP BY st_user_id ORDER BY Count DESC');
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
    public function fetchFavorite()
    {
        try {
            $stmt = $this->conn->prepare('SELECT *, COUNT(fav_pd_id) as count FROM app.favorite GROUP BY fav_pd_id ORDER BY count DESC');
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

$st = new Statiscal($conn);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['fetchStatistical'])) {
        $st->fetchStatiscal();
    }
    if (isset($_GET['fetchFavorite'])) {
        $st->fetchFavorite();
    }
}

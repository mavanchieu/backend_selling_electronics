<?php

include '../dbconnect.php';

class Search
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchSearch($userId)
    {
        try {

            $stmt = $this->conn->prepare('SELECT search_id,  
               search_name,
              search_user_id
            FROM app.search WHERE search_user_id =:userId
            order by search_time desc');
            $stmt->bindParam(':userId', $userId);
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

    public function addSearch($userId, $name)
    {
        try {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $currentDate = date("Y-m-d H:i:s");
            $stmt = $this->conn->prepare(' INSERT INTO app.search(search_name, search_user_id,search_time) VALUE(:name,:userId, :currentDate)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':currentDate', $currentDate);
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

    public function clearSearch($userId, $name)
    {
        try {

            $stmt = $this->conn->prepare(' DELETE FROM  app.search WHERE search.search_user_id=:userId AND search.search_name=:name');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':userId', $userId);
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

$search = new Search($conn);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET["search"])) {
        $search->fetchSearch($_GET["userId"]);
    }
    if (isset($_GET["addSearch"])) {
        $search->addSearch($_GET["userId"], $_GET["name"]);
    }
    if (isset($_GET["clearSearch"])) {
        $search->clearSearch($_GET["userId"], $_GET["name"]);
    }
}

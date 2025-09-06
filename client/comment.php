<?php

include '../dbconnect.php';

class Comment
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchComment($pdId)
    {
        try {
            $stmt = $this->conn->prepare(
                'SELECT c.comment_id, c.comment_user_id, u.user_username, c.comment_pd_id, c.comment_date, c.comment_text
             FROM  app.comment c join app.users u on c.comment_user_id=u.user_id where c.comment_pd_id=:pdId
             ORDER BY comment_date DESC'
            );
            $stmt->bindParam(':pdId', $pdId);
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

    public function addComment($comment, $userId, $pdId)
    {
        try {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $currentDate = date('Y-m-d H:i:s');
            $stmt = $this->conn->prepare("INSERT INTO app.comment(comment_text, comment_user_id, comment_pd_id, comment_date) VALUES(:comment, :userId, :pdId, :currentDate)");
            $stmt->bindParam(':comment', $comment);
            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':pdId', $pdId);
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
}

$comment = new Comment($conn);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['fetchComment'])) {
        $comment->fetchComment($_GET['pdId']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    print_r($data);
    if (isset($data['comment']) && isset($data['userId']) && isset($data['pdId'])) {
        $comment->addComment($data['comment'], $data['userId'], $data['pdId']);
    }
}

<?php

include 'dbconnect.php';

class SignUp
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function signUp($userName, $email, $password)
    {
        try {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $currentDate = date("Y-m-d H:i:s");
            $stmt = $this->conn->prepare('INSERT INTO app.users(user_username, user_email, user_password, user_date) VALUES(:userName, :email, :password, :currentDate)
            ');
            $stmt->bindParam(':userName', $userName);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':currentDate', $currentDate);
            $stmt->execute();
            $userID = $this->conn->lastInsertId();
            if ($userID) {
                echo json_encode($userID);
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function signUpAdmin($userName, $email, $password, $role)
    {
        try {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $currentDate = date("Y-m-d H:i:s");
            $stmt = $this->conn->prepare('INSERT INTO app.users(user_username, user_email, user_password,user_role, user_date) VALUES(:userName, :email, :password, :role, :currentDate)');
            $stmt->bindParam(':userName', $userName);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':currentDate', $currentDate);
            $stmt->execute();
            $userID = $this->conn->lastInsertId();
            if ($userID) {
                echo json_encode($userID);
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

$signUp = new SignUp($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data["userName"]) && isset($data["email"]) && isset($data["password"])) {
        $signUp->signUp($data["userName"], $data["email"], $data["password"]);
    }

    if (isset($data["userNamead"]) && isset($data["emailad"]) && isset($data["passwordad"]) && isset($data["rolead"])) {
        $signUp->signUpAdmin($data["userNamead"], $data["emailad"], $data["passwordad"],  $data["rolead"]);
    }
}

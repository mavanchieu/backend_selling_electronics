<?php

include 'dbconnect.php';

class UserData
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function login($user_username, $user_password)
    {
        try {
            $stmt = $this->conn->prepare('SELECT user_id, user_username, user_password, user_full_name, user_email, user_address, user_tel, user_date, user_role, user_image FROM app.users WHERE user_username=:username AND user_password=:password');
            $stmt->bindParam(':username', $user_username);
            $stmt->bindParam(':password', $user_password);
            $stmt->execute();
            $result = $stmt->fetch();

            if ($result['user_role'] == 'client') {
                $userId = $result['user_id'];

                $stmt1 = $this->conn->prepare('INSERT INTO app.statistical(st_user_id) VALUES (:userId)');
                $stmt1->bindParam(':userId', $userId);
                $stmt1->execute();

                // Lấy dữ liệu ảnh từ kết quả truy vấn
                $imageData = $result['user_image'];

                // Chuyển đổi dữ liệu ảnh sang dạng Base64
                $imageBase64 = base64_encode($imageData);

                // Tạo một mảng JSON chứa dữ liệu người dùng, bao gồm cả ảnh dưới dạng Base64
                $userData = array(
                    'user_id' => $result['user_id'],
                    'user_username' => $result['user_username'],
                    'user_password' => $result['user_password'],
                    'user_full_name' => $result['user_full_name'],
                    'user_email' => $result['user_email'],
                    'user_address' => $result['user_address'],
                    'user_tel' => $result['user_tel'],
                    'user_date' => $result['user_date'],
                    'user_role' => $result['user_role'],
                    'user_image' => $imageBase64 // Dữ liệu ảnh dưới dạng Base64
                );

                // Trả về dữ liệu dưới dạng JSON
                header("Content-Type: application/json");
                echo json_encode($userData);
            } else if ($result['user_role'] == 'admin' || $result['user_role'] == 'staff') {
                $imageData = $result['user_image'];

                // Chuyển đổi dữ liệu ảnh sang dạng Base64
                $imageBase64 = base64_encode($imageData);

                // Tạo một mảng JSON chứa dữ liệu người dùng, bao gồm cả ảnh dưới dạng Base64
                $userData = array(
                    'user_id' => $result['user_id'],
                    'user_username' => $result['user_username'],
                    'user_password' => $result['user_password'],
                    'user_full_name' => $result['user_full_name'],
                    'user_email' => $result['user_email'],
                    'user_address' => $result['user_address'],
                    'user_tel' => $result['user_tel'],
                    'user_date' => $result['user_date'],
                    'user_role' => $result['user_role'],
                    'user_image' => $imageBase64 // Dữ liệu ảnh dưới dạng Base64

                );
                header("Content-Type: application/json");
                echo json_encode($userData);
            } else {
                // Trả về thông báo lỗi nếu không tìm thấy người dùng
                http_response_code(404);
                echo json_encode(array("message" => "Không tìm thấy người dùng."));
            }
        } catch (PDOException $e) {
            // Trả về thông báo lỗi nếu có lỗi xảy ra trong quá trình thực thi câu lệnh SQL
            http_response_code(500); // Internal Server Error
            echo json_encode(array("message" => "Đã xảy ra lỗi trong quá trình xử lý yêu cầu."));
        }
    }


    public function editPassword($userId, $password, $passwordNew)
    {
        try {
            $stmt = $this->conn->prepare('UPDATE app.users set user_password=:passwordNew  where user_id=:userId and user_password=:password');
            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':passwordNew', $passwordNew);
            $stmt->execute();
            $result = $stmt->fetch();

            if ($result) {
                echo json_encode($result);
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

// Xử lý yêu cầu từ ứng dụng Flutter
$userData = new UserData($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Lấy dữ liệu được gửi từ ứng dụng Flutter
    $data = json_decode(file_get_contents("php://input"), true);
    // var_dump($data);
    // Kiểm tra dữ liệu đã được gửi đến chưa
    if (isset($data["user_username"]) && isset($data["user_password"])) {
        // Thực hiện việc chèn người dùng mới vào cơ sở dữ liệu
        $userData->login($data["user_username"], $data["user_password"]);
    }

    if (isset($data["userId"]) && isset($data["password"]) && isset($data["passwordNew"])) {
        $userData->editPassword($data["userId"], $data["password"], $data["passwordNew"]);
    }
}

<?php

include 'dbconnect.php';

class UserData
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchUser($userId)
    {
        try {
            // Chuẩn bị câu lệnh SQL để lấy tất cả người dùng
            $stmt = $this->conn->prepare('SELECT * FROM app.users WHERE user_id=:userId');
            $stmt->bindParam(':userId', $userId);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Chuyển đổi dữ liệu ảnh từ binary sang base64 trước khi gửid ưới dạng JSON
            if ($result) {
                foreach ($result as &$row) {
                    if ($row['user_image'] != null) {
                        $row['user_image'] = base64_encode($row['user_image']);
                    }
                }
                header('Content-Type: application/json');
                echo json_encode($result); // Trả về dữ liệu dưới dạng JSON
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }



    public function fetchAllUser()
    {
        try {
            // Chuẩn bị câu lệnh SQL để lấy tất cả người ùdng
            $stmt = $this->conn->prepare("SELECT * FROM app.users");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if ($row['user_image'] != null) {
                        $row['user_image'] = base64_encode($row['user_image']);
                    }
                }
                header('Content-Type: application/json');
                echo json_encode($result); // Trả về dữ liệu dưới dạng JSON
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }


    public function editProfile($user)
    {
        try {

            // Chuẩn bị câu lệnh SQL insert
            $stmt = $this->conn->prepare("UPDATE app.users SET user_full_name=:fullName, user_email=:email, user_tel=:tel
            , user_address=:address
             WHERE user_id=:userId");
            // Bind các giá trị vào câu lệnh 
            $stmt->bindParam(':fullName', $user['fullName']);
            $stmt->bindParam(':email', $user['email']);
            $stmt->bindParam(':tel', $user['tel']);
            $stmt->bindParam(':address', $user['address']);
            $stmt->bindParam(':userId', $user['id']);

            // Thực thi câu lệnh SQL
            $stmt->execute();
            // Trả về kết quả
            echo json_encode(array("message" => "User inserted successfully"));
        } catch (PDOException $e) {
            // In ra lỗi nếu có
            echo "Error: " . $e->getMessage();
        }
    }
    public function uploadImage($imageData, $userId)
    {
        try {
            // Giải mã dữ liệu ảnh từ base64
            $imageBinary = base64_decode($imageData, true);

            // Chuẩn bị câu lệnh SQL để cập nhật dữ liệu ảnh vào cơ sở dữ liệu
            $stmt = $this->conn->prepare('UPDATE app.users SET user_image=:imageBinary WHERE user_id=:userId');
            $stmt->bindParam(':imageBinary', $imageBinary, PDO::PARAM_LOB);
            $stmt->bindParam(':userId', $userId);

            // Thực thi câu lệnh SQL
            $stmt->execute();

            // Trả về kết quả thành công
            echo json_encode(array("message" => "Image updated successfully"));
        } catch (PDOException $e) {
            // In ra lỗi nếu có
            echo json_encode(array("error" => "Error: " . $e->getMessage()));
        }
    }

    public function addUser($imageData)
    {
        try {
            // Decode the JSON string into an array
            $imageArray = json_decode($imageData);

            foreach ($imageArray as $imageBase64) {
                // Giải mã dữ liệu ảnh từ base64
                $imageBinary = base64_decode($imageBase64);

                // Chuẩn bị câu lệnh SQL để cập nhật dữ liệu ảnh vào cơ sở dữ liệu
                $stmt = $this->conn->prepare('INSERT INTO app.user_image(user_image_id, image)  values(3, :imageBinary)');
                $stmt->bindParam(':imageBinary', $imageBinary, PDO::PARAM_LOB);

                // Thực thi câu lệnh SQL
                $stmt->execute();
            }

            // Trả về kết quả thành công
            echo json_encode(array("message" => "Images updated successfully"));
        } catch (PDOException $e) {
            // In ra lỗi nếu có
            echo json_encode(array("error" => "Error: " . $e->getMessage()));
        }
    }


    public function updateUser($user)
    {
        try {
            // Chuẩn bị câu lệnh SQL insert
            $stmt = $this->conn->prepare("UPDATE app.users SET user_full_name=:fullName , user_email=:email, user_tel=:tel, user_address=:address  WHERE user_id=:userId");
            // Bind các giá trị vào câu lệnh 

            $stmt->bindParam(':fullName', $user['fullName']);
            $stmt->bindParam(':email', $user['email']);
            $stmt->bindParam(':tel', $user['tel']);
            $stmt->bindParam(':address', $user['address']);
            $stmt->bindParam(':userId', $user['id']);

            // Thực thi câu lệnh SQL
            $stmt->execute();
            // Trả về kết quả
            echo json_encode(array("message" => "User inserted successfully"));
        } catch (PDOException $e) {
            // In ra lỗi nếu có
            echo "Error: " . $e->getMessage();
        }
    }
    // public function fetchUserImages($userId)
    // {
    //     try {
    //         // Prepare SQL statement to retrieve images for a specific user
    //         $stmt = $this->conn->prepare('SELECT * FROM app.user_image WHERE user_image_id=:userId');
    //         $stmt->bindParam(':userId', $userId);
    //         $stmt->execute();
    //         $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    //         // Create an associative array to store the image data
    //         $imageData = [];

    //         // Convert image data from binary to base64 before sending it as JSON
    //         if ($result) {
    //             foreach ($result as $row) {
    //                 if ($row['image'] != null) {
    //                     // Encode image data to base64
    //                     $imageData[] = [
    //                         'id' => $row['id'],
    //                         'userId' => $row['user_image_id'],
    //                         'image' => base64_encode($row['image'])
    //                     ];
    //                 }
    //             }
    //             // Return the image data as JSON
    //             echo json_encode($imageData);
    //         } else {
    //             // No images found for the user
    //             echo json_encode(array("message" => "No images found for this user"));
    //         }
    //     } catch (PDOException $e) {
    //         // Handle any database errors
    //         echo json_encode(array("error" => "Error: " . $e->getMessage()));
    //     }
    // }
}
// Xử lý yêu cầu từ ứng dụng Flutter
$userData = new UserData($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET["fetchUser"])) {
        $userData->fetchUser($_GET['userId']);
    }
    if (isset($_GET["fetchAllUser"])) {
        $userData->fetchAllUser();
    }
    if (isset($data["id"]) && isset($data["fullName"]) && isset($data["email"]) && isset($data["tel"]) && isset($data["address"])) {
        $userData->editProfile($data["id"], $data["fullName"], $data["email"], $data["tel"], $data["address"]);
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['user'])) {
        $userData->editProfile($data['user']);
    }

    if (isset($data['updateUser'])) {
        $userData->updateUser($data['updateUser']);
    }


    // Đảm bảo rằng dữ liệu ảnh và userId đã được gửi từ ứng dụng Flutter
    if (isset($_POST['image']) && isset($_POST['userId'])) {
        // Lấy dữ liệu ảnh và userId từ yêu cầu POST
        $imageData = $_POST['image'];
        $userId = $_POST['userId'];

        // Gọi phương thức uploadImage để cập nhật dữ liệu ảnh vào cơ sở dữ liệu
        $userData->uploadImage($imageData, $userId);
    } else {
        // Nếu thiếu dữ liệu ảnh hoặc userId, thông báo lỗi
        echo json_encode(array("error" => "Missing image data or userId"));
    }
}

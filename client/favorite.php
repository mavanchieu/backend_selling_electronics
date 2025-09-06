<?php

include '../dbconnect.php';

class Favorite
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function favorite($user_id)
    {
        try {
            $stmt = $this->conn->prepare('SELECT
                f.fav_pd_id AS Fav_Pd_Id, 
                p.pd_id AS Product_ID,
                p.pd_name AS Product_Name,
                GROUP_CONCAT(DISTINCT cl.color_name ORDER BY cl.color_name ASC SEPARATOR ", ") AS Colors,
                GROUP_CONCAT(DISTINCT o.opt_memory ORDER BY o.opt_memory ASC SEPARATOR ", ") AS Memory_Options,
                GROUP_CONCAT(DISTINCT o.opt_price ORDER BY o.opt_memory ASC SEPARATOR ", ") AS Price_Options,
                GROUP_CONCAT(DISTINCT i.image_url ORDER BY i.image_url ASC SEPARATOR ",  ") AS Image_URLs
            FROM 
                app.products p
            INNER JOIN 
                app.brands b ON p.pd_brand_id = b.brand_id
            INNER JOIN 
                app.category c ON b.brand_category_id = c.category_id
            INNER JOIN 
                app.colors cl ON p.pd_id = cl.color_pd_id
            LEFT JOIN 
                app.options o ON cl.color_id = o.opt_color_id
            LEFT JOIN 
                app.images i ON cl.color_id = i.image_color_id
            INNER JOIN 
                app.favorite f ON f.fav_pd_id = p.pd_id
            WHERE 
                f.fav_user_id =:user_id
            GROUP BY 
                p.pd_id, p.pd_name, b.brand_name, c.category_name
            ORDER BY 
                c.category_name ASC, b.brand_name ASC, p.pd_name ASC');
            $stmt->bindParam(':user_id', $user_id);

            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if (!empty($row['Image_URLs'])) {
                        // Chuyển chuỗi các URL ảnh thành mảng các URL
                        $imageUrls = explode(',  ', $row['Image_URLs']);

                        // Tạo mảng mới để lưu các URL ảnh dưới dạng base64
                        $base64ImageUrls = [];

                        // Lặp qua mỗi URL ảnh để chuyển đổi thành base64
                        foreach ($imageUrls as $imageUrl) {
                            // Đọc ảnh từ tệp và chuyển đổi thành base64
                            // $imageData = file_get_contents($imageUrl);
                            $base64Image = base64_encode($imageUrl);
                            // Thêm base64 của ảnh vào mảng mới
                            $base64ImageUrls[] = $base64Image;
                        }
                        // Sử dụng chuỗi base64 để tạo JSON với các URL ảnh được phân tách bằng dấu phẩy
                        $row['Image_URLs'] = implode(',  ', $base64ImageUrls);
                    }
                }
                header('Content-Type: application/json');
                echo json_encode($result);
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function addFavorite($userId, $pdId)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO app.favorite(fav_user_id, fav_pd_id) VALUES (:userId, :pdId)");
            $stmt->bindParam(':userId', $userId);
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

    public function removeFavorite($userId, $pdId)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM app.favorite where fav_user_id=:userId AND fav_pd_id=:pdId");
            $stmt->bindParam(':userId', $userId);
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


    // xoa het san pham trong mmuc yeu thich
    public function removeAllItem($userId)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM app.favorite where fav_user_id=:userId");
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

// Xử lý yêu cầu từ ứng dụng Flutter
$userData = new Favorite($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // Kiểm tra nếu có tham số user_id được gửi từ ứng dụng Flutter
    if (isset($_GET["fetchFavorite"])) {
        // Thực hiện truy vấn dữ liệu với user_id được cung cấp
        $userData->favorite($_GET["user_id"]);
    }
    if (isset($_GET["addFavorite"])) {
        $userData->addFavorite($_GET["userId"], $_GET["pdId"]);
    }
    if (isset($_GET["removeFavorite"])) {
        $userData->removeFavorite($_GET["userId"], $_GET["pdId"]);
    }
    if (isset($_GET["removeAllItem"])) {
        $userData->removeAllItem($_GET["userId"]);
    }
}

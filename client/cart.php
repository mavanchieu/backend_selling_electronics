<?php

include '../dbconnect.php';

class Cart
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function cart($user_id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT
            c.cart_id,
            c.cart_user_id,
            p.pd_id,
            p.pd_name,
            b.brand_name,
            c.cart_opt_id,
            c.cart_buy_quantity,
            o.opt_memory,
            cl.color_name_vn,
            o.opt_price,
            o.opt_quantity,
            c.cart_checked,

            GROUP_CONCAT(DISTINCT   i.image_url  ORDER BY   i.image_url ASC SEPARATOR ',  ') AS image_url
        FROM
            app.cart c
        JOIN
            app.options o ON c.cart_opt_id = o.opt_id
        JOIN
            app.colors cl ON o.opt_color_id = cl.color_id
        JOIN
            app.products p ON cl.color_pd_id = p.pd_id
        JOIN
            app.brands b ON p.pd_brand_id = b.brand_id
        JOIN
            app.images i ON cl.color_id = i.image_color_id
        WHERE
            c.cart_user_id=:user_id
        GROUP BY 
          c.cart_id, p.pd_name, b.brand_name, cl.color_name, o.opt_price ");
            $stmt->bindParam(':user_id', $user_id);

            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if (!empty($row['image_url'])) {
                        // Chuyển chuỗi các URL ảnh thành mảng các URL
                        $imageUrls = explode(',  ', $row['image_url']);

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
                        $row['image_url'] = implode(',  ', $base64ImageUrls);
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

    public function updateQuantity($cartId)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE app.cart set cart_buy_quantity=cart_buy_quantity + 1 where cart_id=:cartId ");
            $stmt->bindParam(':cartId', $cartId);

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

    public function removeQuantity($cartId)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE app.cart set cart_buy_quantity=cart_buy_quantity - 1 where cart_id=:cartId ");
            $stmt->bindParam(':cartId', $cartId);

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

    public function updateQuantityOpt($cartId, $quantity)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE app.cart set cart_buy_quantity=:quantity where cart_id=:cartId ");
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':cartId', $cartId);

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
    public function removeOneItem($cartId)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM app.cart where cart_id=:cartId");
            $stmt->bindParam(':cartId', $cartId);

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

    public function removeAllItem($user_id)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM app.cart where cart_user_id=:user_id");
            $stmt->bindParam(':user_id', $user_id);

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


    // them san pham vao gio hang  
    public function addItemToCart($userId, $quantity, $opt)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO app.cart(cart_user_id, cart_buy_quantity, cart_opt_id) VALUES (:userId, :quantity, :opt)");
            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':opt', $opt);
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

    public function check($cartId, $check)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE app.cart set cart_checked=:check where cart_id=:cartId");
            $stmt->bindParam(':cartId', $cartId);
            $stmt->bindParam(':check', $check);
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
$userData = new Cart($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // fetch cart
    if (isset($_GET["fetchCart"])) {
        $userData->cart($_GET["user_id"]);
    }

    // cap nhat so luong san pham trong gi
    if (isset($_GET["updateQuantity"])) {
        $userData->updateQuantity($_GET["cartId"]);
    }
    if (isset($_GET["removeQuantity"])) {
        $userData->removeQuantity($_GET["cartId"]);
    }
    if (isset($_GET["opt"])) {
        $userData->updateQuantityOpt($_GET["cartId"], $_GET["quantity"]);
    }

    // xoa 1 san pham trong gio hang
    if (isset($_GET["cartId"]) && isset($_GET["remove"])) {
        $userData->removeOneItem($_GET["cartId"]);
    }

    // them 1 san pham moi vao gio hang
    if (isset($_GET["addItemToCart"])) {
        print($_GET["userId"]);
        $userData->addItemToCart($_GET["userId"], $_GET["quantity"], $_GET["opt"]);
    }

    // xoa tat ca san pham trong gio hang
    if (isset($_GET["removeAllItem"])) {
        $userData->removeAllItem($_GET["user_id"]);
    }

    if (isset($_GET["changeCheck"])) {
        $userData->check($_GET["cartId"], $_GET["check"]);
    }
}

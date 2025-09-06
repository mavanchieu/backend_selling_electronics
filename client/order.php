<?php

include '../dbconnect.php';

class Order
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function order($userId)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM app.order WHERE order_user_id=:userId ORDER BY order_date DESC");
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

    public function orderDetail($userId)
    {
        try {
            $stmt = $this->conn->prepare("SELECT od.order_detail_id,
            od.order_detail_order_id,
            od.order_detail_quantity,
            od.order_detail_image,
            od.order_detail_pd_name,
            od.order_detail_price,
            od.order_detail_memory,
            od.order_detail_color_vn,
            od.order_detail_opt_id
            FROM app.order_detail od join app.order o on od.order_detail_order_id=o.order_id WHERE o.order_user_id=:userId");
            $stmt->bindParam(':userId', $userId);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if (!empty($row['order_detail_image'])) {
                        // Chuyển chuỗi các URL ảnh thành mảng các URL
                        $imageUrls = explode(',  ', $row['order_detail_image']);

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
                        $row['order_detail_image'] = implode(',  ', $base64ImageUrls);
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

    public function addOrder($userId, $name, $address, $email, $tel, $total, $cart)
    {
        try {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $currentDate = date('Y-m-d H:i:s');
            $stmt = $this->conn->prepare("INSERT INTO app.order(order_user_id, order_name, order_address, order_sdt, order_email, order_total_price, order_date) 
            VALUES(:userId, :name, :address, :tel, :email, :total, :currentDate)");
            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':tel', $tel);
            $stmt->bindParam(':total', $total);
            $stmt->bindParam(':currentDate', $currentDate);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Lấy orderId vừa được chèn
            $orderId = $this->conn->lastInsertId();

            // Chèn danh sách các sản phẩm vào bảng 'order_detail'
            foreach ($cart as $item) {
                $imageData = base64_decode($item['imageUrl'][0]);
                $stmt = $this->conn->prepare("INSERT INTO app.order_detail(order_detail_order_id, order_detail_quantity, order_detail_image, order_detail_pd_name
                , order_detail_price, order_detail_memory, order_detail_color_vn, order_detail_opt_id) 
                VALUES(:orderId, :quantity, :imageUrl, :pdName, :optPrice, :optMemory, :colorNameVn, :odOptId)");
                $stmt->bindParam(':orderId', $orderId);
                $stmt->bindParam(':quantity', $item['cartBuyQuantity']);
                $stmt->bindParam(':imageUrl', $imageData, PDO::PARAM_LOB);
                $stmt->bindParam(':pdName', $item['pdName']);
                $stmt->bindParam(':optPrice', $item['optPrice']);
                $stmt->bindParam(':optMemory', $item['optMemory']);
                $stmt->bindParam(':colorNameVn', $item['colorNameVn']);
                $stmt->bindParam(':odOptId', $item['cartOptId']);
                $stmt->execute();

                $stmt1 = $this->conn->prepare("UPDATE app.options set opt_quantity=opt_quantity-:quantity where options.opt_id=:cartOptId");
                $stmt1->bindParam(':quantity', $item['cartBuyQuantity']);
                $stmt1->bindParam(':cartOptId', $item['cartOptId']);
                $stmt1->execute();
            }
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

    public function add1Order($userId, $name, $address, $email, $tel, $total, $cart)
    {
        try {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $currentDate = date('Y-m-d H:i:s');
            $stmt = $this->conn->prepare("INSERT INTO app.order(order_user_id, order_name, order_address, order_sdt, order_email, order_total_price, order_date) 
            VALUES(:userId, :name, :address, :tel, :email, :total, :currentDate)");
            $stmt->bindParam(':userId', $userId);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':tel', $tel);
            $stmt->bindParam(':total', $total);
            $stmt->bindParam(':currentDate', $currentDate);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Lấy orderId vừa được chèn
            $orderId = $this->conn->lastInsertId();


            $imageData = base64_decode($cart['imageUrl']);
            $stmt1 = $this->conn->prepare("INSERT INTO app.order_detail(order_detail_order_id, order_detail_quantity, order_detail_image, order_detail_pd_name
                , order_detail_price, order_detail_memory, order_detail_color_vn, order_detail_opt_id) 
                VALUES(:orderId, :quantity, :imageUrl, :pdName, :optPrice, :optMemory, :colorNameVn, :cartOptId)");
            $stmt1->bindParam(':orderId', $orderId);
            $stmt1->bindParam(':quantity', $cart['cartBuyQuantity']);
            $stmt1->bindParam(':imageUrl', $imageData);
            $stmt1->bindParam(':pdName', $cart['pdName']);
            $stmt1->bindParam(':optPrice', $cart['optPrice']);
            $stmt1->bindParam(':optMemory', $cart['optMemory']);
            $stmt1->bindParam(':colorNameVn', $cart['colorNameVn']);
            $stmt1->bindParam(':cartOptId', $cart['cartOptId']);
            $stmt1->execute();

            $stmt2 = $this->conn->prepare("UPDATE app.options set opt_quantity=opt_quantity-:quantity where options.opt_id=:cartOptId");
            $stmt2->bindParam(':quantity', $cart['cartBuyQuantity']);
            $stmt2->bindParam(':cartOptId', $cart['cartOptId']);
            $stmt2->execute();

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

    public function removeOrder($order, $orderDetail)
    {
        try {
            foreach ($orderDetail as $orderDt) {
                $stmt = $this->conn->prepare("UPDATE app.options set opt_quantity=opt_quantity+ :odQuantity where opt_id=:odOptId");
                $stmt->bindParam(':odQuantity', $orderDt['odQuantity']);
                $stmt->bindParam(':odOptId', $orderDt['odOptId']);
                $stmt->execute();
            }
            $stmt1 = $this->conn->prepare("DELETE FROM app.order_detail where order_detail_order_id=:orderId");
            $stmt1->bindParam(':orderId', $order['orderId']);
            $stmt1->execute();

            $stmt2 = $this->conn->prepare("DELETE FROM app.order where order_id=:orderId and order_user_id=:userId");
            $stmt2->bindParam(':orderId', $order['orderId']);
            $stmt2->bindParam(':userId', $order['userId']);
            $stmt2->execute();
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    //admin
    // fetch tat ca don hang cua khach hang
    public function fetchAllOrder()
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM app.order ORDER BY order_date DESC");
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

    public function fetchAllOrderDetail($orderId)
    {
        try {
            $stmt = $this->conn->prepare("SELECT od.order_detail_id,
            od.order_detail_order_id,
            od.order_detail_quantity,
            od.order_detail_image,
            od.order_detail_pd_name,
            od.order_detail_price,
            od.order_detail_memory,
            od.order_detail_color_vn,
            od.order_detail_opt_id
            FROM app.order_detail od join app.order o on od.order_detail_order_id=o.order_id WHERE od.order_detail_order_id=:orderId");
            $stmt->bindParam(':orderId', $orderId);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if (!empty($row['order_detail_image'])) {
                        // Chuyển chuỗi các URL ảnh thành mảng các URL
                        $imageUrls = explode(',  ', $row['order_detail_image']);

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
                        $row['order_detail_image'] = implode(',  ', $base64ImageUrls);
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

    public function  fetctCountAllOrderDetail()
    {
        try {
            $stmt = $this->conn->prepare("SELECT order_detail_pd_name,order_detail_image, order_detail_price, order_detail_memory, order_detail_color_vn , SUM(order_detail_quantity) as count FROM app.order_detail GROUP BY order_detail.order_detail_opt_id order by count DESC
        ");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if (!empty($row['order_detail_image'])) {
                        // Chuyển chuỗi các URL ảnh thành mảng các URL
                        $imageUrls = explode(',  ', $row['order_detail_image']);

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
                        $row['order_detail_image'] = implode(',  ', $base64ImageUrls);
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

    public function checkedOrder($orderId)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE app.order SET order_status='Đã xác nhận' WHERE order_id=:orderId");
            $stmt->bindParam(':orderId', $orderId);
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
$order = new Order($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // fetch cart
    if (isset($_GET["fetchOrder"])) {
        $order->order($_GET["userId"]);
    }
    if (isset($_GET["fetchOrderDetail"])) {
        $order->orderDetail($_GET["userId"]);
    }

    //admin 
    if (isset($_GET["fetchAllOrder"])) {
        $order->fetchAllOrder();
    }
    if (isset($_GET["fetchAllDetailOrder"]) && isset($_GET["orderId"])) {
        $order->fetchAllOrderDetail($_GET["orderId"]);
    }

    if (isset($_GET["checkedOrder"]) && isset($_GET["orderId"])) {
        $order->checkedOrder($_GET["orderId"]);
    }

    if (isset($_GET['fetchCountAllOrderDetail'])) {
        $order->fetctCountAllOrderDetail();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    print_r($data);
    if (isset($data['order']) && isset($data['cart'])) {
        $order->addOrder($data['order']['userId'], $data['order']['name'], $data['order']['address'], $data['order']['email'], $data['order']['tel'], $data['order']['total'], $data['cart']);
    }
    if (isset($data['order1Item']) && isset($data['cart'])) {
        $order->add1Order($data['order1Item']['userId'], $data['order1Item']['name'], $data['order1Item']['address'], $data['order1Item']['email'], $data['order1Item']['tel'], $data['order1Item']['total'], $data['cart']);
    }
    if (isset($data['order']) && isset($data['orderDetail'])) {
        $order->removeOrder($data['order'], $data['orderDetail']);
    }
}

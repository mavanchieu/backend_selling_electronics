<?php

include '../dbconnect.php';

class Product
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    // fetch Category
    public function fetchCategory()
    {
        try {
            $stmt = $this->conn->prepare('SELECT * from app.category');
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


    // }

    public function fetchPhone()
    {
        try {
            $stmt = $this->conn->prepare("SELECT 
            p.pd_id AS Product_ID,
            p.pd_name AS Product_Name,
            b.brand_name AS Product_brand,
            c.category_id AS idCategory,
            GROUP_CONCAT(DISTINCT cl.color_name ORDER BY cl.color_name ASC SEPARATOR ', ') AS Colors,
            (
                SELECT GROUP_CONCAT(opt_memory ORDER BY opt_id ASC SEPARATOR ', ')
                FROM app.options
                WHERE opt_color_id = cl.color_id
            ) AS Memory_Options,
            (
                SELECT GROUP_CONCAT(opt_price ORDER BY opt_id ASC SEPARATOR ', ')
                FROM app.options
                WHERE opt_color_id = cl.color_id
            ) AS Price_Options,
            (
                SELECT GROUP_CONCAT(opt_quantity ORDER BY opt_id ASC SEPARATOR ', ')
                FROM app.options
                WHERE opt_color_id = cl.color_id
            ) AS Quantity_Options,
            (
                SELECT GROUP_CONCAT(image_url ORDER BY image_id ASC SEPARATOR ',  ') 
                FROM app.images
                WHERE image_color_id = cl.color_id
            )  AS Image_URLs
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
        GROUP BY 
            p.pd_id, p.pd_name, b.brand_name, c.category_name
        ORDER BY 
            c.category_name ASC, b.brand_name ASC, p.pd_name ASC");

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
                echo json_encode($result); // Trả về dữ liệu dưới dạng JSON
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function fetchPhoneDetail($id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT 
            p.pd_id AS Product_ID,
            p.pd_name AS Product_Name,
            b.brand_name AS Brand,
            c.category_name AS Category,
            cl.color_name AS Color_Name,
            cl.color_name_vn AS Color_Name_Vn,
            cl.color_id AS Color_Id,
            GROUP_CONCAT(DISTINCT i.image_id ORDER BY i.image_id ASC SEPARATOR ', ') AS ImageId,
            GROUP_CONCAT(DISTINCT o.opt_id ORDER BY o.opt_id ASC SEPARATOR ', ') AS Opt,
            (
                SELECT GROUP_CONCAT(opt_memory ORDER BY opt_id ASC SEPARATOR ', ')
                FROM app.options
                WHERE opt_color_id = cl.color_id
            ) AS Memory_Options,
            (
                SELECT GROUP_CONCAT(opt_price ORDER BY opt_id ASC SEPARATOR ', ')
                FROM app.options
                WHERE opt_color_id = cl.color_id
            ) AS Price_Options,
            (
                SELECT GROUP_CONCAT(opt_quantity ORDER BY opt_id ASC SEPARATOR ', ')
                FROM app.options
                WHERE opt_color_id = cl.color_id
            ) AS Quantity_Options,
            (
                SELECT GROUP_CONCAT(image_url ORDER BY image_id ASC SEPARATOR ',  ') 
                FROM app.images
                WHERE image_color_id = cl.color_id
            )  AS Image_Urls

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
        WHERE 
            p.pd_id = :pd_id
        GROUP BY 
            p.pd_id, p.pd_name, b.brand_name, c.category_name, cl.color_name, cl.color_id
        ORDER BY 
            c.category_name ASC, b.brand_name ASC, p.pd_name ASC, cl.color_name ASC
        ");
            $stmt->bindParam(':pd_id', $id);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($result) {
                foreach ($result as &$row) {
                    if (!empty($row['Image_Urls'])) {
                        // Chuyển chuỗi các URL ảnh thành mảng các URL
                        $imageUrls = explode(',  ', $row['Image_Urls']);

                        // Encode each unique image URL separately
                        $base64ImageUrls = [];
                        foreach ($imageUrls as $imageUrl) {
                            $base64ImageUrls[] = base64_encode($imageUrl);
                        }

                        // Sử dụng chuỗi base64 để tạo JSON với các URL ảnh được phân tách bằng dấu phẩy
                        $row['Image_Urls'] = implode(',  ', $base64ImageUrls);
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



    // admin addProduct
    public function addProduct($product, $color, $productDetail, $imageData)
    {
        try {
            $stmt = $this->conn->prepare('INSERT INTO app.products (products.pd_name, products.pd_brand_id) VALUES(:productName, :brand)');
            $stmt->bindParam(':productName', $product['productName']);
            $stmt->bindParam(':brand', $product['brand']);
            $stmt->execute();
            $rowCount = $stmt->rowCount();

            $pdId = $this->conn->lastInsertId();


            $stmt1 = $this->conn->prepare('INSERT INTO app.colors (colors.color_pd_id, colors.color_name, colors.color_name_vn) VALUES(:pdId, :colorName, :colorNameVn)');
            $stmt1->bindParam(':pdId', $pdId);
            $stmt1->bindParam(':colorName', $color['name']);
            $stmt1->bindParam(':colorNameVn', $color['nameVn']);
            $stmt1->execute();
            $rowCount1 = $stmt1->rowCount();
            $colorId = $this->conn->lastInsertId();

            foreach ($imageData as $image) {
                $imageUrl = base64_decode($image);
                $stmt3 = $this->conn->prepare('INSERT INTO app.images (image_color_id, image_url) VALUES(:colorId, :imageUrl)');
                $stmt3->bindParam(':colorId', $colorId);
                $stmt3->bindParam(':imageUrl', $imageUrl);
                $stmt3->execute();
            }

            for ($i = 0; $i < count($productDetail['memoryOptions']); $i++) {
                $memory =  intval($productDetail['memoryOptions'][$i]);
                $price = doubleval($productDetail['priceOptions'][$i]);
                $quantity =  intval($productDetail['quantityOptions'][$i]);
                $stmt2 = $this->conn->prepare('INSERT INTO app.options (opt_color_id, opt_memory, opt_price, opt_quantity) VALUES(:colorId, :memory, :price, :quantity)');
                $stmt2->bindParam(':colorId', $colorId);
                $stmt2->bindParam(':memory', $memory);
                $stmt2->bindParam(':price', $price);
                $stmt2->bindParam(':quantity', $quantity);
                $stmt2->execute();
            }
            $rowCount2 = $stmt2->rowCount();



            if ($rowCount > 0 && $rowCount1 > 0 && $rowCount2 > 0) {
                header('Content-Type: application/json');
                echo json_encode(array("message" => "Thêm sản phẩm thành công"));
            } else {
                echo json_encode(array("message" => "Not added product"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }


    // admin them toan bo thong tin của sản phẩm ngoại trừ config 
    public function addProductName($pdId, $color, $productDetail, $imageData)
    {
        try {
            $stmt1 = $this->conn->prepare('INSERT INTO app.colors (colors.color_pd_id, colors.color_name, colors.color_name_vn) VALUES(:pdId, :colorName, :colorNameVn)');
            $stmt1->bindParam(':pdId', $pdId);
            $stmt1->bindParam(':colorName', $color['name']);
            $stmt1->bindParam(':colorNameVn', $color['nameVn']);
            $stmt1->execute();
            $rowCount1 = $stmt1->rowCount();
            $colorId = $this->conn->lastInsertId();

            foreach ($imageData as $image) {
                $imageUrl = base64_decode($image);
                $stmt3 = $this->conn->prepare('INSERT INTO app.images (image_color_id, image_url) VALUES(:colorId, :imageUrl)');
                $stmt3->bindParam(':colorId', $colorId);
                $stmt3->bindParam(':imageUrl', $imageUrl);
                $stmt3->execute();
            }

            for ($i = 0; $i < count($productDetail['memoryOptions']); $i++) {
                $memory =  intval($productDetail['memoryOptions'][$i]);
                $price = doubleval($productDetail['priceOptions'][$i]);
                $quantity =  intval($productDetail['quantityOptions'][$i]);
                $stmt2 = $this->conn->prepare('INSERT INTO app.options (opt_color_id, opt_memory, opt_price, opt_quantity) VALUES(:colorId, :memory, :price, :quantity)');
                $stmt2->bindParam(':colorId', $colorId);
                $stmt2->bindParam(':memory', $memory);
                $stmt2->bindParam(':price', $price);
                $stmt2->bindParam(':quantity', $quantity);
                $stmt2->execute();
            }
            //$rowCount2 = $stmt2->rowCount();

            if ($rowCount1 > 0) {
                header('Content-Type: application/json');
                echo json_encode(array("message" => "Thêm sản phẩm thành công"));
            } else {
                echo json_encode(array("message" => "Not added product"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function updateProductName($name, $pdId)
    {
        try {
            $stmt = $this->conn->prepare(
                'UPDATE app.products SET pd_name=:name WHERE pd_id=:pdId'
            );
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':pdId', $pdId);

            if ($stmt->execute()) {
                header('Content-Type: application/json');
                echo json_encode(array("message" => "Cap nhat thanh cong"));
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function editProduct($product, $image)
    {
        try {
            $stmt1 = $this->conn->prepare('UPDATE app.colors set color_name=:colorName, color_name_vn=:colorNameVn WHERE color_id=:colorId');
            $stmt1->bindParam(':colorName', $product['colorName']);
            $stmt1->bindParam(':colorNameVn', $product['colorNameVn']);
            //      $stmt1->bindParam(':pdId', $pdId);
            $stmt1->bindParam(':colorId', $product['colorId']);
            $stmt1->execute();
            $rowCount1 = $stmt1->rowCount();

            // foreach ($imageData as $image) {
            //     $imageUrl = base64_decode($image);
            //     foreach ($product['imageId'] as $product) {
            //     }
            //     $stmt3 = $this->conn->prepare('UPDATE app.images SET image_url=:imageUrl where ');
            //     $stmt3->bindParam(':colorId', $product['colorId']);
            //     $stmt3->bindParam(':imageUrl', $imageUrl);
            //     $stmt3->execute();
            // }

            for ($i = 0; $i < count($product['imageId']); $i++) {
                $imageId = $product['imageId'][$i];
                $imageUrl = base64_decode($image[$i]);
                $stmt3 = $this->conn->prepare('UPDATE app.images SET image_url=:imageUrl WHERE image_id=:imageId');
                $stmt3->bindParam(':imageUrl', $imageUrl);
                $stmt3->bindParam(':imageId', $imageId);
                $stmt3->execute();
            }

            for ($i = 0; $i < count($product['opt']); $i++) {
                $opt = $product['opt'][$i];
                $memory =  intval($product['memoryOptions'][$i]);
                $price = doubleval($product['priceOptions'][$i]);
                $quantity =  intval($product['quantityOptions'][$i]);
                $stmt2 = $this->conn->prepare('UPDATE app.options set opt_memory=:memory, opt_price=:price, opt_quantity=:quantity WHERE opt_id=:opt');
                $stmt2->bindParam(':memory', $memory);
                $stmt2->bindParam(':price', $price);
                $stmt2->bindParam(':quantity', $quantity);
                $stmt2->bindParam(':opt', $opt);
                $stmt2->execute();
            }
            $rowCount2 = $stmt2->rowCount();

            if ($rowCount1 > 0  && $rowCount2 > 0) {
                header('Content-Type: application/json');
                echo json_encode(array("message" => "Thêm sản phẩm thành công"));
            } else {
                echo json_encode(array("message" => "Not added product"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function removeProduct($product, $countColor, $pdId)
    {
        try {
            // xoa anh
            $colorId = $product['colorId'];
            for ($i = 0; $i < count($product['imageId']); $i++) {
                $stmt = $this->conn->prepare(
                    'DELETE FROM app.images where image_color_id=:colorId'
                );
                $stmt->bindParam(':colorId', $colorId);
                $stmt->execute();
            }

            for ($i = 0; $i < count($product['opt']); $i++) {
                $stmt = $this->conn->prepare(
                    'DELETE FROM app.options where opt_color_id=:colorId'
                );
                $stmt->bindParam(':colorId', $colorId);
                $stmt->execute();
            }

            $stmt = $this->conn->prepare(
                'DELETE FROM app.colors where color_id=:colorId'
            );
            $stmt->bindParam(':colorId', $colorId);
            $stmt->execute();

            if ($countColor == 1) {
                $stmt1 = $this->conn->prepare(
                    'DELETE FROM app.config where config_pd_id=:pdId'
                );
                $stmt1->bindParam(':pdId', $pdId);
                $stmt1->execute();

                $stmt2 = $this->conn->prepare(
                    'DELETE FROM app.products where pd_id=:pdId'
                );
                $stmt2->bindParam(':pdId', $pdId);
                $stmt2->execute();

                $stmt3 = $this->conn->prepare(
                    'DELETE FROM app.favorite where fav_pd_id=:pdId'
                );
                $stmt3->bindParam(':pdId', $pdId);
                $stmt3->execute();
            }


            // if ($stmt->execute()) {
            //     header('Content-Type: application/json');
            //     echo json_encode(array("message" => "Cap nhat thanh cong"));
            // } else {
            //     echo json_encode(array("message" => "No data found"));
            // }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    // category 
    public function addCategory($name)
    {
        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO app.category(category.category_name) VALUES (:name)'
            );
            $stmt->bindParam(':name', $name);
            if ($stmt->execute()) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(array("message" => "true"));
            } else {
                echo json_encode(array("message" => "false"));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function removeCategory($id)
    {
        try {
            $stmt = $this->conn->prepare(
                'DELETE FROM app.category WHERE category.category_id=:id'
            );
            $stmt->bindParam(':id', $id);
            if ($stmt->execute()) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode(array("message" => "true"));
            } else {
                echo json_encode(array("message" => "false"));
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array("error" => $e->getMessage()));
        }
    }
}

// Xử lý yêu cầu từ ứng dụng Flutter
$product = new Product($conn);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET["name"]) && $_GET["name"]  === "category") {
        $product->fetchCategory();
    }
    if (isset($_GET["name"]) && $_GET["name"] === "phone") {
        $product->fetchPhone();
    }
    if (isset($_GET["product_id"])) {
        $product->fetchPhoneDetail($_GET["product_id"]);
    }
    if (isset($_GET["removeCategory"])) {
        $product->removeCategory($_GET["id"]);
    }


    // if (isset($_GET["product_id"]) && isset($_GET["color"])) {
    //     $product->fetchColorPhoneDetail($_GET["product_id"], ($_GET["color"]));
    // }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data["product"]) && isset($data["color"]) && isset($data["productDetail"]) && $data['imageData']) {
        $product->addProduct($data["product"], $data["color"], $data["productDetail"], $data["imageData"]);
    }

    if (isset($data["pdId"]) && isset($data["color"]) && isset($data["productDetail"]) && $data['imageData']) {
        $product->addProductName($data["pdId"], $data["color"], $data["productDetail"], $data["imageData"]);
    }

    if (isset($data['name']) && isset($data['pdId'])) {
        $product->updateProductName($data['name'], $data['pdId']);
    }

    if (isset($data['product']) && isset($data['image'])) {
        $product->editProduct($data['product'], $data['image']);
    }
    if (isset($data["removeColor"]) && isset($data["countColor"])  && isset($data['pdId'])) {
        $product->removeProduct($data["removeColor"], $data["countColor"], $data['pdId']);
    }

    if (isset($data["nameCategory"])) {
        $product->addCategory($data["nameCategory"]);
    }
} else { // Trả về thông báo lỗi nếu dữ liệu không đúng định dạng
    echo json_encode(array("message" => "Invalid data format"));
}

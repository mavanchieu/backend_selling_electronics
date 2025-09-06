<?php

include '../dbconnect.php';

class Config
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function fetchConfig($pdId)
    {
        try {
            $stmt = $this->conn->prepare(
                'SELECT * FROM app.config c join app.products p on c.config_pd_id=p.pd_id where c.config_pd_id=:pdId'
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
    public function addConfig($config)
    {
        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO app.config(config_screen, config_chip, config_ram, config_camera_front,config_camera_rear, config_pin, config_jackphone, config_bluetooth, config_opsystem, config_pd_id ) 
                VALUES(:screen, :chip, :ram, :frontCamera, :rearCamera, :pin, :jackphone, :bluetooth, :opSystem, :pdId)'
            );
            $stmt->bindParam(':screen', $config['screen']);
            $stmt->bindParam(':chip', $config['chip']);
            $stmt->bindParam(':ram', $config['ram']);
            $stmt->bindParam(':frontCamera', $config['frontCamera']);
            $stmt->bindParam(':rearCamera',  $config['rearCamera']);
            $stmt->bindParam(':pin', $config['pin']);
            $stmt->bindParam(':jackphone',  $config['jackphone']);
            $stmt->bindParam(':bluetooth', $config['bluetooth']);
            $stmt->bindParam(':opSystem', $config['opSystem']);
            $stmt->bindParam(':pdId', $config['pdId']);
            if ($stmt->execute()) {
                header('Content-Type: application/json');
                echo json_encode(array("message" => "No data found"));
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }

    public function updateConfig($config)
    {
        try {
            $stmt = $this->conn->prepare(
                'UPDATE app.config SET config_screen=:screen, config_chip=:chip, config_ram=:ram, config_camera_front=:frontCamera, 
                config_camera_rear=:rearCamera, config_pin=:pin, config_jackphone=:jackphone, config_bluetooth=:bluetooth, config_opsystem=:opSystem, config_pd_id=:pdId WHERE config_pd_id=:pdId'
            );
            $stmt->bindParam(':screen', $config['screen']);
            $stmt->bindParam(':chip', $config['chip']);
            $stmt->bindParam(':ram', $config['ram']);
            $stmt->bindParam(':frontCamera', $config['frontCamera']);
            $stmt->bindParam(':rearCamera',  $config['rearCamera']);
            $stmt->bindParam(':pin', $config['pin']);
            $stmt->bindParam(':jackphone',  $config['jackphone']);
            $stmt->bindParam(':bluetooth', $config['bluetooth']);
            $stmt->bindParam(':opSystem', $config['opSystem']);
            $stmt->bindParam(':pdId', $config['pdId']);
            if ($stmt->execute()) {
                header('Content-Type: application/json');
                echo json_encode(array("message" => "Cap nhat thanh"));
            } else {
                echo json_encode(array("message" => "No data found"));
            }
        } catch (PDOException $e) {
            echo json_encode(array("error" => $e->getMessage()));
        }
    }
}

$config = new Config($conn);
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['fetchConfig'])) {
        $config->fetchConfig($_GET['pdId']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['config'])) {
        $config->addConfig($data['config']);
    }
    if (isset($data['updateConfig'])) {
        $config->updateConfig($data['updateConfig']);
    }
}

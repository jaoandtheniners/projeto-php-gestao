<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../controllers/AuthController.php";

$db = (new Database())->getConnection();
$controller = new AuthController($db);

$dados = json_decode(file_get_contents("php://input"), true);
$controller->login($dados);

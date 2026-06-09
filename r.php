<?php

include "baza.php";

$id = $_GET["u"] ?? null;

if ($id == null) {
    http_response_code(404);
    die();
}

$sql = "SELECT redirect FROM `urls` WHERE `id` = '$id'";
$query = $conn->query($sql);
$result = $query->fetch();
$redirect = $result["redirect"];

header("Location: $redirect");
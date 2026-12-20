<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "marma_management_system");
if ($conn->connect_error) {
  http_response_code(500);
  die(json_encode(["error" => $conn->connect_error]));
}
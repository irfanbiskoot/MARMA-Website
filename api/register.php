<?php
require "db.php";
$d = json_decode(file_get_contents("php://input"), true);
$hash = password_hash($d["password"], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO PATIENT
  (PatientName, PatientIC, PatientPhoneNum, PatientEmail, PatientPassword, PatientAdmissionDate, PatientStatus)
  VALUES (?, ?, ?, ?, ?, CURDATE(), 'Active')");
$stmt->bind_param("sssss", $d["name"], $d["ic"], $d["phone"], $d["email"], $hash);

if ($stmt->execute()) {
  echo json_encode(["success" => true, "id" => $conn->insert_id]);
} else {
  http_response_code(400);
  echo json_encode(["error" => $stmt->error]);
}
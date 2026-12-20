<?php
require "db.php";
$d = json_decode(file_get_contents("php://input"), true);

foreach (["PATIENT" => "patient", "STAFF" => "staff"] as $table => $role) {
  $p = $role === "patient" ? "Patient" : "Staff";
  $stmt = $conn->prepare("SELECT {$p}ID, {$p}Name, {$p}Email, {$p}IC, {$p}PhoneNum, {$p}Password FROM $table WHERE {$p}Email = ?");
  $stmt->bind_param("s", $d["email"]);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_row();

  if ($row && password_verify($d["password"], $row[5])) {
    echo json_encode(["success" => true, "user" => [
      "id" => ($role === "patient" ? "MRM-P" : "MRM-S") . str_pad($row[0], 3, "0", STR_PAD_LEFT),
      "name" => $row[1], "email" => $row[2], "ic" => $row[3], "phone" => $row[4],
      "role" => $role, "avatar" => "", "medicalNotes" => ""
    ]]);
    exit;
  }
}
echo json_encode(["success" => false]);
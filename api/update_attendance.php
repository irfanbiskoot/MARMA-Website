<?php
require "db.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$d = json_decode(file_get_contents("php://input"), true);

try {
  $q = $conn->prepare("SELECT ProgramID FROM PROGRAM WHERE ProgramName = ? AND ProgramDate = ? LIMIT 1");
  $q->bind_param("ss", $d["programName"], $d["programDate"]);
  $q->execute();
  $prog = $q->get_result()->fetch_row();
  if (!$prog) throw new Exception("Program not found in database");

  $u = $conn->prepare("UPDATE REGISTRATION SET AttendanceStatus = ?
    WHERE ProgramID = ? AND PatientID = (SELECT PatientID FROM PATIENT WHERE PatientEmail = ? LIMIT 1)");
  $updated = 0;
  foreach ($d["records"] as $r) {
    $u->bind_param("sis", $r["attendance"], $prog[0], $r["email"]);
    $u->execute();
    $updated += $u->affected_rows;
  }
  echo json_encode(["success" => true, "updated" => $updated]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode(["error" => $e->getMessage()]);
}
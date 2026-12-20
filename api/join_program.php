<?php
require "db.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$d = json_decode(file_get_contents("php://input"), true);

try {
  // find patient by email
  $q = $conn->prepare("SELECT PatientID FROM PATIENT WHERE PatientEmail = ? LIMIT 1");
  $q->bind_param("s", $d["email"]);
  $q->execute();
  $pat = $q->get_result()->fetch_row();
  if (!$pat) throw new Exception("Patient not found in database");

  // find program by name + date, and its staff
  $q = $conn->prepare("SELECT ProgramID, StaffID FROM PROGRAM WHERE ProgramName = ? AND ProgramDate = ? LIMIT 1");
  $q->bind_param("ss", $d["programName"], $d["programDate"]);
  $q->execute();
  $prog = $q->get_result()->fetch_row();
  if (!$prog) throw new Exception("Program not found in database");

  $conn->begin_transaction();

  $r = $conn->prepare("INSERT INTO REGISTRATION
    (RegistrationDate, RegistrationStatus, AttendanceStatus, ProgramID, PatientID)
    VALUES (CURDATE(), 'Confirmed', 'Attended', ?, ?)");
  $r->bind_param("ii", $prog[0], $pat[0]);
  $r->execute();
  $regId = $conn->insert_id;

  if ($d["fee"] > 0) {
    $p = $conn->prepare("INSERT INTO PAYMENT
      (PaymentMethod, PaymentAmount, PaymentDate, StaffID, RegistrationID, PaymentStatus)
      VALUES (?, ?, CURDATE(), ?, ?, 'Paid')");
    $p->bind_param("sdii", $d["paymentMethod"], $d["fee"], $prog[1], $regId);
    $p->execute();
  }

  $conn->commit();
  echo json_encode(["success" => true, "id" => $regId]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode(["error" => $e->getMessage()]);
}
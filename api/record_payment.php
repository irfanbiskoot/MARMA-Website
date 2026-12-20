<?php
require "db.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$d = json_decode(file_get_contents("php://input"), true);

try {
  $q = $conn->prepare("SELECT PatientID FROM PATIENT WHERE PatientEmail = ? LIMIT 1");
  $q->bind_param("s", $d["patientEmail"]);
  $q->execute();
  $pat = $q->get_result()->fetch_row();
  if (!$pat) throw new Exception("Patient not found in database");

  $q = $conn->prepare("SELECT ProgramID FROM PROGRAM WHERE ProgramName = ? AND ProgramDate = ? LIMIT 1");
  $q->bind_param("ss", $d["programName"], $d["programDate"]);
  $q->execute();
  $prog = $q->get_result()->fetch_row();
  if (!$prog) throw new Exception("Program not found in database");

  $q = $conn->prepare("SELECT StaffID FROM STAFF WHERE StaffEmail = ? LIMIT 1");
  $q->bind_param("s", $d["staffEmail"]);
  $q->execute();
  $staff = $q->get_result()->fetch_row();
  if (!$staff) throw new Exception("Staff not found in database");

  $conn->begin_transaction();

  // registration: find or create
  $q = $conn->prepare("SELECT RegistrationID FROM REGISTRATION WHERE PatientID = ? AND ProgramID = ? LIMIT 1");
  $q->bind_param("ii", $pat[0], $prog[0]);
  $q->execute();
  $reg = $q->get_result()->fetch_row();
  if ($reg) {
    $regId = $reg[0];
  } else {
    $r = $conn->prepare("INSERT INTO REGISTRATION (RegistrationDate, RegistrationStatus, AttendanceStatus, ProgramID, PatientID)
      VALUES (?, 'Confirmed', 'Attended', ?, ?)");
    $r->bind_param("sii", $d["date"], $prog[0], $pat[0]);
    $r->execute();
    $regId = $conn->insert_id;
  }

  // payment: update or create
  $q = $conn->prepare("SELECT PaymentID FROM PAYMENT WHERE RegistrationID = ? LIMIT 1");
  $q->bind_param("i", $regId);
  $q->execute();
  $pay = $q->get_result()->fetch_row();
  if ($pay) {
    $s = $conn->prepare("UPDATE PAYMENT SET PaymentMethod = ?, PaymentAmount = ?, PaymentDate = ?, StaffID = ?, PaymentStatus = ? WHERE PaymentID = ?");
    $s->bind_param("sdsisi", $d["method"], $d["fee"], $d["date"], $staff[0], $d["status"], $pay[0]);
  } else {
    $s = $conn->prepare("INSERT INTO PAYMENT (PaymentMethod, PaymentAmount, PaymentDate, StaffID, RegistrationID, PaymentStatus)
      VALUES (?, ?, ?, ?, ?, ?)");
    $s->bind_param("sdsiis", $d["method"], $d["fee"], $d["date"], $staff[0], $regId, $d["status"]);
  }
  $s->execute();

  $conn->commit();
  echo json_encode(["success" => true]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode(["error" => $e->getMessage()]);
}
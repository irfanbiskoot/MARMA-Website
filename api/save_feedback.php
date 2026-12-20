<?php
require "db.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$d = json_decode(file_get_contents("php://input"), true);

try {
  $q = $conn->prepare("SELECT PatientID FROM PATIENT WHERE PatientEmail = ? LIMIT 1");
  $q->bind_param("s", $d["email"]);
  $q->execute();
  $pat = $q->get_result()->fetch_row();
  if (!$pat) throw new Exception("Patient not found in database");

  $q = $conn->prepare("SELECT ProgramID FROM PROGRAM WHERE ProgramName = ? AND ProgramDate = ? LIMIT 1");
  $q->bind_param("ss", $d["programName"], $d["programDate"]);
  $q->execute();
  $prog = $q->get_result()->fetch_row();
  if (!$prog) throw new Exception("Program not found in database");

  $q = $conn->prepare("SELECT FeedbackID FROM FEEDBACK WHERE PatientID = ? AND ProgramID = ? LIMIT 1");
  $q->bind_param("ii", $pat[0], $prog[0]);
  $q->execute();
  $fb = $q->get_result()->fetch_row();

  if ($fb) {
    $s = $conn->prepare("UPDATE FEEDBACK SET FeedbackRating = ?, FeedbackComments = ?, FeedbackDate = CURDATE() WHERE FeedbackID = ?");
    $s->bind_param("dsi", $d["rating"], $d["comment"], $fb[0]);
  } else {
    $s = $conn->prepare("INSERT INTO FEEDBACK (PatientID, ProgramID, FeedbackRating, FeedbackComments, FeedbackDate) VALUES (?, ?, ?, ?, CURDATE())");
    $s->bind_param("iids", $pat[0], $prog[0], $d["rating"], $d["comment"]);
  }
  $s->execute();
  echo json_encode(["success" => true]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode(["error" => $e->getMessage()]);
}
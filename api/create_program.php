<?php
require "db.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$d = json_decode(file_get_contents("php://input"), true);

// "John Doe (STF-101)" -> "John Doe"
$staffName = trim(preg_replace('/\s*\(.*\)$/', '', $d["staffInCharge"]));
$s = $conn->prepare("SELECT StaffID FROM STAFF WHERE StaffName = ? LIMIT 1");
$s->bind_param("s", $staffName);
$s->execute();
$row = $s->get_result()->fetch_row();
if (!$row) { http_response_code(400); die(json_encode(["error" => "Staff not found"])); }
$staffId = $row[0];

$conn->begin_transaction();
try {
  $p = $conn->prepare("INSERT INTO PROGRAM
    (ProgramName, ProgramDate, ProgramTime, ProgramDescription, ProgramType, ProgramFee, StaffID)
    VALUES (?,?,?,?,?,?,?)");
  $p->bind_param("sssssdi", $d["name"], $d["date"], $d["time"], $d["description"], $d["format"], $d["fee"], $staffId);
  $p->execute();
  $pid = $conn->insert_id;

  if ($d["format"] === "Online") {
    $o = $conn->prepare("INSERT INTO ONLINE (ProgramID, PlatformName, MeetingJoinURL, MeetingID) VALUES (?,?,?,?)");
    $o->bind_param("isss", $pid, $d["platform"], $d["url"], $d["meetingId"]);
    $o->execute();
  } else {
    $o = $conn->prepare("INSERT INTO PHYSICAL (ProgramID, VenueAddress, VenueCapacity, VenueFacilities) VALUES (?,?,?,?)");
    $o->bind_param("isis", $pid, $d["venue"], $d["capacity"], $d["facilities"]);
    $o->execute();
  }
  $conn->commit();
  echo json_encode(["success" => true, "id" => $pid]);
} catch (Exception $e) {
  $conn->rollback();
  http_response_code(400);
  echo json_encode(["error" => $e->getMessage()]);
}
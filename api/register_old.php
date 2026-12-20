<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../includes/UserRepository.php';
header('Content-Type: application/json');

function fail(string $msg, int $code = 422): never {
  http_response_code($code);
  echo json_encode(['ok' => false, 'message' => $msg]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Method not allowed', 405);
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) fail('Invalid session token. Please reload the page.', 403);

$phone    = preg_replace('/[^\d+]/', '', trim($_POST['phone'] ?? ''));
$name     = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$ic       = trim($_POST['ic'] ?? '');

if (!preg_match('/^\+60\d{8,10}$/', $phone)) fail('Enter a valid phone number starting with +60.');
if ($name === '' || mb_strlen($name) > 100) fail('Enter your full name.');
if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) fail('Username must be 3-30 letters, numbers, . or _');
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{12,20}$/', $password)) fail('Password does not meet the requirements.');
if (!preg_match('/^\d{6}-\d{2}-\d{4}$/', $ic)) fail('Enter your IC number as 000000-00-0000.');

$repo = get_user_repository();
if ($repo->usernameExists($username)) fail('That username is taken.');

$user = $repo->create([
  'phone' => $phone, 'full_name' => $name, 'username' => $username,
  'ic' => $ic, 'password_hash' => password_hash($password, PASSWORD_DEFAULT),
]);
echo json_encode(['ok' => true, 'next_step' => 2, 'username' => $user['username']]);

<?php
require_once __DIR__ . '/config.php';

ensure_students_table();
$pdo = getPDO();

// Simple helper to redirect with status
function redirect_with($params = []) {
	$qs = http_build_query($params);
	header('Location: index.php' . ($qs ? ('?' . $qs) : ''));
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	redirect_with(['error' => 'Invalid request method']);
}

$required = ['fullName','sex','age','address','year','semester','department','course','courseCode','registrationNumber','password','confirmPassword'];
foreach ($required as $r) {
	if (empty($_POST[$r]) && $_POST[$r] !== '0') {
		redirect_with(['error' => 'Missing field: ' . $r]);
	}
}

$fullName = trim($_POST['fullName']);
$sex = trim($_POST['sex']);
$age = (int)$_POST['age'];
$address = trim($_POST['address']);
$year = trim($_POST['year']);
$semester = trim($_POST['semester']);
$department = trim($_POST['department']);
$course = trim($_POST['course']);
$courseCode = trim($_POST['courseCode']);
$registrationNumber = trim($_POST['registrationNumber']);
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];

if ($password !== $confirmPassword) {
	redirect_with(['error' => 'Passwords do not match']);
}

// Basic validation
if (!filter_var($registrationNumber, FILTER_SANITIZE_STRING) || strlen($registrationNumber) < 3) {
	redirect_with(['error' => 'Registration number invalid']);
}

try {
	// Check duplicate registration number
	$stmt = $pdo->prepare('SELECT id FROM students WHERE registration_number = :reg LIMIT 1');
	$stmt->execute([':reg' => $registrationNumber]);
	if ($stmt->fetch()) {
		redirect_with(['status' => 'exists']);
	}

	$hash = password_hash($password, PASSWORD_DEFAULT);
	$ins = $pdo->prepare('INSERT INTO students (full_name, sex, age, address, year, semester, department, course, course_code, registration_number, password_hash) VALUES (:full_name, :sex, :age, :address, :year, :semester, :department, :course, :course_code, :registration_number, :password_hash)');
	$ins->execute([
		':full_name' => $fullName,
		':sex' => $sex,
		':age' => $age,
		':address' => $address,
		':year' => $year,
		':semester' => $semester,
		':department' => $department,
		':course' => $course,
		':course_code' => $courseCode,
		':registration_number' => $registrationNumber,
		':password_hash' => $hash,
	]);

	redirect_with(['status' => 'success']);
} catch (Exception $e) {
	redirect_with(['error' => substr($e->getMessage(), 0, 200)]);
}


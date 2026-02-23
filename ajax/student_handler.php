<?php
// =============================================
// 📁 ajax/student_handler.php
// AJAX requests handle karo
// jQuery frontend se yahan request aati hai
// =============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Student.php';

// POST action check karo
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Student object banao (Dependency Injection - $conn inject karo)
$student = new Student($conn);

switch ($action) {

    // =============================================
    // 📋 GET ALL Students
    // =============================================
    case 'get_all':
        $data = $student->getWithPayments();
        echo json_encode(['success' => true, 'data' => $data]);
        break;

    // =============================================
    // 📊 GET Stats
    // =============================================
    case 'get_stats':
        echo json_encode(['success' => true, 'data' => $student->getStats()]);
        break;

    // =============================================
    // ➕ CREATE Student
    // =============================================
    case 'create':
        $result = $student->create([
            'name'       => trim($_POST['name'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'course'     => trim($_POST['course'] ?? ''),
            'grade'      => trim($_POST['grade'] ?? 'C'),
            'fees_paid'  => floatval($_POST['fees_paid'] ?? 0),
            'total_fees' => floatval($_POST['total_fees'] ?? 50000),
        ]);
        echo json_encode($result);
        break;

    // =============================================
    // 📖 GET Single Student
    // =============================================
    case 'get_one':
        $id = intval($_GET['id'] ?? 0);
        $data = $student->getById($id);
        if ($data) {
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Student nahi mila!']);
        }
        break;

    // =============================================
    // ✏️ UPDATE Student
    // =============================================
    case 'update':
        $id = intval($_POST['id'] ?? 0);
        $result = $student->update($id, [
            'name'       => trim($_POST['name'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'course'     => trim($_POST['course'] ?? ''),
            'grade'      => trim($_POST['grade'] ?? 'C'),
            'fees_paid'  => floatval($_POST['fees_paid'] ?? 0),
            'total_fees' => floatval($_POST['total_fees'] ?? 50000),
        ]);
        echo json_encode($result);
        break;

    // =============================================
    // 🗑️ DELETE Student
    // =============================================
    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        if ($student->delete($id)) {
            echo json_encode(['success' => true, 'message' => 'Student delete ho gaya! 🗑️']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Delete nahi hua!']);
        }
        break;

    // =============================================
    // 🔍 SEARCH Students
    // =============================================
    case 'search':
        $keyword = trim($_GET['keyword'] ?? '');
        $results = $student->search('name', $keyword);
        echo json_encode(['success' => true, 'data' => $results]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action!']);
}
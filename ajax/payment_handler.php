<?php
// =============================================
// 📁 ajax/payment_handler.php
// 🎭 POLYMORPHISM DEMO - Same function naam, alag behavior
// =============================================

header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Payment.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // =============================================
    // 💰 PROCESS PAYMENT - Polymorphism in action!
    // =============================================
    case 'process':
        $method    = $_POST['method']     ?? '';
        $studentId = intval($_POST['student_id'] ?? 0);
        $amount    = floatval($_POST['amount'] ?? 0);

        if (!$method || !$studentId || $amount <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid payment data!']);
            break;
        }

        try {
            // 🏭 Factory se sahi payment object banao
            // UPI doge to UPIPayment, Card doge to CardPayment...
            $payment = PaymentFactory::create($method, $conn);

            // 🎭 POLYMORPHISM: Ek hi function call - alag alag behavior!
            $result = $payment->processPayment($studentId, $amount);

            echo json_encode($result);

        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // =============================================
    // 📜 GET Student Payments History
    // =============================================
    case 'history':
        $studentId = intval($_GET['student_id'] ?? 0);
        $upi = new UPIPayment($conn); // Any payment class works (they share getStudentPayments)
        $payments = $upi->getStudentPayments($studentId);
        echo json_encode(['success' => true, 'data' => $payments]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action!']);
}
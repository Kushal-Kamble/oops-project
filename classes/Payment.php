<?php
// =============================================
// 📁 classes/Payment.php
//
// 🧱 OOPS PILLAR 4: POLYMORPHISM
//    - processPayment() - same function naam
//    - But UPI, Card, Cash - alag alag behavior!
//    - Abstract class = Blueprint (direct use nahi ho sakti)
//
// 🧱 OOPS PILLAR 3: INHERITANCE  
//    - UPIPayment, CardPayment, CashPayment
//    - Sab Payment se inherit karte hain
// =============================================

require_once __DIR__ . '/BaseModel.php';

// =============================================
// 🎭 ABSTRACT CLASS - Blueprint / Contract
// =============================================
abstract class Payment extends BaseModel {

    protected $table = 'payments';

    // ✅ ABSTRACT METHOD = Must implement karna padega child class ko
    // Polymorphism yahan hai - same naam, alag behavior
    abstract public function processPayment(int $studentId, float $amount): array;

    // ✅ ABSTRACT: Receipt format bhi alag hogi
    abstract public function generateReceipt(array $paymentData): string;

    // =============================================
    // ✅ COMMON method - Sab child classes share karenge
    // (Inheritance benefit!)
    // =============================================
    protected function savePayment(int $studentId, float $amount, string $method, string $reference, string $status): array {
        // Payment record save karo
        $stmt = $this->getConn()->prepare(
            "INSERT INTO payments (student_id, amount, method, reference, status) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("idsss", $studentId, $amount, $method, $reference, $status);

        if (!$stmt->execute()) {
            return ['success' => false, 'message' => 'Payment save nahi hui!'];
        }

        $paymentId = $this->getConn()->insert_id;

        // Student ka fees_paid update karo
        if ($status === 'success') {
            $this->getConn()->prepare(
                "UPDATE students SET fees_paid = fees_paid + ? WHERE id = ?"
            )->execute() ?: $this->getConn()->query(
                "UPDATE students SET fees_paid = fees_paid + {$amount} WHERE id = {$studentId}"
            );

            $update = $this->getConn()->prepare(
                "UPDATE students SET fees_paid = fees_paid + ? WHERE id = ?"
            );
            $update->bind_param("di", $amount, $studentId);
            $update->execute();
        }

        return [
            'success'    => true,
            'payment_id' => $paymentId,
            'message'    => "Payment successful! ID: #{$paymentId}"
        ];
    }

    // Student ke saare payments laao
    public function getStudentPayments(int $studentId): array {
        $stmt = $this->getConn()->prepare(
            "SELECT * FROM payments WHERE student_id = ? ORDER BY paid_at DESC"
        );
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

// =============================================
// 💳 UPI Payment - POLYMORPHISM EXAMPLE 1
// =============================================
class UPIPayment extends Payment {

    // 🎭 POLYMORPHISM: UPI ka apna logic
    public function processPayment(int $studentId, float $amount): array {
        // UPI specific validation
        $upiRef = 'UPI-' . strtoupper(uniqid());

        // Simulate UPI processing (real mein API call hogi)
        $success = true; // Assume success

        if ($success) {
            $result = $this->savePayment($studentId, $amount, 'upi', $upiRef, 'success');
            $result['method'] = 'UPI';
            $result['reference'] = $upiRef;
            $result['icon'] = '📱';
            return $result;
        }

        return ['success' => false, 'message' => 'UPI payment fail!'];
    }

    // 🎭 POLYMORPHISM: UPI receipt format
    public function generateReceipt(array $data): string {
        return "📱 UPI RECEIPT | Ref: {$data['reference']} | ₹{$data['amount']} | " . date('d M Y H:i');
    }
}

// =============================================
// 💳 Card Payment - POLYMORPHISM EXAMPLE 2
// =============================================
class CardPayment extends Payment {

    // 🎭 POLYMORPHISM: Card ka alag logic
    public function processPayment(int $studentId, float $amount): array {
        $cardRef = 'CARD-' . strtoupper(uniqid());

        // Card specific: Extra charges (2% processing fee)
        $processingFee = $amount * 0.02;
        $totalAmount   = $amount; // Student sirf amount deta hai, fee bank leta hai

        $result = $this->savePayment($studentId, $totalAmount, 'card', $cardRef, 'success');
        $result['method']         = 'Credit/Debit Card';
        $result['reference']      = $cardRef;
        $result['processing_fee'] = $processingFee;
        $result['icon']           = '💳';
        return $result;
    }

    // 🎭 POLYMORPHISM: Card receipt format (alag!)
    public function generateReceipt(array $data): string {
        return "💳 CARD RECEIPT | Auth: {$data['reference']} | ₹{$data['amount']} | " . date('d M Y H:i');
    }
}

// =============================================
// 💵 Cash Payment - POLYMORPHISM EXAMPLE 3
// =============================================
class CashPayment extends Payment {

    // 🎭 POLYMORPHISM: Cash ka alag logic
    public function processPayment(int $studentId, float $amount): array {
        $cashRef = 'CASH-' . date('YmdHis');

        // Cash me instant record
        $result = $this->savePayment($studentId, $amount, 'cash', $cashRef, 'success');
        $result['method']    = 'Cash';
        $result['reference'] = $cashRef;
        $result['note']      = 'Please keep physical receipt safe!';
        $result['icon']      = '💵';
        return $result;
    }

    // 🎭 POLYMORPHISM: Cash receipt format (alag!)
    public function generateReceipt(array $data): string {
        return "💵 CASH RECEIPT | Slip: {$data['reference']} | ₹{$data['amount']} | " . date('d M Y H:i');
    }
}

// =============================================
// 🏭 PAYMENT FACTORY - Object banane ka smart tarika
// User ko sirf method naam deta hai, factory sahi class deti hai
// =============================================
class PaymentFactory {
    public static function create(string $method, mysqli $conn): Payment {
        return match($method) {
            'upi'        => new UPIPayment($conn),
            'card'       => new CardPayment($conn),
            'cash'       => new CashPayment($conn),
            'netbanking' => new UPIPayment($conn), // Same as UPI for demo
            default      => throw new Exception("Invalid payment method: {$method}")
        };
    }
}
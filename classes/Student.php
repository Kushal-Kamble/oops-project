<?php
// =============================================
// 📁 classes/Student.php
//
// 🧱 OOPS PILLAR 3: INHERITANCE
//    - Student extends BaseModel
//    - getAll(), getById(), delete() FREE milte hain!
//    - Student-specific methods yahan add hain
//
// 🧱 OOPS PILLAR 1: ENCAPSULATION
//    - Data validation andar band hai
// =============================================

require_once __DIR__ . '/BaseModel.php';

class Student extends BaseModel {

    // 🏷️ Table naam set karo (BaseModel use karega)
    protected $table = 'students';

    // =============================================
    // ➕ CREATE Student
    // =============================================
    public function create(array $data): array {
        // 🔒 ENCAPSULATION: Validation andar hoti hai
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->getConn()->prepare(
            "INSERT INTO students (name, email, course, grade, fees_paid, total_fees) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssdd",
            $data['name'],
            $data['email'],
            $data['course'],
            $data['grade'],
            $data['fees_paid'],
            $data['total_fees']
        );

        if ($stmt->execute()) {
            // 📝 Log karo
            $this->log("STUDENT_CREATED", "Student {$data['name']} added");
            return [
                'success' => true,
                'id'      => $this->getConn()->insert_id,
                'message' => "Student '{$data['name']}' successfully add ho gaya! 🎉"
            ];
        }

        return ['success' => false, 'message' => 'Student create nahi hua!'];
    }

    // =============================================
    // ✏️ UPDATE Student
    // =============================================
    public function update(int $id, array $data): array {
        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->getConn()->prepare(
            "UPDATE students SET name=?, email=?, course=?, grade=?, fees_paid=?, total_fees=?
             WHERE id=?"
        );
        $stmt->bind_param(
            "ssssddí",
            $data['name'],
            $data['email'],
            $data['course'],
            $data['grade'],
            $data['fees_paid'],
            $data['total_fees'],
            $id
        );

        if ($stmt->execute()) {
            $this->log("STUDENT_UPDATED", "Student ID:{$id} updated");
            return ['success' => true, 'message' => "Student update ho gaya! ✅"];
        }

        return ['success' => false, 'message' => 'Update nahi hua!'];
    }

    // =============================================
    // 📊 Dashboard Stats - Summary data
    // =============================================
    public function getStats(): array {
        $conn = $this->getConn();

        $stats = [];

        // Total students
        $r = $conn->query("SELECT COUNT(*) as c FROM students");
        $stats['total'] = $r->fetch_assoc()['c'];

        // Active students
        $r = $conn->query("SELECT COUNT(*) as c FROM students WHERE status='active'");
        $stats['active'] = $r->fetch_assoc()['c'];

        // Total fees collected
        $r = $conn->query("SELECT SUM(fees_paid) as s FROM students");
        $stats['fees_collected'] = $r->fetch_assoc()['s'] ?? 0;

        // Total fees pending
        $r = $conn->query("SELECT SUM(total_fees - fees_paid) as s FROM students");
        $stats['fees_pending'] = $r->fetch_assoc()['s'] ?? 0;

        // Grade distribution
        $r = $conn->query("SELECT grade, COUNT(*) as count FROM students GROUP BY grade");
        $stats['grades'] = $r->fetch_all(MYSQLI_ASSOC);

        return $stats;
    }

    // =============================================
    // 🎓 Get students with payment info (JOIN)
    // =============================================
    public function getWithPayments(): array {
        $result = $this->getConn()->query(
            "SELECT s.*, 
                    COUNT(p.id) as payment_count,
                    MAX(p.paid_at) as last_payment
             FROM students s
             LEFT JOIN payments p ON s.id = p.student_id
             GROUP BY s.id
             ORDER BY s.id DESC"
        );
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // =============================================
    // 💰 Fees percentage calculate karo
    // =============================================
    public function getFeesPercent(float $paid, float $total): int {
        if ($total <= 0) return 0;
        return (int) round(($paid / $total) * 100);
    }

    // =============================================
    // 🔒 ENCAPSULATION: Private validation
    // Bahar se call nahi kar sakte!
    // =============================================
    private function validate(array $data, int $excludeId = 0): array {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = 'Name required hai!';
        } elseif (strlen($data['name']) < 3) {
            $errors[] = 'Name kam se kam 3 characters ka hona chahiye!';
        }

        if (empty($data['email'])) {
            $errors[] = 'Email required hai!';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email daalo!';
        } else {
            // Duplicate email check
            $stmt = $this->getConn()->prepare(
                "SELECT id FROM students WHERE email = ? AND id != ?"
            );
            $stmt->bind_param("si", $data['email'], $excludeId);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $errors[] = 'Yeh email already exist karta hai!';
            }
        }

        if (empty($data['course'])) {
            $errors[] = 'Course required hai!';
        }

        if (!in_array($data['grade'] ?? '', ['A','B','C','D','F'])) {
            $errors[] = 'Valid grade select karo (A/B/C/D/F)!';
        }

        return $errors;
    }
}
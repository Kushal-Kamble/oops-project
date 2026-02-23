<?php
// =============================================
// 📁 classes/BaseModel.php
// 
// 🧱 OOPS PILLAR 1: ENCAPSULATION
//    - Private $conn andar band hai
//    - Direct access nahi milta bahar se
//
// 🧱 OOPS PILLAR 2: ABSTRACTION  
//    - User ko bas CRUD methods dikhte hain
//    - Andar ka SQL logic hidden hai
//
// 🧱 OOPS PILLAR 3: INHERITANCE (BASE)
//    - Yeh class PARENT hai
//    - Student, Payment dono isko inherit karenge
// =============================================

abstract class BaseModel {

    // 🔒 ENCAPSULATION: Private - bahar se access nahi
    private $conn;

    // 🔒 ENCAPSULATION: Protected - sirf child classes use kar sakti hain
    protected $table;

    // ✅ Constructor: Connection inject karo (Dependency Injection)
    public function __construct(mysqli $conn) {
        $this->conn = $conn; // Private variable ko sirf constructor set kar sakta hai
    }

    // 🔑 Protected getter: Child classes ko connection milega, but safely
    protected function getConn(): mysqli {
        return $this->conn;
    }

    // =============================================
    // 🎭 ABSTRACTION: User ko ye methods dikhte hain
    // Andar ka SQL hidden hai
    // =============================================

    // 📖 READ ALL - Sab records laao
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        if (!$result) return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 📖 READ ONE - Ek record laao by ID
    public function getById(int $id): ?array {
        // ✅ Prepared Statement - SQL Injection se bachao
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // 🗑️ DELETE - Record delete karo
    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // 📊 COUNT - Total records gino
    public function count(): int {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        $row = $result->fetch_assoc();
        return (int) $row['total'];
    }

    // 🔍 SEARCH - Kuch dhundo
    public function search(string $column, string $keyword): array {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} LIKE ? ORDER BY id DESC"
        );
        $like = "%{$keyword}%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 📝 LOG ACTIVITY - Kya hua track karo
    protected function log(string $action, string $details = ''): void {
        $stmt = $this->conn->prepare(
            "INSERT INTO activity_logs (action, details) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $action, $details);
        $stmt->execute();
    }
}
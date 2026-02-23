# 🎓 OOPS PHP Project - Student Management System

## 📁 Project Structure
```
oops-project/
├── index.html              ← Main frontend (HTML + Bootstrap5 + jQuery + AJAX)
├── config/
│   └── db.php              ← Database connection
├── classes/
│   ├── BaseModel.php       ← 🔒 Encapsulation + 🎭 Abstraction (Parent Class)
│   ├── Student.php         ← 🔗 Inheritance (extends BaseModel)
│   └── Payment.php         ← 🎨 Polymorphism (UPI, Card, Cash classes)
├── ajax/
│   ├── student_handler.php ← Student CRUD AJAX endpoint
│   └── payment_handler.php ← Payment AJAX endpoint
└── database.sql            ← MySQL setup
```

## 🚀 Setup Kaise Karo

### Step 1: Database Setup
```sql
-- phpMyAdmin ya MySQL CLI mein run karo:
source database.sql
```

### Step 2: db.php Configure Karo
`config/db.php` mein apna port change karo:
```php
$port = 3309; // ← Tumhara MySQL port
```

### Step 3: XAMPP/WAMP mein rakho
```
htdocs/oops-project/ mein paste karo
```

### Step 4: Browser mein open karo
```
http://localhost/oops-project/
```

---

## 🧱 OOPS Concepts - Is Project Mein Kahan Hain

### 1. 🔒 Encapsulation → `BaseModel.php`
```php
private $conn;          // ← Bahar se access NAHI
private validate() {}   // ← Hidden validation
```

### 2. 🎭 Abstraction → `Payment.php`
```php
abstract class Payment {
    abstract public function processPayment(...); // ← Blueprint
}
```

### 3. 🔗 Inheritance → `Student.php`
```php
class Student extends BaseModel {
    // getAll(), delete(), count() FREE milte hain!
}
```

### 4. 🎨 Polymorphism → `Payment.php`
```php
// Same function - alag behavior!
$upi->processPayment($id, $amount);  // UPI logic
$card->processPayment($id, $amount); // Card logic
$cash->processPayment($id, $amount); // Cash logic
```




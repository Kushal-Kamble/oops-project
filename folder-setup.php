
📁 Project Folder Structure


oops-project/
│
├── 📄 index.html                    ← Main frontend (Bootstrap5 + jQuery + AJAX)
├── 📄 database.sql                  ← MySQL setup (pehle yahi run karo)
├── 📄 README.md                     ← Setup instructions
│
├── 📁 config/
│   └── 📄 db.php                    ← Database connection file
│
├── 📁 classes/
│   ├── 📄 BaseModel.php             ← Parent class (Encapsulation + Abstraction)
│   ├── 📄 Student.php               ← Child class (Inheritance)
│   └── 📄 Payment.php               ← Abstract + UPI/Card/Cash (Polymorphism)
│
└── 📁 ajax/
    ├── 📄 student_handler.php       ← Student CRUD ke liye AJAX endpoint
    └── 📄 payment_handler.php       ← Payment ke liye AJAX endpoint





    ********************************




    📦 Project Files (9 files)
🔗 Structure samjho:
config/db.php          ← Tumhara existing connection code (same)
classes/BaseModel.php  ← Parent class
classes/Student.php    ← extends BaseModel  
classes/Payment.php    ← Abstract + UPI/Card/Cash classes
ajax/student_handler.php ← jQuery AJAX yahan call karta hai
ajax/payment_handler.php ← Payment AJAX
index.html             ← Bootstrap5 + jQuery frontend
database.sql           ← Run karke DB ready karo



*************************



1️⃣ OOPS (Object Oriented Programming)
Simple Language Me

OOPS ka matlab:

Code ko real world jaisa structure me likhna.

Real world example 👇

Car ek object hai.

Car ke:

Properties → color, model, speed

Functions → start(), stop(), accelerate()

Code me bhi aise hi hota hai.

4 Pillars of OOPS
1. Encapsulation

Data ko ek box me band kar dena.

Example:
Bank account ka balance direct change nahi kar sakte.
Deposit() function se hi change hoga.

Matlab:
Data secure.

2. Abstraction

User ko sirf zaroori cheez dikhao.

ATM machine example:
Tumhe andar ka code nahi pata.
Bas button dabate ho.

3. Inheritance

Parent ka feature child ko milta hai.

Example:

Animal → eat()
Dog → eat() + bark()

Dog ko eat automatically mil gaya.

4. Polymorphism

Same function, different behavior.

Example:
Payment()

UPI → UPI logic
Card → Card logic

Naam same, kaam different.




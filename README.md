# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

**Name:** Hasana Issah  
**Student ID:** 22490209  
**Repository:** https://github.com/<your-username>/dcit201-assignment2-php-22490209

---

## How to Run Each Question

Each question is in its own folder. From the root of the repository:

```bash
cd q1-encapsulation && php test.php
cd q2-inheritance && php test.php
cd q3-polymorphism && php test.php
cd q4-abstraction && php test.php

=== Q1: Encapsulation ===

Student: Ama Mensah (12345678)
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
bool(false)
Course count: 3
Average: 68.83
DCIT 201 grade: A
DCIT 203 grade: B
DCIT 205 grade: E
DCIT 999 grade: N/A
Caught: Name cannot be empty.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
Caught: Student ID must be exactly 8 digits.

=== Q2: Inheritance ===

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-31
Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-01-15
LED TV 32" (EL-001) - GHS 2500.00 | Warranty: 24 months
Samsung Galaxy A15 (EL-002) - GHS 1800.00 | Warranty: 12 months | Storage: 128GB
Rice expired? No
Milk expired? Yes
After 10% discount: Samsung Galaxy A15 (EL-002) - GHS 1620.00 | Warranty: 12 months | Storage: 128GB
SmartPhone instanceof Product: Yes
SmartPhone parent class: ElectronicItem
SmartPhone grandparent class: Product
public function getSku(): string { return "x"; }
Fatal error: Cannot override final method Product::getSku()

=== Q3: Polymorphism ===


Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ****1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Caught: Phone must be 10 digits starting with 0.

=== Q4: Abstraction ===

--- CSV ---
StudentID,Name,Score
12345678,Ama Mensah,85
87654321,Kofi Boateng,72
11223344,Esi Danso,91
Total records: 3 | Generated on 2026-12-01

--- Markdown ---
## Lab Scores

| StudentID | Name | Score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 87654321 | Kofi Boateng | 72 |
| 11223344 | Esi Danso | 91 |
Total records: 3 | Generated on 2026-12-01

Saved: output/lab_scores.csv
Saved: output/lab_scores.md
Caught: Cannot instantiate abstract class ReportExporter


---

**Before you submit:**

1. Replace `<your-username>` in the repository link with your actual GitHub username.
2. Run each `test.php` yourself and paste your **actual** output — the outputs above are from the code as written, but confirm they match your machine.
3. If you renamed `test.php` to `index.php`, update the "How to Run" section accordingly.
4. Delete or adjust the AI statement to reflect what you actually did.
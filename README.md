# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Sackey Nana Banyin Kwamena
**Student ID:** 22468065
**Repository:** https://github.com/NanaB719/dcit201-assignment2-php-22468065

## How to run

Requires PHP 8.1 or higher. Run these from the main project folder (PowerShell):

```
cd q1-encapsulation; php index.php; cd ..
cd q2-inheritance; php index.php; cd ..
cd q3-polymorphism; php index.php; cd ..
cd q4-abstraction; php index.php; cd ..
```

## Question 1: Encapsulation

### Output

```
Record created for ID: 22468065
Rejected: Student ID must be exactly 8 digits.
Name: Nana Banyin
Rejected: Name cannot be empty.

Adding scores:
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Score for DCIT 201: 85
Courses: 2
Average: 78.5
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 111: N/A
Blocked: Cannot access private property StudentRecord::$scores
Blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Answers

**private and readonly:** `private` controls who can access a property: only code inside the class. `readonly` controls whether it can change: once it has been set, it cannot be changed.

**Why `$studentId` is public readonly while `$scores` is private:** Other code may need to read the student ID, but the ID should never change. The scores are private so they can only be added through `addScore()`, which rejects badly formatted course codes, scores outside 0 to 100 and duplicates.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-12-01
Electric Kettle (EL-001) - GHS 150.00, warranty 12 months
Galaxy Phone (PH-001) - GHS 2,500.00, warranty 24 months, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% off: Galaxy Phone (PH-001) - GHS 2,250.00, warranty 24 months, 128GB storage
bool(true)
ElectronicItem
Product
```

### Answers

**Why `SmartPhone` can use `$this->name` but not `$this->sku`:** `$name` is `protected` in `Product`, so child classes can use it, including `SmartPhone`, which extends `ElectronicItem`. `$sku` is `private`, so only code inside `Product` can use it. Child classes read it through `getSku()`.

**Error from overriding `getSku()` in `FoodItem`:**

```
Fatal error: Cannot override final method Product::getSku() in php-wasm run script on line 46
```

This error was produced on 3v4l.org because Windows security stopped PHP from displaying it on my laptop.


**What it means:** `getSku()` is declared `final` in `Product`, so no child class is allowed to override it. PHP stops the program with a fatal error.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

### Answers

**How `checkout()` gives different results:** `checkout()` accepts any object that implements `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to that object's class, so each payment type gives its own result.

**Adding a gift voucher:** I would add a `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()`, and create an object of it. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Name,ID,Score
Ama,10000001,88
Kofi,10000002,74
Esi,10000003,65

Records: 3. Generated on 2026-12-26

Saved to output/lab-scores.csv

# Lab Scores

| Name | ID | Score |
| --- | --- | --- |
| Ama | 10000001 | 88 |
| Kofi | 10000002 | 74 |
| Esi | 10000003 | 65 |

Records: 3. Generated on 2026-12-26

Saved to output/lab-scores.md

Blocked: Cannot instantiate abstract class ReportExporter
```

### Answers

**Why `export()` is final but `formatHeader()` and `formatRow()` are abstract:** `export()` is `final` so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so each child class must provide its own.

**Interface, abstract class and trait:** The `Exportable` interface says what an exporter must be able to do. The `ReportExporter` abstract class holds the shared properties and steps, and cannot be created directly. The `Timestampable` trait is a reusable piece of code, `stamp()`, that any class can use.

## AI use statement

I used an AI tool (Claude) for this assignment. It helped me install PHP and fix Git problems, explained the concepts and walk me through the instrcutions of the assignment
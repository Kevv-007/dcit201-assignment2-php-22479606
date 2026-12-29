
# DCIT 201 – Assignment 2 (PHP)

## Student Information
- **Full Name:** Kevin Asare
- **Student ID:** 22479606
- **GitHub Repository:** https://github.com/Kevv-007/dcit201-assignment2-php-22479606

---

# Question 1: Encapsulation – Student Academic Record

## How to Run

Navigate to the Question 1 directory and execute:

```bash
cd q1-encapsulation
php index.php
```

## Program Output

===== STUDENT ACADEMIC RECORD =====

Student ID: 22479606
Student Name: Kevin Asare

----- ADDING VALID SCORES -----
bool(true)
bool(true)
bool(true)
bool(true)

----- TESTING INVALID SCORES -----
Score above 100: bool(false)
Duplicate course: bool(false)
Badly formatted course code: bool(false)

----- COURSE INFORMATION -----
DCIT 201 Score: 85
DCIT 201 Grade: A
DCIT 203 Score: 76
DCIT 203 Grade: B+
MATH 223 Grade: C+
DCIT 205 Grade: D
Unregistered Course Grade: N/A

----- ACADEMIC SUMMARY -----
Total Courses: 4
Average Score: 70.25

----- TESTING EMPTY NAME -----
Error caught: Student name cannot be empty.

----- TESTING PRIVATE PROPERTY -----
Error caught: Cannot access private scores property.

----- TESTING READONLY PROPERTY -----
Error caught: Cannot modify readonly student ID.

----- TESTING INVALID STUDENT ID -----
Error caught: Student ID must contain exactly 8 digits.

===== END OF TESTING =====

## In Your README

**Difference between private and readonly**

The `private` access modifier restricts access to a property or method within the class where it is declared. This means that properties declared as private cannot be accessed or modified directly from outside the class.

The `readonly` modifier allows a property to be accessed publicly but prevents it from being reassigned after its initialisation. A readonly property can only be initialised once.

**Why is studentId public readonly while scores is private?**

The `studentId` property is declared as `public readonly` because the student's ID needs to be accessible from outside the class, but it must remain unchanged once the student record has been created. This ensures the student's identity remains consistent.

The `scores` property is declared as `private` because scores should not be added, changed or accessed directly from outside the class. Instead, the `addScore()` method controls how scores are entered by validating the course code, checking the score range and preventing duplicate courses. This protects the integrity of the academic record.

---

# Question 2: Inheritance – Campus Shop Products

## How to Run

```bash
cd q2-inheritance
php index.php
```

## Program Output
===== CAMPUS SHOP PRODUCT SYSTEM =====

----- FOOD ITEMS -----
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-06-15
Milo 500g (FD-002) - GHS 65.00 | Expiry Date: 2027-12-31

----- EXPIRY STATUS -----
Jasmine Rice expired: Yes
Milo expired: No

----- ELECTRONIC ITEM -----
Samsung Television (EL-001) - GHS 3500.00 | Warranty: 24 months

----- SMARTPHONE -----
Samsung Galaxy S25 (EL-002) - GHS 8500.00 | Warranty: 24 months | Storage: 256GB

----- APPLYING DISCOUNT -----
Original Price: GHS 8,500.00
Price After 10% Discount: GHS 7,650.00
Updated Summary:
Samsung Galaxy S25 (EL-002) - GHS 7650.00 | Warranty: 24 months | Storage: 256GB

----- INHERITED METHODS -----
Phone SKU: EL-002
Food Item SKU: FD-001

----- INHERITANCE VERIFICATION -----
Is SmartPhone an instance of Product? bool(true)
Is SmartPhone an instance of ElectronicItem? bool(true)

Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product

===== END OF TESTING =====

## In Your README

### a. Why is `name` protected but `sku` private?

The `name` property is declared `protected` because it needs to be accessible within the parent class and its child classes. This allows subclasses such as `FoodItem` and `ElectronicItem` to access the property when necessary.

The `sku` property is declared `private` to restrict direct access to the parent class. Child classes cannot access or modify it directly. However, they can retrieve its value through the public `getSku()` method inherited from `Product`.

### b. What happens if you try to override `getSku()` in `FoodItem`?

The `getSku()` method is declared `final` in the `Product` class. In PHP, a final method cannot be overridden by a child class.

If `FoodItem` attempts to define another `getSku()` method, PHP produces a fatal error because the child class is attempting to override a final method. This protects the original implementation from being changed by subclasses.

Cannot override final method Product->getSku()

Fatal error: Cannot override final method Product::getSku() in C:\Users\Supreme Kevin\PhpstormProjects\dcit201-assignment2-php-22479606\q2-inheritance\FoodItemOverrideTest.php on line 15

**Explanation of the error**
PHP produces a fatal error because `getSku()` is declared as `final` in the parent `Product` class.
The `final` keyword prevents subclasses from redefining or overriding that method. This helps preserve the original behaviour of important methods.

---

# Question 3: Polymorphism – Checkout Payment Methods

## How to Run

```bash
cd q3-polymorphism
php index.php
```

## Program Output
===== CAMPUS SHOP CHECKOUT SYSTEM =====

----- MOBILE MONEY PAYMENT -----
Mobile Money payment of GHS 250.00 processed through MTN Mobile Money using 0241234567.

----- CARD PAYMENT -----
Card payment of GHS 500.00 processed for Kevin Asare using card ending in 4567.

----- CASH PAYMENT -----
Cash payment of GHS 250.00 received. Change: GHS 50.00.

----- INSUFFICIENT CASH PAYMENT -----
Cash payment failed. Insufficient cash received. Amount due: GHS 150.00.

----- BANK TRANSFER PAYMENT -----
Bank transfer of GHS 750.00 initiated through Ghana Commercial Bank. Reference: GCB-20261228-001.

----- POLYMORPHISM DEMONSTRATION -----
Mobile Money payment of GHS 400.00 processed through Telecel Cash using 0551234567.
Card payment of GHS 400.00 processed for John Mensah using card ending in 7890.
Cash payment of GHS 400.00 received. Change: GHS 200.00.
Bank transfer of GHS 400.00 initiated through Ecobank. Reference: ECO-001.

===== END OF TESTING =====

## In Your README

**How does checkout() produce different results for different payment objects without changing its code?**

(To be completed.)

**What would need to be added to support a new payment type such as a gift voucher?**

(To be completed.)

**What existing code would not need to change?**

(To be completed.)

---

# Question 4: Abstraction – Report Exporters

##  How to Run

```bash
cd q4-abstraction
php index.php
```

## Program Output
===== REPORT EXPORT SYSTEM =====

----- CSV EXPORT -----
name,price,quantity
Laptop,5000,5
Mouse,150,20
Keyboard,300,10

Warning: file_put_contents(output/products.csv): Failed to open stream: No such file or directory in C:\Users\Supreme Kevin\PhpstormProjects\dcit201-assignment2-php-22479606\q4-abstraction\ReportExporter.php on line 25

----- MARKDOWN EXPORT -----
# Product Report

| name | price | quantity |
| --- | --- | --- |
| Laptop | 5000 | 5 |
| Mouse | 150 | 20 |
| Keyboard | 300 | 10 |

**Exported on:** 2026-12-29 02:17:07

Warning: file_put_contents(output/products.md): Failed to open stream: No such file or directory in C:\Users\Supreme Kevin\PhpstormProjects\dcit201-assignment2-php-22479606\q4-abstraction\ReportExporter.php on line 25

----- FINAL METHOD -----
Report Title: Product Report

----- TIMESTAMPS -----
CSV Exporter: 2026-12-29 02:17:07
Markdown Exporter: 2026-12-29 02:17:07

----- ABSTRACTION -----
ReportExporter is an abstract class and cannot be instantiated directly.

Process finished with exit code 0


## Generated Output Files

The program generates two report files:

- CSV report: `output/report.csv`
- Markdown report: `output/report.md`

## In Your README

**Why is export() final while formatHeader() and formatRow() are abstract?**
The export() method is declared as final to ensure that all subclasses follow the same export process without changing its implementation. Meanwhile, formatHeader() and formatRow() are abstract because different exporters need to format their headers and data rows differently. This provides consistency while allowing flexibility in how each report is generated.

**Comparison of the interface, abstract class and trait**
Interface (Exportable): Defines a contract that implementing classes must follow by providing the required method
Abstract Class (ReportExporter): Provides shared properties and methods while requiring subclasses to implement specific abstract methods. It also cannot be instantiated directly.
Trait (Timestampable): Allows reusable methods to be shared across multiple classes without duplicating code or requiring inheritance.

---

# AI Tool Declaration
I used ChatGPT as an AI tool during this assignment.
It was used to explain some object-oriented concepts, provide guidance on Java syntax, help identify and troubleshoot logical and compile-time errors and overall understanding of the assignment given.
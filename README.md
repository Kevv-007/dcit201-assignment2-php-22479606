
# DCIT 201 – Assignment 2 (PHP)

## Student Information
- **Full Name:** Kevin Asare
- **Student ID:** 22479606
- **GitHub Repository:** https://github.com/Kevv-007/dcit201-assignment2-php-22479606

---

## Project Overview

This project demonstrates the four fundamental principles of Object-Oriented Programming (OOP) using PHP. Each principle is implemented through a practical programming scenario, with individual classes and test programs developed to demonstrate the required concepts.

The four principles covered are:
1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

## Project Structure

```text
dcit201-assignment2-php-22479606/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   └── (Files to be added)
│
├── q3-polymorphism/
│   └── (Files to be added)
│
├── q4-abstraction/
│   ├── output/
│   └── (Files to be added)
│
└── README.md
```

---

# Question 1: Encapsulation – Student Academic Record

## 1.1 Description

This question demonstrates encapsulation through the implementation of a `StudentRecord` class that manages student academic information. It protects student data using access modifiers and validates information before allowing it to be stored.

## 1.2 Implementation

(To be completed.)

## 1.3 How to Run

Navigate to the Question 1 directory and execute:

```bash
cd q1-encapsulation
php index.php
```

## 1.4 Program Output

(Paste the actual terminal output here.)

## 1.5 In Your README

### Question 1: Encapsulation – Student Academic Record

**Difference between private and readonly**

The `private` access modifier restricts access to a property or method within the class where it is declared. This means that properties declared as private cannot be accessed or modified directly from outside the class.

The `readonly` modifier allows a property to be accessed publicly but prevents it from being reassigned after its initialisation. A readonly property can only be initialised once.

**Why is studentId public readonly while scores is private?**

The `studentId` property is declared as `public readonly` because the student's ID needs to be accessible from outside the class, but it must remain unchanged once the student record has been created. This ensures the student's identity remains consistent.

The `scores` property is declared as `private` because scores should not be added, changed or accessed directly from outside the class. Instead, the `addScore()` method controls how scores are entered by validating the course code, checking the score range and preventing duplicate courses. This protects the integrity of the academic record.

---

# Question 2: Inheritance – Campus Shop Products

## 2.1 Description

(To be completed.)

## 2.2 Implementation

(To be completed.)

## 2.3 How to Run

```bash
cd q2-inheritance
php index.php
```

## 2.4 Program Output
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

## 2.5 In Your README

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

## 3.1 Description

(To be completed.)

## 3.2 Implementation

(To be completed.)

## 3.3 How to Run

```bash
cd q3-polymorphism
php index.php
```

## 3.4 Program Output

(Paste the actual terminal output here.)

## 3.5 In Your README

**How does checkout() produce different results for different payment objects without changing its code?**

(To be completed.)

**What would need to be added to support a new payment type such as a gift voucher?**

(To be completed.)

**What existing code would not need to change?**

(To be completed.)

---

# Question 4: Abstraction – Report Exporters

## 4.1 Description

(To be completed.)

## 4.2 Implementation

(To be completed.)

## 4.3 How to Run

```bash
cd q4-abstraction
php index.php
```

## 4.4 Program Output

(Paste the actual terminal output here.)

## 4.5 Generated Output Files

The program generates two report files:

- CSV report: `output/report.csv`
- Markdown report: `output/report.md`

## 4.6 In Your README

**Why is export() final while formatHeader() and formatRow() are abstract?**

(To be completed.)

**Comparison of the interface, abstract class and trait**

(To be completed.)

---

# AI Tool Declaration

(To be completed with a statement explaining whether any AI tools were used and how they assisted during the development of this assignment.)

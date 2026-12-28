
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

(Paste the actual terminal output here.)

## 2.5 In Your README

**Why can SmartPhone access $this->name but not $this->sku?**

(To be completed.)

**Attempt to override getSku() in FoodItem**

(Paste the actual PHP error message here.)

**Explanation of the error**

(To be completed.)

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

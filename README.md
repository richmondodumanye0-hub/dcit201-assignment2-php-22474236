# DCIT 201 Assignment 2 – PHP

**Name:** Richmond Odumanye  
**Student ID:** 22474236  
**Course:** DCIT 201  
**GitHub Repository:** https://github.com/richmondodumanye0-hub/dcit201-assignment2-php-22474236

## Project Description

This assignment demonstrates four Object-Oriented Programming concepts in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

## Requirements

- PHP 8.1 or later.
- XAMPP or another PHP installation.

## How to Run the Questions

Open PowerShell in the main project folder and run each question using:

**Question 1 – Encapsulation**
```powershell
cd q1-encapsulation
C:\xampp\php\php.exe index.php
```

**Question 2 – Inheritance**
```powershell
cd ../q2-inheritance
C:\xampp\php\php.exe index.php
```

**Question 3 – Polymorphism**
```powershell
cd ../q3-polymorphism
C:\xampp\php\php.exe index.php
```

**Question 4 – Abstraction**
```powershell
cd ../q4-abstraction
C:\xampp\php\php.exe index.php
```

## Question 1 – Encapsulation

### Output

```text
Student Name: John Mensah
Student ID: 12345678

--- Adding Scores ---
bool(true)
bool(true)
bool(true)

--- Invalid Scores ---
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

--- Student Results ---
Course Count: 3
Average: 82.33
DCIT 201 Grade: A
DCIT 202 Grade: B
MATH 121 Grade: A

--- Testing Restrictions ---
Empty name rejected: Name cannot be empty.
Private scores protected.
Student ID cannot be changed.
```

### Explanation

Private properties can only be accessed directly inside the class where they are declared. This protects data from being changed directly outside the class.

The student ID is declared as public readonly because it should be accessible but cannot be changed after the object is created.

The scores array is private to protect students' scores and ensure they are managed through the class methods.

## Question 2 – Inheritance

### Output

```text
--- Food Items ---
Fresh Milk (FD-001) - GHS 25.00 | Expiry Date: 2026-12-20
Expired: Yes
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expiry Date: 2027-06-15
Expired: No

--- Electronic Items ---
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months

--- Smartphone ---
Samsung Galaxy (SP-001) - GHS 3,000.00 | Warranty: 12 months | Storage: 256GB

--- Applying Discount ---
Phone after 10% discount:
Samsung Galaxy (SP-001) - GHS 2,700.00 | Warranty: 12 months | Storage: 256GB

--- Inheritance Tests ---
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
SmartPhone parent class: ElectronicItem

--- Product Details ---
Phone SKU: SP-001
Phone Price: GHS 2,700.00
```

### Explanation

SmartPhone can access `$this->name` because the property is protected in Product. Protected properties can be accessed by the class itself and its child classes.

SmartPhone cannot directly access `$this->sku` because it is private in Product. Private properties can only be accessed inside the class where they are declared.

The `getSku()` method is final, so a child class cannot override it. Trying to override it in FoodItem would produce a fatal error because a final method cannot be overridden.

## Question 3 – Polymorphism

### Output

```text
--- Payment Checkout ---
Payment Method: Mobile Money (MTN)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

Total Fees: GHS 10.50

--- Invalid Mobile Money Test ---
Invalid phone rejected: Phone number must contain exactly 10 digits and start with 0.
```

### Explanation

Polymorphism allows different classes to implement the same interface while providing their own behaviour.

In this assignment, MobileMoney, CardPayment, CashPayment and BankTransfer all implement the PaymentMethod interface.

The checkout function accepts any object that implements PaymentMethod. It does not need to identify the specific payment class.

To add a new payment method, I would create a new class that implements PaymentMethod and provide its own `getName()` and `getFee()` methods. The existing checkout function would not need to be changed.

## Question 4 – Abstraction

### Output

```text
--- CSV REPORT ---
Student,Course,Score
"John Mensah","DCIT 201","85"
"Mary Asante","DCIT 202","72"
"Peter Owusu","MATH 121","90"
Generated on 2026-12-28
Total Records: 3

--- MARKDOWN REPORT ---
# Student Results
| Student | Course | Score |
| --- | --- | --- |
| John Mensah | DCIT 201 | 85 |
| Mary Asante | DCIT 202 | 72 |
| Peter Owusu | MATH 121 | 90 |

Generated on 2026-12-28
Total Records: 3

--- SAVING REPORTS ---
CSV saved to: q4-abstraction/output/student-results.csv
Markdown saved to: q4-abstraction/output/student-results.md

--- ABSTRACT CLASS TEST ---
Cannot instantiate abstract class: Cannot instantiate abstract class ReportExporter
```

### Explanation

The `export()` method is final because every report exporter should follow the same export process. Child classes should not change that process.

The abstract formatting methods allow each child class to provide its own way of formatting the report header, rows and footer.

An interface defines methods that implementing classes must provide. An abstract class can contain shared properties and methods as well as abstract methods that child classes must implement. A trait allows methods to be reused in different classes without inheritance.

## AI Usage Statement

I used one of the Ai tools to help me understand the Object-Oriented Programming concepts and troubleshooting errors I encountered during when I was typing the codes. I ran the programs, checked their outputs and reviewed the code.

## Conclusion

This assignment helped demonstrate how encapsulation, inheritance, polymorphism and abstraction are applied in PHP Object-Oriented Programming.
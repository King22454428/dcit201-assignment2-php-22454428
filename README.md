# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

**Student name:** Kingsley Edudzi Gbeve  
**Student ID:** 22454428  
**Public GitHub repository:** https://github.com/King22454428/dcit201-assignment2-php-22454428

## Requirements and PHP version

The project uses PHP 8.1 or later because it uses constructor property promotion, readonly properties, match expressions and backed enums. It was checked with PHP 8.4.24. Every PHP source file begins with `declare(strict_types=1);` and includes the student's name, ID and question number in a comment.

Each question is self-contained in its own folder and can be run from the command line with `php index.php`.

## Folder structure

```text
dcit201-assignment2-php-22454428/
├── README.md
├── .gitignore
├── q1-encapsulation/
│   └── index.php
├── q2-inheritance/
│   ├── index.php
│   └── final-method-error-demo.php
├── q3-polymorphism/
│   └── index.php
└── q4-abstraction/
    ├── index.php
    └── output/
        ├── lab-scores.csv
        └── lab-scores.md
```

## How to run each question

Open a terminal in the project root, then run each question separately:

```bash
cd q1-encapsulation
php index.php
```

```bash
cd ../q2-inheritance
php index.php
```

```bash
cd ../q3-polymorphism
php index.php
```

```bash
cd ../q4-abstraction
php index.php
```

Question 4 creates the `output` directory when it does not exist and saves both report formats there. The generated files are included in this repository.

To reproduce the deliberate final-method error test for Question 2, run this separately from the `q2-inheritance` directory:

```bash
php final-method-error-demo.php
```

That command is expected to fail because it attempts to override a final method. It is not part of the normal Question 2 run.

---

# Question 1 — Encapsulation: Student Academic Record

## Main output

```text
=== QUESTION 1: STUDENT ACADEMIC RECORD ===
Average with no scores: 0.00
Student: Kingsley Edudzi Gbeve (22454428)
Add DCIT 201 score of 85: Accepted
Add DCIT 205 score of 77: Accepted
Add DCIT 209 score of 68: Accepted
Reject score above 100: Rejected
Reject duplicate course: Rejected
Reject badly formatted course code: Rejected
Course count: 3
Average: 76.67
DCIT 201 grade: A
DCIT 205 grade: B+
DCIT 209 grade: C+
Unknown course grade: N/A
Empty name test: Student name cannot be empty.
Private scores test: access blocked (Error).
Readonly student ID test: change blocked (Error).
Invalid ID constructor test: Student ID must contain exactly 8 digits.
```

## In your README

**Private** is an access modifier. It prevents code outside the class from accessing a property directly. A private property can still be changed by methods inside its class, as long as those methods enforce the rules.

**Readonly** is a restriction on reassignment. A readonly property can be read from outside when it is public, but after it has been initialized it cannot be assigned another value. Visibility and readonly are different ideas: one controls who can access a property, while the other controls whether it can be changed again.

`$studentId` is public readonly because the record's ID needs to be readable by the faculty or other code, but it must not change after the record is created. `$scores` is private because every score must pass through `addScore()`, which checks the course-code format, score range and duplicate course rule. If `$scores` were public, other code could insert invalid marks, overwrite a course score or bypass the validation entirely. The same is true of a public balance in a wallet: other code could change protected data without following the class rules.

---

# Question 2 — Inheritance: Campus Shop Products

## Main output

```text
=== QUESTION 2: CAMPUS SHOP PRODUCTS ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry date: 2026-10-15
Milo Refill 1kg (FD-002) - GHS 95.00 | Expiry date: 2027-08-30
Wireless Headphones (EL-010) - GHS 450.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-055) - GHS 5200.00 | Warranty: 24 months | Storage: 256 GB
Jasmine Rice expired? Yes
Milo Refill expired? No
Smartphone after 10% discount: Samsung Galaxy A55 (SP-055) - GHS 4680.00 | Warranty: 24 months | Storage: 256 GB
SmartPhone is a Product? Yes
SmartPhone direct parent: ElectronicItem
SmartPhone SKU via public getter: SP-055
```

## In your README

`SmartPhone` can use `$this->name` because `name` is protected in `Product`. Protected properties are available inside the parent class and its subclasses. It cannot use `$this->sku` because `sku` is private in `Product`; private properties can only be accessed inside the class that declares them. The SKU is read through the public `getSku()` method instead.

The separate negative-test file `final-method-error-demo.php` deliberately attempts to override `getSku()` in `FoodItem`. Running it produces this PHP error:

```text
PHP Fatal error: Cannot override final method Product::getSku() in final-method-error-demo.php on line 21
```

The method is final, so PHP prevents a subclass from replacing it. This protects the common SKU accessor from being changed by a child class.

**Note about two requirements that conflict:** the question says that `Product::getSummary()` must be `final`, but it also says that `FoodItem`, `ElectronicItem` and `SmartPhone` should override or build on `getSummary()`. A final method cannot be overridden. This solution keeps `getSummary()` final as requested and provides a protected `getAdditionalSummary()` hook. Each subclass customizes that hook, and the final parent method includes the correct expiry, warranty and storage details. This preserves the final public summary method while still producing the required subclass-specific summaries.

---

# Question 3 — Polymorphism: Checkout Payment Methods

## Main output

```text
=== QUESTION 3: CHECKOUT PAYMENT METHODS ===
Amount: GHS 200.00 | Method: Mobile Money (MTN, 024***67) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 4242 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Invalid mobile money test: Mobile money phone number must be 10 digits starting with 0.
```

## In your README

`checkout()` accepts the interface type `PaymentMethod`, not a specific payment class. Each object supplies its own `getName()` and `getFee()` implementation. When `checkout()` calls those methods, PHP uses the implementation belonging to the actual object. This is runtime polymorphism: the checkout function stays the same while the payment object determines the result.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. I would add a `GiftVoucher` object to the payments array. I would not need to change the `checkout()` function or the existing payment classes, provided the new class follows the interface contract.

---

# Question 4 — Abstraction: Report Exporters

## Main output

```text
=== QUESTION 4: REPORT EXPORTERS ===
--- CSV EXPORT ---
Student ID,Name,Course,Score
22454428,Kingsley Gbeve,DCIT 201,85
22450123,Ama Mensah,DCIT 205,78
22450987,Kojo Asare,DCIT 209,69
Records: 3 | Generated on 2026-12-20
Saved CSV: output/lab-scores.csv
--- MARKDOWN EXPORT ---
# DCIT 201 Lab Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22454428 | Kingsley Gbeve | DCIT 201 | 85 |
| 22450123 | Ama Mensah | DCIT 205 | 78 |
| 22450987 | Kojo Asare | DCIT 209 | 69 |
Records: 3 | Generated on 2026-12-20
Saved Markdown: output/lab-scores.md
Abstract class test: instantiation blocked (Error).
```

## In your README

`export()` is final because the overall export process should stay consistent: get the columns from the first row, format the header, format each row and then append the footer. The subclasses should only change how the parts are formatted. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown have different formatting rules, so each concrete exporter must provide those details.

The **interface** `Exportable` defines the methods that every exporter must provide. The **abstract class** `ReportExporter` contains shared state and the common export workflow, while requiring subclasses to implement the format-specific methods. The **trait** `Timestampable` supplies a reusable `stamp()` method without requiring another parent class. `CsvExporter` and `MarkdownExporter` inherit the common workflow and provide their own formatting.

---

## AI tool disclosure

ChatGPT was used as an AI support tool to help interpret the assignment requirements, explain PHP and object-oriented programming concepts, and assist with preparing the implementation and test examples. The code and outputs should be reviewed by the student, who is responsible for understanding and being able to explain the submitted work.

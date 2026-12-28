# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

**Name:** George Tawiah  
**Student ID:** 22455745  
**Public GitHub repository:** https://github.com/jorgejayy28-wq/dcit201-assignment2-php-22455745

> PHP version: PHP 8.1 or later is required (the project uses enums, readonly properties, and match expressions).

## Project structure

- `q1-encapsulation/` — Student academic record
- `q2-inheritance/` — Campus shop products
- `q3-polymorphism/` — Checkout payment methods
- `q4-abstraction/` — Report exporters
- `output/` — Generated CSV and Markdown reports

## How to run

Open a terminal in the repository's main directory and run each question:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

The Question 4 program creates the `output` directory if it does not exist and saves `lab-scores.csv` and `lab-scores.md` there.

## Question 1 — Encapsulation

### Output

```text
Student: George Tawiah (22455745)
Add DCIT 201 (82): accepted
Add DCIT 202 (76): accepted
Add DCIT 203 (105): rejected (score above 100)
Add duplicate DCIT 201: rejected
Add bad code dcit201: rejected
Course count: 2
Average: 79.00
DCIT 201 grade: A
DCIT 202 grade: B+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores access blocked: Error
Readonly student ID change blocked: Error
```

### In your README: private versus readonly

`private` controls visibility. A private property can only be accessed directly from inside the class that declares it. Code outside the class cannot read or change it directly. The class can still change its own private property through its methods.

`readonly` controls reassignment after initialization. A readonly property can be read publicly, but it cannot be assigned a new value after it has been initialized. In this solution, `studentId` is public so other code can read the student's ID, and readonly so it cannot be changed after the record is created. `scores` is private because scores must only be added through `addScore()`, where the course code and score are validated. This protects the integrity of the academic record.

## Question 2 — Inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-12-01
Fresh Milk (FD-002) - GHS 25.50 | Expires: 2027-06-30
Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Smartphone X (PH-001) - GHS 3200.00 | Warranty: 12 months | Storage: 256 GB
Jasmine Rice expired on 2026-12-28: yes
Fresh Milk expired on 2026-12-28: no
Phone after 10% discount: Smartphone X (PH-001) - GHS 2880.00 | Warranty: 12 months | Storage: 256 GB
SmartPhone is a Product: yes
SmartPhone direct parent: ElectronicItem
```

### In your README: protected versus private and final method

`SmartPhone` can use `$this->name` because `name` is protected in `Product`. A protected property is accessible inside the class and its child classes. `SmartPhone` cannot use `$this->sku` because `sku` is private in `Product`; it can only be accessed directly inside `Product`. Child classes can obtain the SKU through the public `getSku()` method.

The `getSku()` and `getPrice()` are declared `final`, so a child class cannot override them. The question also lists `getSummary()` as final but then explicitly requires `FoodItem`, `ElectronicItem`, and `SmartPhone` to override/extend `getSummary()` by calling the parent method. Those two instructions conflict in PHP. To make the required subclass summaries work and keep the project executable, `getSummary()` is therefore non-final in this implementation; `getSku()` and `getPrice()` remain final. If this method is copied into `FoodItem`:

```php
public function getSku(): string
{
    return 'changed';
}
```

PHP stops with an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

This protects the original SKU retrieval behaviour so subclasses cannot replace it.

## Question 3 — Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits and start with 0.
```

### In your README: how polymorphism works

`checkout()` accepts any object that implements `PaymentMethod`. It does not need to know the object's concrete class. It calls `getName()` and `getFee()` on the object. Each payment class supplies its own implementation, so the same checkout function produces the correct name and fee for mobile money, card, cash, or bank transfer. This is polymorphism: different object types respond to the same method calls in their own way.

To add a gift voucher, I would create a `GiftVoucherPayment` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. I would add an instance of that class to the payment list. I would not need to change the `checkout()` function or the existing payment classes.

## Question 4 — Abstraction

### Output

```text
CSV EXPORT
Student,Student ID,Score
Ama Mensah,22450001,86
Kojo Asare,22450002,74
Esi Boateng,22450003,91
Records: 3
Generated on 2026-12-28

MARKDOWN EXPORT
# DCIT Lab Scores

| Student | Student ID | Score |
| --- | --- | --- |
| Ama Mensah | 22450001 | 86 |
| Kojo Asare | 22450002 | 74 |
| Esi Boateng | 22450003 | 91 |
Records: 3
Generated on 2026-12-28

Saved CSV: [absolute path to output/lab-scores.csv]
Saved Markdown: [absolute path to output/lab-scores.md]
Abstract class instantiation blocked: Cannot instantiate abstract class ReportExporter
```

The two saved-path lines contain the full path on the computer where the program is run; the actual files are saved in the repository's `output/` folder.

### In your README: final, abstract, interface, abstract class, and trait

`export()` is final because the overall export process must always follow the same order: build the header, format each row, and add the footer. Making it final prevents child classes from changing that sequence. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown need different formatting. Each concrete exporter must provide its own implementation.

The interface `Exportable` defines the contract that an exporter must provide: `export()` and `getFileExtension()`. The abstract class `ReportExporter` provides shared structure and common behaviour, including the title, date, timestamp use, footer, and fixed export process. The trait `Timestampable` provides a reusable `stamp()` method that adds the generation date. The two concrete classes, `CsvExporter` and `MarkdownExporter`, supply the format-specific details.

`ReportExporter` cannot be instantiated because it is abstract. It is designed to be extended by concrete exporter classes.

## Notes

- Each PHP file begins with `declare(strict_types=1);`.
- Each question has its own `index.php` test program.
- The test programs demonstrate valid behaviour and required failure cases.
- Generated report files are included in `output/`.

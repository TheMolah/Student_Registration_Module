# Student Registration Module

A small PHP and MySQL application for registering, viewing and
updating students.

## Features
- Register a student
- List students and view one student's details
- Update a student's details
- Validate mandatory fields, dates and email addresses
- Prevent duplicate admission numbers

## Requirements
- XAMPP (Apache, MySQL/MariaDB and PHP). Built with PHP 8.6.1.
- Composer
- Git

## Setup
<!-- The folder name matters because it appears in the web address. -->
1. Put the project in `C:\xampp\htdocs\Student_Registration_Module`.
2. In that folder, install the packages:

   ```bash
   composer install
   ```

3. Start Apache and MySQL in the XAMPP Control Panel.
4. Open http://localhost/phpmyadmin and import `database/schema.sql`.
5. If your MySQL login differs from XAMPP's default, edit
   `config/database.php`.
6. Open http://localhost/Student_Registration_Module/public/

## Running the tests
<!-- MySQL must be running for the integration test. -->
Start MySQL, then run:

```bash
vendor/bin/phpunit
```

The integration test creates and uses a separate database,
`student_registration_test`, and clears its data before each test.

## Project structure
| Folder | Purpose |
|---|---|
| `config` | Database settings |
| `database` | SQL schema |
| `public` | Web pages |
| `src` | Validation, business rules, database access and the form |
| `tests` | Unit and integration tests |

## Assumptions
- Admission number, first name, last name, date of birth and class
  are mandatory. Email is optional.
- Admission numbers are unique, ignoring capital letters and
  surrounding spaces.
- Dates of birth cannot be in the future. No age limits are applied.
- Class is entered as free text.
- A student's admission number can be changed, provided no other
  student has it.

## Limitations
- There is no login, so this is for local learning use only.
- Students cannot be deleted, as the assignment did not ask for it.
- The student list has no search or pagination.
# Reflection

<!-- Comments like this don't show in the preview. -->

## 1. Making small, focused commits
<!-- What you did, then why it helps. -->
I broke the module into small issues and aimed for each commit to
solve one of them. This helped me focus on one issue at a time and
understand the development process better.

## 2. Separating responsibilities
I kept validation, business rules, database access and web pages in
separate files. For example, StudentService decides whether a student
can be registered, while StudentRepository handles the SQL. This
helped me understand the importance of giving each file and class a
specific responsibility. It made the code easier to understand,
organise and maintain.

## 3. Using tests to find problems
My first PHPUnit test failed because it could not find the Database
class. I fixed it by rebuilding Composer's autoloader so that PHP
could locate the class. I learned that proper autoloading and class
organisation are important, and that running tests helps identify
problems early.

## What I would improve next
I would write tests before or alongside every feature, including the
web pages, so that I can find and fix problems sooner.
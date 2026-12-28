# Reflection

<!-- Comments like this don't show in the preview. -->

## 1. Making small, focused commits
<!-- What you did, then why it helps. -->
I broke the module into small issues and aimed for each commit to
solve one of them. This helped me [focus on each issue one at a time and resolve them one after the other and it also helped me understand the process better].

## 2. Separating responsibilities
I kept validation, business rules, database access and web pages in
separate files. For example, StudentService decides whether a student
can be registered, while StudentRepository handles the SQL. This
helped me [understand the importance of giving each file and class a specific responsibility. It made the code easier to organise, understand, maintain and manage].

## 3. Using tests to find problems
My first PHPUnit test failed because it could not find the Database
class. I fixed it by [rebuilding the Composer's autoloader so that PHP could locate Database class]. I learned that
[proper autoloading and class organisation are important in PHP and running tests helps identify issues that may not be obvious during development].

## What I would improve next
[I would write tests earlier in the development process and test each functionality as I build it. This would help me identify and fix problems sooner rather than waiting until the end.]
# Trainee Developer Assessment
Technical assessment project including C++, OOP, POSTGRESQL and PHP

## Section A: C++ Programming
### Student Marks Management System

### Project Description
This is a C++ console-based program that takes marks from students and calculates their academic results. It displays the total, average, highest marks, lowest marks, number of passed students, and number of failed students.

### Features
- Takes the number of students as input.
- Stores marks using an array.
- Calculates total marks.
- Calculates average marks.
- Finds the highest marks.
- Finds the lowest marks.
- Counts passed students (50 or above).
- Counts failed students (below 50).
- Checks that marks are between 0 and 100.
- Validates the number of students (1 to 100).

### Programming Concepts Used
- Functions
- Arrays
- For Loop
- While Loop
- If-Else Statements
- Variables and Data Types
- User Input and Output

### How to Run
1. Open `main.cpp` in a C++ compiler or IDE.
2. Compile and run the program.
3. Enter the number of students.
4. Enter marks for each student.
5. The program will display all calculated results.

### Sample Input
```text
Enter number of students: 5
Enter marks: 75
Enter marks: 40
Enter marks: 80
Enter marks: 50
Enter marks: 65
```

### Sample Output
```text
Total: 310
Average: 62
Highest: 80
Lowest: 40
Passed: 4
Failed: 1
```

### Error Handling
- Displays an error message if the number of students is invalid.
- Asks the user to re-enter marks if they are below 0 or above 100.


## Section B: Object-Oriented Programming (OOP)

### Employee Management System

In this section, I created a simple Employee Management System using C++. The purpose of this task was to practice basic Object-Oriented Programming concepts.

### Features

- Stores employee ID, name, and monthly salary.
- Uses private data members to keep employee information protected.
- Uses getter functions to access employee details.
- Allows salary updates through a separate function.
- Checks salary values to prevent negative salaries.
- Uses inheritance to create a Trainee class from the Employee class.
- Adds training duration for trainees.
- Displays employee and trainee details using an overridden function.

### Concepts

- Classes and Objects
- Encapsulation
- Constructors
- Getters and Setters
- Inheritance
- Function Overriding
- Virtual Functions
- Access Specifiers

### File

`oop.cpp`

While working on this task, I practiced how classes can share properties through inheritance and how functions can be overridden in a derived class. I also learned how to keep data private and access it through public member functions.

This task helped me improve my understanding of basic OOP concepts in C++.


## Section C: Database Management (SQL / PostgreSQL)

### Employee & Department Database

In this section, I designed and created two related tables (`departments` and `employees`) to practice relational database concepts and SQL queries. I implemented and tested this task using **PostgreSQL**.

### Features

- Creates `departments` and `employees` tables with Primary Key and Foreign Key relationships.
- Inserts sample records for three departments and five employees, including one empty department with no employees.
- Displays all employee records.
- Shows employee details along with their department names using `JOIN`.
- Counts the number of employees in each department (including empty departments) using `LEFT JOIN` and `GROUP BY`.
- Lists employees whose salary is above the overall average salary using a subquery.

### Concepts

- Primary Key & Foreign Key
- `JOIN` and `LEFT JOIN`
- Aggregate Functions (`COUNT`, `AVG`)
- `GROUP BY`
- Subqueries

### File

MY SQL.sql

### Challenges & Solutions

- **Auto-Increment Syntax Error:** While running the script in **PostgreSQL**, I initially used `AUTO_INCREMENT` for the primary key columns, which caused a syntax error because PostgreSQL does not support `AUTO_INCREMENT`. I fixed this by replacing `INT AUTO_INCREMENT` with `SERIAL` to automatically generate unique IDs.
- **Table Already Exists Error:** When re-running the script during testing, I encountered a `relation already exists` error because the tables were already created in the database. To resolve this, I used `DROP TABLE IF EXISTS` before creating the tables again so the script could run cleanly.

This task helped me understand how related tables work together, how to handle database re-runs, and how different SQL databases handle auto-incrementing keys.


# Section D – Employee Management System

## Project Description

This project is a basic Employee Management System developed using PHP, PostgreSQL, HTML, and CSS. It provides a simple interface for managing employee records.

## Features

- Add new employee records.
- Display employees with their department names.
- Edit existing employee details.
- Delete employees with confirmation.
- Validate email formats and prevent negative salary values.
- Manage employee records through CRUD operations.

## Technologies Used

- **PHP:** Handles application logic and database operations.
- **PostgreSQL:** Stores employee and department records.
- **HTML:** Provides the structure of forms and tables.
- **CSS:** Improves the interface through fonts, alignment, colors, and button styling.

## Project Files

- `index.php` – Contains the employee interface and CRUD functionality.
- `db.php` – Establishes the PostgreSQL database connection.
- `style.css` – Provides styling for the user interface.

## How to Run

1. Install PHP and PostgreSQL.
2. Create the database and execute the SQL script from Section C.
3. Set the database password using an environment variable.
4. Start the PHP development server.
5. Open `http://localhost:8000/index.php` in a browser.

## AI Assistance and Learning

As I had no prior experience with PHP, I relied on ChatGPT to generate the PHP code and assist me with implementation, code modifications, and troubleshooting.

With AI guidance, I worked on configuring the PHP environment, connecting PHP with PostgreSQL, resolving database connection errors, and testing the application's functionality.

I am currently learning PHP through lectures and online learning resources. Although I am still at the beginner level and need more practice to develop applications independently, this task provided me with valuable practical exposure to PHP forms, database connectivity, validation, and CRUD operations. I intend to continue improving my PHP skills through further learning and regular practice.

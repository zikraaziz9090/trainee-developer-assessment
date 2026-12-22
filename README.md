# Trainee Developer Assessment
Technical assessment project including C++, OOP, MySQL and PHP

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


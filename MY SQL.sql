DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS departments;

CREATE TABLE departments (
    department_id SERIAL PRIMARY KEY,
    department_name VARCHAR(50)
);

CREATE TABLE employees (
    employee_id SERIAL PRIMARY KEY,
    employee_name VARCHAR(50),
    email VARCHAR(50),
    salary INT,
    department_id INT REFERENCES departments(department_id)
);

INSERT INTO departments (department_name) VALUES 
('IT'),
('HR'),
('Finance');

INSERT INTO employees (employee_name, email, salary, department_id) VALUES 
('Ali', 'ali@gmail.com', 50000, 1),
('Sara', 'sara@gmail.com', 60000, 1),
('Ahmed', 'ahmed@gmail.com', 40000, 2),
('Ayesha', 'ayesha@gmail.com', 70000, 2),
('Usman', 'usman@gmail.com', 55000, NULL);

SELECT * FROM employees;

SELECT employees.employee_id, employees.employee_name, employees.email, employees.salary, departments.department_name
FROM employees
JOIN departments ON employees.department_id = departments.department_id;

SELECT departments.department_name, COUNT(employees.employee_id)
FROM departments
LEFT JOIN employees ON departments.department_id = employees.department_id
GROUP BY departments.department_name;

SELECT AVG(salary) FROM employees;

SELECT * FROM employees WHERE salary > (SELECT AVG(salary) FROM employees);

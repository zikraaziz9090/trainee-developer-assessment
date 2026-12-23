CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL
);

CREATE TABLE employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    department_id INT,
    FOREIGN KEY (department_id)
        REFERENCES departments(department_id)
);

INSERT INTO departments (department_name)
VALUES
(1,'IT'),
(2,'HR'),
(3,'Finance');

INSERT INTO employees
(employee_name, email, salary, department_id)
VALUES
('Ali', 'ali@gmail.com', 50000, 1),
('Sara', 'sara@gmail.com', 60000, 1),
('Ahmed', 'ahmed@gmail.com', 40000, 2),
('Ayesha', 'ayesha@gmail.com', 70000, 2),
('Usman', 'usman@gmail.com', 55000, 1);

SELECT * FROM employees;

SELECT
    employees.employee_id,
    employees.employee_name,
    employees.email,
    employees.salary,
    departments.department_name
FROM employees
INNER JOIN departments
ON employees.department_id = departments.department_id;


SELECT
    departments.department_name,
    COUNT(employees.employee_id) AS total_employees
FROM departments
LEFT JOIN employees
ON departments.department_id = employees.department_id
GROUP BY departments.department_id, departments.department_name;

SELECT AVG(salary) FROM employees;


SELECT *
FROM employees
WHERE salary > (
    SELECT AVG(salary)
    FROM employees
);




<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['employee_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $salary = $_POST['salary'] ?? '';
    $department = $_POST['department_id'] ?? '';
    $id = $_POST['employee_id'] ?? '';

    if ($name === '' || $email === '' || $salary === '' || $department === '') {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (!is_numeric($salary) || $salary < 0) {
        $message = "Salary cannot be negative.";
    } else {
        if ($id !== '') {
            $result = pg_query_params($conn,
                "UPDATE employees SET employee_name=$1, email=$2, salary=$3, department_id=$4 WHERE employee_id=$5",
                [$name, $email, $salary, $department, $id]
            );
        } else {
            $result = pg_query_params($conn,
                "INSERT INTO employees (employee_name, email, salary, department_id) VALUES ($1,$2,$3,$4)",
                [$name, $email, $salary, $department]
            );
        }

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $message = "Operation failed: " . pg_last_error($conn);
        }
    }
}

if (isset($_GET['delete'])) {
    $result = pg_query_params($conn,
        "DELETE FROM employees WHERE employee_id=$1",
        [(int)$_GET['delete']]
    );

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        $message = "Delete failed: " . pg_last_error($conn);
    }
}

$editEmployee = null;

if (isset($_GET['edit'])) {
    $result = pg_query_params($conn,
        "SELECT * FROM employees WHERE employee_id=$1",
        [(int)$_GET['edit']]
    );
    $editEmployee = pg_fetch_assoc($result);
}

$departments = pg_query($conn, "SELECT * FROM departments ORDER BY department_id");

$employees = pg_query($conn,
    "SELECT employees.*, departments.department_name
     FROM employees
     LEFT JOIN departments
     ON employees.department_id = departments.department_id
     ORDER BY employees.employee_id"
);

if (!$employees || !$departments) {
    die("Unable to load records: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Employee Management System</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<h2><?php echo $editEmployee ? "Edit Employee" : "Add New Employee"; ?></h2>

<form method="POST">

    <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars($editEmployee['employee_id'] ?? ''); ?>">

    <label>Employee Name:</label>
    <input type="text" name="employee_name" required value="<?php echo htmlspecialchars($editEmployee['employee_name'] ?? ''); ?>">

    <br><br>

    <label>Email:</label>
    <input type="email" name="email" required value="<?php echo htmlspecialchars($editEmployee['email'] ?? ''); ?>">

    <br><br>

    <label>Salary:</label>
    <input type="number" name="salary" min="0" required value="<?php echo htmlspecialchars($editEmployee['salary'] ?? ''); ?>">

    <br><br>

    <label>Department:</label>
    <select name="department_id" required>
        <option value="">Select Department</option>
        <?php while ($dept = pg_fetch_assoc($departments)) { ?>
            <option value="<?php echo $dept['department_id']; ?>"
                <?php echo (($editEmployee['department_id'] ?? '') == $dept['department_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($dept['department_name']); ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <button type="submit">
        <?php echo $editEmployee ? "Update Employee" : "Add Employee"; ?>
    </button>

</form>

<h2>Employee Records</h2>

<table border="1">
    <thead>
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Salary</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($emp = pg_fetch_assoc($employees)) { ?>
            <tr>
                <td><?php echo $emp['employee_id']; ?></td>
                <td><?php echo htmlspecialchars($emp['employee_name']); ?></td>
                <td><?php echo htmlspecialchars($emp['email']); ?></td>
                <td><?php echo htmlspecialchars($emp['salary']); ?></td>
                <td><?php echo htmlspecialchars($emp['department_name'] ?? 'None'); ?></td>
                <td>
                    <a href="index.php?edit=<?php echo $emp['employee_id']; ?>">Edit</a>
                    |
                    <a href="index.php?delete=<?php echo $emp['employee_id']; ?>" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>

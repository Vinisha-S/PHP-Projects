<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = $_POST['course_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO enrollments (course_id, student_name, email) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $course_id, $name, $email);

    if ($stmt->execute()) {
        $success = true;
    } else {
        $success = false;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Status</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="message">
        <?php if ($success): ?>
            <p>Registered successfully!</p>
        <?php else: ?>
            <p>Registration failed. Please try again.</p>
        <?php endif; ?>
    </div>

    <a class="back-link" href="index.php">Back to courses</a>
</div>

</body>
</html>

<?php $conn->close(); ?>

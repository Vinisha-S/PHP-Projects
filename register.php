<?php
include 'db.php';

$course_id = $_GET['course_id'];
$course = $conn->query("SELECT * FROM courses WHERE id = $course_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register for Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Register for <?php echo $course['course_name']; ?></h1>

    <form action="success.php" method="post">
        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" required><br><br>
        <label for="email">Email:</label>
        <input type="email" name="email" required><br><br>
        <input type="submit" name="register" class="register-btn" value="Register">
    </form>
</div>

</body>
</html>

<?php $conn->close(); ?>

<?php
include 'db.php';

$courses = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Available Courses</h1>

    <?php while($course = $courses->fetch_assoc()): ?>
        <div class="course">
            <h2><?php echo $course['course_name']; ?></h2>
            
            <a class="enroll-btn" href="register.php?course_id=<?php echo $course['id']; ?>">Enroll</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>

<?php $conn->close(); ?>

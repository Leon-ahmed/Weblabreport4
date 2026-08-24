<?php
include "db.php";

$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduManage - Student Management</title>

    <link rel="stylesheet" href="style.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >
</head>

<body>

<nav class="navbar">
    <div class="nav-container">

        <a href="index.php" class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            EduManage
        </a>

        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="#students">Students</a>
            <a href="#about">About</a>

            <a href="student.php" class="nav-btn">
                <i class="fa-solid fa-plus"></i>
                Add Student
            </a>
        </div>

    </div>
</nav>

<section class="hero">

    <div class="hero-content">

        <div class="hero-text">

            <span class="hero-tag">
                STUDENT MANAGEMENT SYSTEM
            </span>

            <h1>
                Manage Your Students
                <span>Simply & Efficiently</span>
            </h1>

            <p>
                Add, view, update and manage student information
                easily from one simple platform.
            </p>

            <div class="hero-buttons">

                <a href="student.php" class="primary-btn">
                    <i class="fa-solid fa-plus"></i>
                    Add New Student
                </a>

                <a href="#students" class="secondary-btn">
                    <i class="fa-solid fa-users"></i>
                    View Students
                </a>

            </div>

        </div>

        <div class="hero-image">

            <div class="floating-card card-one">

                <i class="fa-solid fa-user-graduate"></i>

                <div>
                    <strong>Students</strong>
                    <small>Manage easily</small>
                </div>

            </div>

            <div class="hero-circle">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div class="floating-card card-two">

                <i class="fa-solid fa-circle-check"></i>

                <div>
                    <strong>Easy Management</strong>
                    <small>Fast & Simple</small>
                </div>

            </div>

        </div>

    </div>

</section>

<section class="students-section" id="students">

    <div class="section-header">

        <div>
            <span class="section-tag">
                OUR STUDENTS
            </span>

            <h2>Student List</h2>

            <p>
                View and manage all registered students.
            </p>
        </div>

      

    </div>

    <div class="student-container">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <?php while ($student = mysqli_fetch_assoc($result)) { ?>

                <div class="student-card">

                    <div class="student-image">

                        <?php if ($student['image'] != "") { ?>

                            <img
                                src="uploads/<?php echo htmlspecialchars($student['image']); ?>"
                                alt="Student"
                            >

                        <?php } else { ?>

                            <div class="no-image">
                                <i class="fa-solid fa-user"></i>
                            </div>

                        <?php } ?>

                    </div>

                    <div class="student-info">

                        <h3>
                            <?php echo htmlspecialchars($student['name']); ?>
                        </h3>

                        <div class="info-row">

                            <span class="info-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </span>

                            <div>
                                <small>Email</small>
                                <p>
                                    <?php echo htmlspecialchars($student['email']); ?>
                                </p>
                            </div>

                        </div>

                        <div class="info-row">

                            <span class="info-icon">
                                <i class="fa-solid fa-phone"></i>
                            </span>

                            <div>
                                <small>Phone</small>
                                <p>
                                    <?php echo htmlspecialchars($student['phone']); ?>
                                </p>
                            </div>

                        </div>

                        <div class="info-row">

                            <span class="info-icon">
                                <i class="fa-solid fa-building-columns"></i>
                            </span>

                            <div>
                                <small>Department</small>
                                <p>
                                    <?php echo htmlspecialchars($student['department']); ?>
                                </p>
                            </div>

                        </div>

                        <div class="actions">

                            <a
                                href="edit.php?id=<?php echo (int)$student['id']; ?>"
                                class="edit-btn"
                            >
                                <i class="fa-solid fa-pen-to-square"></i>
                                Edit
                            </a>

                            <a
                                href="delete.php?id=<?php echo (int)$student['id']; ?>"
                                class="delete-btn"
                                onclick="return confirmDelete()"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>

                <h3>No Students Found</h3>

                <p>
                    There are currently no students in the system.
                </p>

                <a href="student.php" class="primary-btn">
                    <i class="fa-solid fa-user-plus"></i>
                    Add First Student
                </a>

            </div>

        <?php } ?>

    </div>

</section>

<section class="about-section" id="about">

    <div class="about-content">

        <span class="section-tag">
            ABOUT THE SYSTEM
        </span>

        <h2>Simple Student Management</h2>

        <p>
            EduManage is a simple student management system that
            allows you to store and manage student information.
            You can add new students, view their details, update
            information and remove students when necessary.
        </p>

        <div class="features">

            <div class="feature">

                <span>
                    <i class="fa-solid fa-user-plus"></i>
                </span>

                <h3>Add</h3>

                <p>
                    Add new student information.
                </p>

            </div>

            <div class="feature">

                <span>
                    <i class="fa-solid fa-eye"></i>
                </span>

                <h3>View</h3>

                <p>
                    View all registered students.
                </p>

            </div>

            <div class="feature">

                <span>
                    <i class="fa-solid fa-pen-to-square"></i>
                </span>

                <h3>Update</h3>

                <p>
                    Edit student information easily.
                </p>

            </div>

            <div class="feature">

                <span>
                    <i class="fa-solid fa-trash"></i>
                </span>

                <h3>Delete</h3>

                <p>
                    Remove unwanted student records.
                </p>

            </div>

        </div>

    </div>

</section>

<footer class="footer">

    <div class="footer-container">

        <div class="footer-brand">

            <a href="index.php" class="logo">
                <i class="fa-solid fa-graduation-cap"></i>
                EduManage
            </a>

            <p>
                A simple and efficient student management system
                for managing student information.
            </p>

        </div>

        <div class="footer-links">

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>
            <a href="#students">Students</a>
            <a href="#about">About</a>
            <a href="student.php">Add Student</a>

        </div>

        <div class="footer-info">

            <h3>Technology</h3>

            <p>
                <i class="fa-brands fa-php"></i>
                PHP
            </p>

            <p>
                <i class="fa-solid fa-database"></i>
                MySQL
            </p>

            <p>
                <i class="fa-brands fa-html5"></i>
                HTML & CSS
            </p>

            <p>
                <i class="fa-brands fa-js"></i>
                JavaScript
            </p>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            © 2026 EduManage. All Rights Reserved.
        </p>

    </div>

</footer>

<script src="script.js"></script>

</body>
</html>
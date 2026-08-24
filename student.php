<?php

include "db.php";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    // Image upload
    $image = "";

    if ($_FILES['image']['name'] != "") {

        $image = $_FILES['image']['name'];

        $tmp_name = $_FILES['image']['tmp_name'];

        move_uploaded_file(
            $tmp_name,
            "uploads/" . $image
        );
    }

    // Insert data
    $sql = "INSERT INTO students
            (name, email, phone, department, image)
            VALUES
            ('$name', '$email', '$phone', '$department', '$image')";

    if (mysqli_query($conn, $sql)) {

        header("Location: index.php");

        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Student</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <h1>Add Student</h1>

    <a href="index.php" class="add-btn">
        Back
    </a>

</header>

<div class="form-container">

    <h2>Student Information</h2>

    <form
        method="POST"
        enctype="multipart/form-data"
        onsubmit="return validateForm()"
    >

        <label>Name</label>

        <input
            type="text"
            name="name"
            id="name"
            placeholder="Enter name"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            placeholder="Enter email"
            required
        >

        <label>Phone</label>

        <input
            type="text"
            name="phone"
            placeholder="Enter phone"
        >

        <label>Department</label>

        <select name="department" required>

            <option value="">Select Department</option>

            <option value="CSE">CSE</option>

            <option value="EEE">EEE</option>

            <option value="BBA">BBA</option>

            <option value="English">English</option>

        </select>

        <label>Student Image</label>

        <input
            type="file"
            name="image"
            accept="image/*"
        >

        <button type="submit" name="submit">
            Add Student
        </button>

    </form>

</div>

<script src="script.js"></script>

</body>

</html>
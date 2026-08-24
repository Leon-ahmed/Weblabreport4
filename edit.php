<?php

include "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM students WHERE id = $id";

$result = mysqli_query($conn, $sql);

$student = mysqli_fetch_assoc($result);


if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $image = $student['image'];

    // New image
    if ($_FILES['image']['name'] != "") {

        $image = $_FILES['image']['name'];

        $tmp_name = $_FILES['image']['tmp_name'];

        move_uploaded_file(
            $tmp_name,
            "uploads/" . $image
        );
    }

    $sql = "UPDATE students SET

            name = '$name',
            email = '$email',
            phone = '$phone',
            department = '$department',
            image = '$image'

            WHERE id = $id";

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

    <title>Edit Student</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header>

    <h1>Edit Student</h1>

    <a href="index.php" class="add-btn">
        Back
    </a>

</header>

<div class="form-container">

    <h2>Edit Information</h2>

    <form
        method="POST"
        enctype="multipart/form-data"
    >

        <label>Name</label>

        <input
            type="text"
            name="name"
            value="<?php echo $student['name']; ?>"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?php echo $student['email']; ?>"
            required
        >

        <label>Phone</label>

        <input
            type="text"
            name="phone"
            value="<?php echo $student['phone']; ?>"
        >

        <label>Department</label>

        <select name="department">

            <option value="CSE"
                <?php
                if ($student['department'] == "CSE")
                    echo "selected";
                ?>>
                CSE
            </option>

            <option value="EEE"
                <?php
                if ($student['department'] == "EEE")
                    echo "selected";
                ?>>
                EEE
            </option>

            <option value="BBA"
                <?php
                if ($student['department'] == "BBA")
                    echo "selected";
                ?>>
                BBA
            </option>

            <option value="English"
                <?php
                if ($student['department'] == "English")
                    echo "selected";
                ?>>
                English
            </option>

        </select>

        <label>Change Image</label>

        <input
            type="file"
            name="image"
            accept="image/*"
        >

        <button type="submit" name="update">
            Update Student
        </button>

    </form>

</div>

</body>

</html>
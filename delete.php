<?php

include "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit();
}

$sql = "DELETE FROM students WHERE id = $id";

if (mysqli_query($conn, $sql)) {

    header("Location: index.php");

    exit();

} else {

    echo "Error deleting student";

}

?>
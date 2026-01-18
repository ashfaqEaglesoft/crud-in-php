<?php
include_once('includes/config.php');

if (!isset($_GET['id'])) {
    header('Location: display.php');
    exit;
}

$id = $_GET['id'];

// DELETE QUERY
$query = "DELETE FROM reg WHERE id = $id";

if (mysqli_query($con, $query)) {
    echo "<script>
        alert('Record deleted successfully');
        window.location.href='display.php';
    </script>";
} else {
    echo "Delete failed: " . mysqli_error($con);
}
?>

<?php
require_once "conn.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Delete the record
    $sql = "DELETE FROM results WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("location: index.php?message=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("location: index.php");
}
?>
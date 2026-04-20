<?php
require_once "conn.php";

if(isset($_POST['submit'])){
    
    // Get form data
    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $marks = trim($_POST['marks']);
    
    // Validate input
    if($name != "" && $grade != "" && $marks != ""){
        
        // Validate marks is numeric and between 0-100
        if(is_numeric($marks) && $marks >= 0 && $marks <= 100){
            
            // Using prepared statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO results (`name`, `class`, `marks`) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $name, $grade, $marks);
            
            if ($stmt->execute()) {
                // Close statement
                $stmt->close();
                // Redirect to index page with success message
                header("location: index.php?message=added");
                exit();
            } else {
                // Database error
                echo "<div style='color: red; text-align: center; margin-top: 50px;'>";
                echo "<h3>Something went wrong. Please try again later.</h3>";
                echo "<p>Error: " . $conn->error . "</p>";
                echo "<a href='index.php'>Go Back</a>";
                echo "</div>";
            }
            $stmt->close();
        } else {
            // Invalid marks
            echo "<div style='color: red; text-align: center; margin-top: 50px;'>";
            echo "<h3>Invalid Marks!</h3>";
            echo "<p>Marks must be a number between 0 and 100.</p>";
            echo "<a href='index.php'>Go Back</a>";
            echo "</div>";
        }
    } else {
        // Empty fields
        echo "<div style='color: red; text-align: center; margin-top: 50px;'>";
        echo "<h3>Error!</h3>";
        echo "<p>Name, Class and Marks cannot be empty!</p>";
        echo "<a href='index.php'>Go Back</a>";
        echo "</div>";
    }
} else {
    // If someone tries to access this file directly without submitting the form
    header("location: index.php");
    exit();
}
?>
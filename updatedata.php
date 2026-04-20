<?php
require_once "conn.php";

// Handle update submission
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $grade = $_POST['grade'];
    $marks = $_POST['marks'];
    
    if($name != "" && $grade != "" && $marks != "") {
        $sql = "UPDATE results SET name='$name', class='$grade', marks='$marks' WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            header("location: index.php?message=updated");
        } else {
            echo "Something went wrong. Please try again later.";
        }
    } else {
        echo "Name, Class and Marks cannot be empty!";
    }
}

// Get student data for editing
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM results WHERE id = $id";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['name'];
        $grade = $row['class'];
        $marks = $row['marks'];
    } else {
        header("location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <section>
        <h1 style="text-align: center;margin: 50px 0;">Edit Student Information</h1>
        <div class="container">
            <form action="updatedata.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="row">
                    <div class="form-group col-lg-4">
                        <label for="">Student Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $name; ?>" required>
                    </div>
                    <div class="form-group col-lg-3">
                        <label for="">Grade</label>
                        <select name="grade" class="form-control" required>
                            <option value="">Select a Grade</option>
                            <option value="grade6" <?php echo ($grade == 'grade6') ? 'selected' : ''; ?>>Grade 6</option>
                            <option value="grade7" <?php echo ($grade == 'grade7') ? 'selected' : ''; ?>>Grade 7</option>
                            <option value="grade8" <?php echo ($grade == 'grade8') ? 'selected' : ''; ?>>Grade 8</option>
                            <option value="grade9" <?php echo ($grade == 'grade9') ? 'selected' : ''; ?>>Grade 9</option>
                            <option value="grade10" <?php echo ($grade == 'grade10') ? 'selected' : ''; ?>>Grade 10</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-3">
                        <label for="">Marks</label>
                        <input type="number" name="marks" class="form-control" value="<?php echo $marks; ?>" required>
                    </div>
                    <div class="form-group col-lg-2" style="display: grid;align-items: flex-end;">
                        <input type="submit" name="update" class="btn btn-primary" value="Update">
                        <a href="index.php" class="btn btn-secondary mt-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </section>
</body>
</html>
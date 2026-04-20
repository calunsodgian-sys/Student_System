<?php
require_once "conn.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM results WHERE id = $id";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $name = $row['name'];
        $grade = $row['class'];
        $marks = $row['marks'];
    } else {
        header("location: index.php");
    }
} else {
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <section>
        <h1 style="text-align: center;margin: 50px 0;">Student Details</h1>
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px;">Student ID</th>
                            <td><?php echo $id; ?></td>
                        </tr>
                        <tr>
                            <th>Student Name</th>
                            <td><?php echo $name; ?></td>
                        </tr>
                        <tr>
                            <th>Grade</th>
                            <td>
                                <?php 
                                    switch($grade) {
                                        case 'grade6': echo 'Grade 6'; break;
                                        case 'grade7': echo 'Grade 7'; break;
                                        case 'grade8': echo 'Grade 8'; break;
                                        case 'grade9': echo 'Grade 9'; break;
                                        case 'grade10': echo 'Grade 10'; break;
                                        default: echo $grade;
                                    }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Marks</th>
                            <td><?php echo $marks; ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php 
                                    if($marks >= 75) {
                                        echo '<span class="badge bg-success">Distinction</span>';
                                    } elseif($marks >= 60) {
                                        echo '<span class="badge bg-primary">First Class</span>';
                                    } elseif($marks >= 50) {
                                        echo '<span class="badge bg-info">Second Class</span>';
                                    } elseif($marks >= 35) {
                                        echo '<span class="badge bg-warning">Pass</span>';
                                    } else {
                                        echo '<span class="badge bg-danger">Fail</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                    </table>
                    <a href="index.php" class="btn btn-secondary">Back to List</a>
                    <a href="updatedata.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit</a>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
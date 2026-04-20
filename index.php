<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP - MYSQL - CRUD</title>
    <!-- CSS only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2"
        crossorigin="anonymous"></script>
</head>

<body>
    <section>
        <h1 style="text-align: center;margin: 50px 0;">PHP CRUD operations with MySQL</h1>
        
        <div class="container">
            <!-- Success/Error Messages -->
            <?php
            if(isset($_GET['message'])) {
                $message = $_GET['message'];
                if($message == 'deleted') {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Record deleted successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                } elseif($message == 'updated') {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            Record updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                } elseif($message == 'added') {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            Record added successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                }
            }
            ?>
            
            <!-- Add Student Form -->
            <form action="adddata.php" method="post">
               <div class="row">
                    <div class="form-group col-lg-4">
                        <label for="">Student Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="form-group col-lg-3">
                        <label for="">Grade</label>
                        <select name="grade" id="grade" class="form-control" required>
                            <option value="">Select a Grade</option>
                            <option value="grade6">Grade 6</option>
                            <option value="grade7">Grade 7</option>
                            <option value="grade8">Grade 8</option>
                            <option value="grade9">Grade 9</option>
                            <option value="grade10">Grade 10</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-3">
                        <label for="">Marks</label>
                        <input type="number" name="marks" id="marks" class="form-control" min="0" max="100" required>
                    </div>
                    <div class="form-group col-lg-2" style="display: grid;align-items: flex-end;">
                        <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Add Student">
                    </div>
               </div>
            </form>
        </div>
    </section>

    <!-- Students List Table -->
    <section style="margin: 50px 0;">
        <div class="container">
            <h3 style="margin-bottom: 20px;">Student Records</h3>
            <table class="table table-dark table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Student Name</th>
                        <th scope="col">Grade</th>
                        <th scope="col">Marks</th>
                        <th scope="col">Status</th>
                        <th scope="col" colspan="2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        require_once "conn.php";
                        $sql_query = "SELECT * FROM results ORDER BY id DESC";
                        if ($result = $conn->query($sql_query)) {
                            if($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) { 
                                    $Id = $row['id'];
                                    $Name = $row['name'];
                                    $Grade = $row['class'];
                                    $Marks = $row['marks'];
                                    
                                    // Determine status based on marks
                                    if($Marks >= 75) {
                                        $status = '<span class="badge bg-success">Distinction</span>';
                                    } elseif($Marks >= 60) {
                                        $status = '<span class="badge bg-primary">First Class</span>';
                                    } elseif($Marks >= 50) {
                                        $status = '<span class="badge bg-info">Second Class</span>';
                                    } elseif($Marks >= 35) {
                                        $status = '<span class="badge bg-warning">Pass</span>';
                                    } else {
                                        $status = '<span class="badge bg-danger">Fail</span>';
                                    }
                    ?>
                    
                    <tr class="trow">
                        <td><?php echo $Id; ?></td>
                        <td><?php echo htmlspecialchars($Name); ?></td>
                        <td>
                            <?php 
                                switch($Grade) {
                                    case 'grade6': echo 'Grade 6'; break;
                                    case 'grade7': echo 'Grade 7'; break;
                                    case 'grade8': echo 'Grade 8'; break;
                                    case 'grade9': echo 'Grade 9'; break;
                                    case 'grade10': echo 'Grade 10'; break;
                                    default: echo $Grade;
                                }
                            ?>
                        </td>
                        <td><?php echo $Marks; ?></td>
                        <td><?php echo $status; ?></td>
                        <td>
                            <a href="viewdata.php?id=<?php echo $Id; ?>" class="btn btn-info btn-sm">View</a>
                        </td>
                        <td>
                            <a href="updatedata.php?id=<?php echo $Id; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="deletedata.php?id=<?php echo $Id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student record?')">Delete</a>
                        </td>
                    </tr>

                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="6" class="text-center">No records found</td></tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" class="text-center">Error loading records</td></tr>';
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</body>

</html>
<?php 
include 'week_10_cn.php';

// Handle delete request
if(isset($_GET['stuid'])){
    $stuid = $_GET['stuid'];
    $sql = "DELETE FROM tbl_student WHERE id='$stuid'";
    if ($myCon->query($sql) === TRUE) {
        header("Location: week_11_01.php?sms=3");
    } else {
        header("Location: week_11_01.php?sms=4");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
<?php include 'week_10_nav.php'; ?>

    <div class="container mt-4">
        <h1> Student List</h1>
       <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>DoB</th>
                <th>Address</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            $sql="SELECT * FROM `tbl_student` ORDER BY id DESC";
            $qr = $myCon->query($sql);
            $i=1;
            while($row=$qr->fetch_assoc()){
                echo '
                <tr>
                    <td>'.$row['id'].'</td>
                    <td>'.$row['name'].'</td>
                    <td>'.$row['gender'].'</td>
                    <td>'.$row['dob'].'</td>
                    <td>'.$row['address'].'</td>
                    <td>'.$row['phone'].'</td>
                    <td> 
                    <a href="week_11_01.php?id='.$row['id'].'" class="btn btn-sm btn-primary">Select</a>
                    <a href="week_10_01.php?stuid='.$row['id'].'" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\');">Delete</a>

                    </td>
                </tr>
                ';
                $i++;
            }
            ?>
        </tbody>
    </table>
    </div><!-- end container --> 
</body>
</html>
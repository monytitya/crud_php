<?php include 'week_10_cn.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</head>

<body>

    <?php include 'week_10_nav.php'; ?>
    <div class="container mt-4">
        <h1> Form Student</h1>
        <?php
        if (isset($_REQUEST['sms'])) {
            $sms = $_REQUEST['sms'];
            if ($sms == 1) {
                echo "<div class='alert alert-success'>Success</div>";
            } else if ($sms == 2) {
                echo "<div class='alert alert-danger'>Error</div>";
            } else if ($sms == 3) {
                echo "<div class='alert alert-success'>Deleted Successfully</div>";
            } else if ($sms == 4) {
                echo "<div class='alert alert-danger'>Delete Error</div>";
            }
        }
        // insert
        if (isset($_POST['btnADD'])) {
            $txtname = $_POST['txtName'];
            $cboGender = $_POST['cboGender'];
            $txtDoB = $_POST['txtDoB'];
            $txtPhone = $_POST['txtPhone'];
            $txtAddress = $_POST['txtAddress'];

            $sql = "INSERT INTO tbl_student(name, gender, dob, address, phone) VALUES(?, ?, ?, ?, ?)";
            $stmt = $myCon->prepare($sql);
            $stmt->bind_param("sssss", $txtname, $cboGender, $txtDoB, $txtAddress, $txtPhone);
            if ($stmt->execute()) {
                header("Location: week_11_01.php?sms=1");
            } else {
                header("Location: week_11_01.php?sms=2");
            }
        }
        // update
        if (isset($_POST['btnUPDATE'])) {
            $txtname = $_POST['txtName'];
            $cboGender = $_POST['cboGender'];
            $txtDoB = $_POST['txtDoB'];
            $txtPhone = $_POST['txtPhone'];
            $txtAddress = $_POST['txtAddress'];

            $sql = "UPDATE tbl_student SET name=?, gender=?, dob=?, address=?, phone=? WHERE id=?";
            $stmt = $myCon->prepare($sql);
            $stmt->bind_param("sssssi", $txtname, $cboGender, $txtDoB, $txtAddress, $txtPhone, $id);
            if ($stmt->execute()) {
                header("Location: week_11_01.php?sms=1");
            } else {
                header("Location: week_11_01.php?sms=2");
            }
        }
        // delete
        if (isset($_REQUEST['btnDELETE'])) {
            $id = $_REQUEST['id'];
            $sql = "DELETE FROM tbl_student WHERE id=?";
            $stmt = $myCon->prepare($sql);
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                header("Location: week_11_01.php?sms=3");
            } else {
                header("Location: week_11_01.php?sms=4");
            }
        }
        if (isset($_REQUEST['id'])) {
            $id = $_REQUEST['id'];
            $stmt = $myCon->prepare("SELECT * FROM tbl_student WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $frm = $result->fetch_assoc();
            //var_dump($frm);
        } else {
            $id = 0;
            $frm = array('name' => '', 'gender' => 'M', 'dob' => '', 'address' => '', 'phone' => '');
        }

        ?>
        <form method="post">
            <div class="row">
                <div class="col-md-6 mt-3">
                    <label for="txtName">Name </label>
                    <input type="text" name="txtName" id="txtName" class="form-control" placeholder="Input Name"
                        value="<?php echo $frm['name']; ?>">
                </div>
                <div class="col-md-6 mt-3">
                    <label for="cboGender">Gender </label>
                    <select name="cboGender" id="cboGender" class="form-select">
                        <option value="M" <?php if ($frm['gender'] == "M") echo "selected"; ?>> Male </option>
                        <option value="F" <?php if ($frm['gender'] == "F") echo "selected"; ?>> Female </option>
                    </select>
                </div>
                <div class="col-md-6 mt-3">
                    <label for="txtDoB">Date of Birth </label>
                    <input type="date" name="txtDoB" id="txtDoB" class="form-control"
                        value="<?php echo $frm['dob']; ?>">
                </div>
                <div class="col-md-6 mt-3">
                    <label for="txtPhone">Phone Number</label>
                    <input type="text" name="txtPhone" id="txtPhone" class="form-control"
                        placeholder="Input Phone Number" value="<?php echo $frm['phone']; ?>">
                </div>
                <div class="col-md-12 mt-3">
                    <label for="txtAddress">Address</label>
                    <input type="text" name="txtAddress" id="txtAddress" class="form-control" placeholder="Input add"
                        value="<?php echo $frm['address']; ?>">
                </div>
                <div class="col-md-12 mt-3 text-end">
                    <?php
                    if ($id == 0) {
                        echo '<input type="submit" value="ADD" class="btn btn-primary" name="btnADD">';
                    } else {
                        echo '<input type="submit" value="UPDATE" class="btn btn-primary" name="btnUPDATE">';
                        echo '<input type="submit" value="DELETE" class="btn btn-danger" name="btnDELETE" onclick="return confirm(\'Are you sure you want to delete?\');">';
                        echo '<a href="week_11_01.php" class="btn btn-secondary">Clear</a>';
                    }
                    ?>
                </div>

            </div><!-- end row -->
        </form>

        <hr class="my-4">
        <h3>Student List</h3>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Address</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $myCon->query("SELECT * FROM tbl_student ORDER BY id DESC");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr style='cursor: pointer;' onclick=\"window.location.href='week_11_01.php?id=" . $row['id'] . "';\">";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['gender'] . "</td>";
                        echo "<td>" . $row['dob'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>";
                        echo "<td>" . $row['phone'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No students found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div><!-- end container -->

</body>

</html>
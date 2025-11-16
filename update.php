<?php
include 'connect.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $select = mysqli_query($conn, "SELECT * FROM student WHERE id='$id'");
    $row = mysqli_fetch_assoc($select);
     if (!$row) {
        echo "No student found with ID $id";
        exit;
    }
}else{
    echo "No student id found!";
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
</head>
<body>
    <center>
        <h1>Update Student</h1>
        <form action="" method="POST">
            Firstname: <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>" required><br><br>
            Lastname: <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>" required><br><br>
            password: <input type="password" name="phone_number" value="<?php echo $row['password']; ?>" required><br><br>
            email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
            email:
        </form>
        <br>
        <?php
if (isset($_POST['update'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $update  = mysqli_query($conn,"UPDATE student SET firstname='$firstname',lastname='$lastname',password='$password',email='$email' WHERE id='$id' ");
    if ($update) {
        echo "<script>
                alert('Student updated successfully');
                window.location.href='select.php';
              </script>";
    } else {
        echo "<script>
       alert(' Update failed');
       window.location.href='select.php';
        </script>";
        
    }
}
?>
    </center>
</body>
</html>

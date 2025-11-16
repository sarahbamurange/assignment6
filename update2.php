
<?php
include "connect.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
}else{
    echo "No student id found!";
}

$select = mysqli_query($connect,"SELECT * from student WHERE id=$id");
$row = mysqli_fetch_assoc($select);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist\css\bootstrap.css">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist\js\bootstrap.js">
    <title>Document</title>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="bg-white shadow p-4 rounded w-100" style="max-width: 400px;">
         <div class="container mt-3">
            <h2 class="text-center"> Login Form</h2>
        <form action="" method="POST">
      <div class="mb-3">
        <label>Firstname</label>
        <input type="text" name="firstname" class="form-control" value="<?php echo $row['firstname']; ?>" placeholder="Enter your Firstname" required />
      </div>
      <div class="mb-3">
        <label>Lastname</label>
        <input type="text" name="lastname" class="form-control" value="<?php echo $row['lastname']; ?>" placeholder="Enter your lastnumber" required />
      </div>
      <div class="mb-3">
        <label>Phone number</label>
        <input type="number" name="phone" class="form-control" value="<?php echo $row['phone']; ?>" placeholder="input your number" required />
      </div>
      <div class="mb-3">
        <label>Gender:</label><br>
    <select name="gender" class="form-control" value="<?php echo $row['gender']; ?>" required>
        <option value="">--Select Gender--</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>
      </div>
      <input type="submit" name="update" class="btn btn-primary" value="Update">
    </form>
    </div>
    </div>

    <?php
    if(isset($_POST['update'])){
      $firstname = $_POST['firstname'];
      $lastname = $_POST['lastname'];
      $phone = $_POST['phone'];
      $gender = $_POST['gender'];

      $update  = mysqli_query($connect,"UPDATE student SET firstname='$firstname',lastname='$lastname',phone='$phone',gender='$gender' WHERE id='$id' ");

      if($update){
        echo "<script>
        alert('Student well Updated!');
        window.location='view.php';
        </script>";
      }else{
        echo "<script>
        alert('Student Not updated!');
        window.location='view.php';
        </script>";
      }
    }
    ?>
   
</body>
</html>
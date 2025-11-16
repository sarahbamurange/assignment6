<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <fieldset>
            <h1>Fill this form</h1>
        <form action="#" method="POST">
            <b><label for="">FIRSTNAME:</label></b>
            <input type="text" name="firstname" id="" placeholder="Enter your firstname" ><br><br>
             <b><label for="">LASTNAME:</label></b>
            <input type="text" name="lastname" id="" placeholder="Enter your lastname" ><br><br>
             <b><label for="">PASSWORD:</label></b>
            <input type="password" name="password"  placeholder="Enter your password" ><br><br>
            <b><label for="">EMAIL::</label></b>
            <input type="email" name="email" id="" placeholder="Enter your email"><br><br>
            <input type="submit" name="send" value="send">
        </form>
        
        </fieldset>
    </center>
    <?php
   if (isset($_POST['send'])) {
    $firstname=$_POST['firstname'];
    $lastname=$_POST['lastname'];
    $password = $_POST['password'];
    $hashed = password_hash($password,PASSWORD_DEFAULT);
     $email = $_POST['email'];


    $ins=mysqli_query($conn,"INSERT INTO student(firstname,lastname,password,email) Values ('$firstname','$lastname','$hashed','$email')");
    if ($ins) {
       echo "
       <script>
       alert (' data well inserted');
       window.location.href = 'select.php';
       </script>";
    }else {
        echo "not well inserted";
    }
   }
    ?>
</body>
</html>
<style>
    fieldset{
        width: 500px;
        height: 350px;
        border-radius:20px;
        background-color:lightgray;
        border-color:black;
        
    
    }
    body{
        background:#ffb6c1;
    }
</style>
<?php
session_start();
include 'connect.php';
if (isset($_POST['login'])) {
    $firstname = $_POST['firstname'];
    $password = $_POST['password'];
    $email = $_POST['email'];

     $query = mysqli_query($conn, "SELECT * FROM student WHERE firstname='$firstname' AND email='$email'");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['firstname'];
            echo "<script>
            alert('Login successful'); 
            window.location.href='form.php';</script>";
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('User not found');</script>";
    }
}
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
            <input type="text" name="firstname"  placeholder="Enter your firstname" ><br><br>
             <b><label for="">PASSWORD:</label></b>
            <input type="password" name="password"  placeholder="Enter your password" ><br><br>
            <b><label for="">EMAIL::</label></b>
            <input type="email" name="email"  placeholder="Enter your email"><br><br>
            <input type="submit" name="login" value="login">
        </form>
        
        </fieldset>
    </center>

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
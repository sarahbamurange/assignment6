<?php
include 'connect.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Students</title>
</head>
<body>
    <center>
  <h1>Student list</h1>
  <button><a href="form.php">add student</a></button>
    <table border="1" cellpadding="6" cellspacing="0">
     <tr>
      <th>Id</th>
      <th>Firstname</th>
      <th>Lastname</th>
      <th>Email</th>
      <th>Action</th>
     </tr>

     <?php

     $select = mysqli_query($conn,"SELECT*FROM student");
     if(mysqli_num_rows($select) > 0){
      while($rows=mysqli_fetch_assoc($select)){
        echo "<tr>";
        echo "<td>".$rows['id']."</td>";
        echo "<td>".$rows['firstname']."</td>";
        echo "<td>".$rows['lastname']."</td>";
        echo "<td>".$rows['email']."</td>";
        echo "<td>
        <a href='update.php?id=".$rows['id']."'>Update</a>
        <a href='delete.php?id=".$rows['id']."'>Delete</a>
        </td>";
      }
     }
     ?>
    </table>
    <button><a href="">back</a></button>
    </center>
</body>
</html>
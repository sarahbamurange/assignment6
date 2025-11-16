<?php
include 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = mysqli_query($conn, "DELETE FROM student WHERE id='$id'");

    if ($delete) {
        echo "<script>
                alert('Student deleted successfully');
                window.location.href='select.php';
              </script>";
    } else {
        echo "<script>
                alert('Delete failed');
                window.location.href='select.php';
              </script>";
    }

} else {
    echo "<script>
            alert('No student ID provided!');
            window.location.href='select.php';
          </script>";
}
?>


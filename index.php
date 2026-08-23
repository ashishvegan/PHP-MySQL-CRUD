<?php
    if($_POST)
    {
        $conn_string = mysqli_connect("localhost","root","","sbjain");
        $first = $_POST['fn'];
        $last = $_POST['ln'];
        mysqli_query($conn_string,"INSERT INTO data(firstname,lastname) VALUES('$first','$last')");
    }

?>
<form method="post" action="">
    <h1>First Name</h1>
    <input type="text" name="fn" placeholder="Enter First Name">
    <h1>Last Name</h1>
    <input type="text" name="ln" placeholder="Enter Last Name">
<br><br>
    <input type="submit" value="Register">
</form>

<!-- READ OPERATION -->
 <table border="2" cellspadding="2" cellspacing="2" style="border-collapse: collapse;">
    <tr>
        <th>#</th>
        <th>First Name</th>
        <th>Last Name</th>
    </tr>
    <?php 
        $sr=1;
        $sql = mysqli_query($conn_string,"SELECT * FROM data");
        while($pr = mysqli_fetch_array($sql))
        {
    ?>
    <tr>
        <td><?php echo $sr++;?></td>
        <td><?php echo $pr['firstname'];?></td>
        <td><?php echo $pr['firstname'];?></td>
    </tr>
    <?php } ?>
 </table>
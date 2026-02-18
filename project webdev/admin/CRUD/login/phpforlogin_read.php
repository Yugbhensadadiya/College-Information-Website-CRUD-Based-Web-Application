<?php
// $servername="localhost";
// $username="root";
// $password="";
// $dbname="charusat_project";

// $conn=new mysqli($servername,$username,$password,$dbname);

// if($conn->connect_error){
//     die("Connection failed ! : ".$conn->connect_error);
// }
include __DIR__ . "/../../../config/db.php";
$sql="SELECT * FROM `login page`";
$result=mysqli_query($conn,$sql);

echo "<h2>Registratation Form</h2>";
echo "<table border='1'  cellpadding='10'>
    <tr>
        <th>ID</th>
        <th>Username or email </th>
        <th>password</th>
        <th>ACtion </th>
    </tr>";



while($row=mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>".$row['id_lg']."</td>
        <td>".$row['usernameORemail_lg']."</td>
        <td>".$row['password_lg']."</td>
        <td>
            <a href='phpforlogin_update.php?id=".$row['id_lg']."'>Edit</a> | 
            <a href='phpforlogin_delete.php?id=" . $row['id_lg'] . "'>Delete</a>
        </td>
    </tr>";
}
echo "</table>";




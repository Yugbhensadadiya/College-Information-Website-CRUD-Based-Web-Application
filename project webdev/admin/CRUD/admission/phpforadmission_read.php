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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admission Application Form</title>
    <link rel="stylesheet" href="/project webdev/css/phpforadmission_read.css">
</head>
<body>
<?php
$sql="SELECT * FROM `admission_page`";
$result=mysqli_query($conn,$sql);

echo "<h2>Admission application Form</h2>";
echo "<table border='1'  cellpadding='10'>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Date of Birth</th>
        <th>Email ID</th>
        <th>Password</th>
        <th>Phone Number</th>
        <th>Select Course</th>
        <th>Marit rank </th>
        <th>Additional Message</th>
        <th>Actions</th>
    </tr>";

while($row=mysqli_fetch_assoc($result)){
    if($row==null){
        echo "There is no data in database ";
        exit();  
    }
    echo "<tr>
        <td>".$row['id_ad']."</td>
        <td>".$row['fnm_ad']."</td>
        <td>".$row['birthdate_ad']."</td>
        <td>".$row['email_ad']."</td>
        <td>".$row['pass_ad']."</td>
        <td>".$row['phone_ad']."</td>
        <td>".$row['course_ad']."</td>
        <td>".$row['maritrank_ad']."</td>
        <td>".$row['admsg_ad']."</td>
        <td>
            <a href='phpforadmission_update.php?id=".$row['id_ad']."' class='action-btn edit-btn'>✏ Edit</a> | 
            <a href='phpforadmission_delete.php?id=".$row['id_ad']."' class='action-btn delete-btn'>🗑 Delete</a>
        </td>
    </tr>";
}
echo "</table>";
?>
</body>
</html>
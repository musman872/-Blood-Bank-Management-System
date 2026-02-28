<?php
include('connection.php');
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Registration</title>
    <link rel="stylesheet" href="css/s1.css">
</head>

<body>
    <div id="full">
        <div id="inner_full">
            <div id="header" align="center"><h2><a href="admin-home.php" style="text-decoration:none; color: white;">Blood Management System</a></h2></div>

            <div id="body">
                <br>

                <?php
                if (!isset($_SESSION['un'])) {
                    header("Location: index.php");
                    exit();
                }
                ?>

                <h1>Donor Registration</h1>
              <center><div id="form">
                <form action="" method="post">

               <table>
                <tr>
                 <td width="200px" height="50px">Enter Name</td>
                 <td width="200px" height="50px"><input type="text" name="name" placeholder="Enter Name"></td>
                <td width="200px" height="50px">Enter Father Name</td>
                 <td width="200px" height="50px"><input type="text" name="fname" placeholder="Enter Father Name"></td>

                </tr>
                <tr>
                 <td width="200px" height="50px">Enter Address</td>
                 <td width="200px" height="50px"><input type="text" name="address" placeholder="Enter Address"></td>
                <td width="200px" height="50px">Enter City</td>
                 <td width="200px" height="50px"><input type="text" name="city" placeholder="Enter City"></td>

                </tr>

                <tr>
                 <td width="200px" height="50px">Enter Age</td>
                 <td width="200px" height="50px"><input type="text" name="age" placeholder="Enter Age"></td>
                <td width="200px" height="50px">Select Blood Group</td>
                 <td width="200px" height="50px">

                 <select name="bgroup">
                  <option >O+</option>
                  <option >AB+</option>
                  <option >AB-</option>
                 </td>
                  </option>
                 </select>

                <tr>
                 <td width="200px" height="50px">Enter E-Mail</td>
                 <td width="200px" height="50px"><input type="text" name="email" placeholder="Enter E-Mail"></td>
                <td width="200px" height="50px">Enter Mobile No</td>
                 <td width="200px" height="50px"><input type="text" name="mno" placeholder="Enter Mobile No"></td>
                </tr>

                  <tr>
                  <td><input type="submit" name="sub" value ="Save"></td>
                  </tr>

             </table>
              </form>


















               </table>

</form>

<?php
if(isset($_POST['sub']))
{
    $name = $_POST['name'];
    $fname = $_POST['fname'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $age = $_POST['age'];
    $bgroup = $_POST['bgroup'];
    $mno = $_POST['mno'];
    $email = $_POST['email'];

    $q = $db->prepare("INSERT INTO donor_registration
    (name,fname,address,city,age,bgroup,mno,email)
    VALUES(:name,:fname,:address,:city,:age,:bgroup,:mno,:email)");

    $q->bindValue(':name',$name);
    $q->bindValue(':fname',$fname);
    $q->bindValue(':address',$address);
    $q->bindValue(':city',$city);
    $q->bindValue(':age',$age);
    $q->bindValue(':bgroup',$bgroup);
    $q->bindValue(':mno',$mno);
    $q->bindValue(':email',$email);

    if($q->execute()){
        echo "<script>alert('Donor Registration Successful')</script>";
    }else{
        echo "<script>alert('Registration Failed')</script>";
    }
}
?>
                </div></center>



            </div>

            <div id="footer"><h4 align="center">Copyright@myproject</h4></div>
            <p align="center"><a href="logout.php">Logout</a></p>

        </div>
    </div>
</body>
</html>

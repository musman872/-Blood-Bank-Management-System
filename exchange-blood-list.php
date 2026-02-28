<?php
include('connection.php');
session_start();

// Redirect if not logged in
if (!isset($_SESSION['un'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exchange Blood Registration</title>
    <link rel="stylesheet" href="css/s1.css">
</head>

<body>
    <div id="full">
        <div id="inner_full">
            <div id="header" align="center">
                <h2><a href="admin-home.php" style="text-decoration:none; color: white;">Blood Management System</a></h2>
            </div>

            <div id="body">
                <br>
                <h1 align="center">Exchange Blood Donor Registration</h1>
                <center>
                <div id="form">
                    <form action="" method="post">
                        <table>
                            <tr>
                                <td width="200px" height="50px">Enter Name</td>
                                <td width="200px" height="50px"><input type="text" name="name" placeholder="Enter Name" required></td>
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
                                <td width="200px" height="50px">Enter E-Mail</td>
                                <td width="200px" height="50px"><input type="email" name="email" placeholder="Enter E-Mail"></td>
                            </tr>
                            <tr>
                                <td width="200px" height="50px">Enter Mobile No</td>
                                <td width="200px" height="50px"><input type="text" name="mno" placeholder="Enter Mobile No"></td>
                                <td width="200px" height="50px">Select Blood Group</td>
                                <td width="200px" height="50px">
                                    <select name="bgroup">
                                        <option>O+</option>
                                        <option>AB+</option>
                                        <option>AB-</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td width="200px" height="50px">Exchange Blood Group</td>
                                <td width="200px" height="50px">
                                    <select name="exbgroup">
                                        <option>O+</option>
                                        <option>AB+</option>
                                        <option>AB-</option>
                                    </select>
                                </td>
                                <td colspan="2"><input type="submit" name="sub" value="Save" style="width:100px; height:30px; border-radius:5px;"></td>
                            </tr>
                        </table>
                    </form>

                    <?php
                    if(isset($_POST['sub'])) {
                        // 1. Get form data
                        // front end data input
                        $name = $_POST['name'];
                        $fname = $_POST['fname'];
                        $address = $_POST['address'];
                        $city = $_POST['city'];
                        $age = $_POST['age'];
                        $bgroup = $_POST['bgroup'];
                        $mno = $_POST['mno'];
                        $email = $_POST['email'];
                        $exbgroup = $_POST['exbgroup'];
                        //front end data input end

                        //select and insert

                        // 2. Check if the requested blood group exists in donor_registration
                        $q = "SELECT * FROM donor_registration WHERE bgroup = :bg LIMIT 1";
                        $st = $db->prepare($q);
                        $st->bindValue(':bg', $bgroup);
                        $st->execute();
                        $num_row = $st->fetch(PDO::FETCH_ASSOC);

                        if ($num_row) {
                           $donor_id = $num_row['id'];
$donor_name = $num_row['name'];
$donor_bgroup = $num_row['bgroup'];
$donor_mno = $num_row['mno'];

$q1 = "INSERT INTO out_stock_b (bname, name, mno) VALUES (?,?,?)";
$st1 = $db->prepare($q1);
$st1->execute([$donor_bgroup, $donor_name, $donor_mno]);

// delete from donor table (correct)
$q2 = "DELETE FROM donor_registration WHERE id='$donor_id'";
$st = $db->prepare($q2);
$st->execute();








                            // 4. Register the exchange donor
                            $q2 = $db->prepare("INSERT INTO exchange_b (name, fname, address, city, age, bgroup, mno, email, ebgroup)
                                               VALUES (:name, :fname, :address, :city, :age, :bgroup, :mno, :email, :ebgroup)");

                            $q2->bindValue(':name', $name);
                            $q2->bindValue(':fname', $fname);
                            $q2->bindValue(':address', $address);
                            $q2->bindValue(':city', $city);
                            $q2->bindValue(':age', $age);
                            $q2->bindValue(':bgroup', $bgroup);
                            $q2->bindValue(':mno', $mno);
                            $q2->bindValue(':email', $email);
                            $q2->bindValue(':ebgroup', $exbgroup);

                            if($q2->execute()) {
                                echo "<script>alert('Exchange Registration Successful')</script>";
                            } else {
                                echo "<script>alert('Registration Failed')</script>";
                            }
                        }
                    }
                    ?>
                </div>
                </center>
            </div>

            <div id="footer"><h4 align="center">Copyright @ myproject</h4></div>
            <p align="center"><a href="logout.php">Logout</a></p>
        </div>
    </div>
</body>
</html>
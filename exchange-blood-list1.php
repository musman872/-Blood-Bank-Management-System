<?php
include('connection.php');
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exchange Blood List</title>
    <link rel="stylesheet" href="css/s1.css">

   <style type="text/css">

   td{
    width: 200px;
    height: 40px;
   }



   </style>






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

                <h1>Exchange Blood List</h1>
              <center><div id="form">


            <table>
                <tr>
                    <td> <center><b><font color="blue">Name</b></center> </td>
                    <td> <center><b><font color="blue">Father Name</b></center> </td>
                    <td> <center><b><font color="blue">Address</b></center> </td>
                    <td> <center><b><font color="blue">City</b></center> </td>
                    <td> <center><b><font color="blue">Age</b></center> </td>
                    <td> <center><b><font color="blue">Blood Group</b></center> </td>
                    <td> <center><b><font color="blue">Exchange Blood Group</b></center> </td>
                    <td> <center><b><font color="blue">Mobile No</b></center> </td>
                    <td> <center><b><font color="blue">E-Mail</b></center> </td>
                </tr>

               <?php


              $q=$db->query("SELECT * FROM exchange_b");
            while($r1=$q->fetch(PDO::FETCH_OBJ))
                {

                ?>

               <tr>
                <td><center><?= $r1->name; ?></center></td>
                <td><center><?= $r1->fname; ?></center></td>
                <td><center><?= $r1->address; ?></center></td>
                <td><center><?= $r1->city; ?></center></td>
                <td><center><?= $r1->age; ?></center></td>
                <td><center><?= $r1->bgroup; ?></center></td>
                <td><center><?= $r1->ebgroup; ?></center></td>
                <td><center><?= $r1->mno; ?></center></td>
                <td><center><?= $r1->email; ?></center></td>
                </tr>

                <?php
            }

               ?>



            </table>



                </div></center>



            </div>

            <div id="footer"><h4 align="center">Copyright@myproject</h4></div>
            <p align="center"><a href="logout.php">Logout</a></p>

        </div>
    </div>
</body>
</html>

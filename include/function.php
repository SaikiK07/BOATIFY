<?php

include 'config.php' ;

if(isset($_POST['signup']))
{
    $name =$_POST['name'];
    $username =$_POST['username'];
    $email =$_POST['email'];
    $password =$_POST['password'];
    $pass_enc =md5($password);
    $agree=$_POST['agree'];

    $sql = "INSERT INTO `user`( `name`, `username`, `email`, `pass`, `agree`) VALUES ('$name', '$username', '$email', '$pass_enc' ,'$agree')";
    //$sql = "INSERT INTO `admin`( `name`, `email`, `pass`) VALUES ('$name', '$email', '$pass_enc' )";
    
    if(mysqli_query($con ,$sql))
    {
        header('location: ../login.php');
    }
    else
    {
        header('location: ../signup.php?error');
    }
    
}


if(isset($_POST['login']))
{

    $email =$_POST['email'];
    $password =$_POST['password'];
    $pass_enc =md5($password);
    $sql ="SELECT * FROM `user` WHERE `email` = '$email' AND `pass` = '$pass_enc' ";
    $result= mysqli_query ($con, $sql);
    $sql2 ="SELECT * FROM `admin` WHERE `email` = '$email' AND `pass` = '$pass_enc' ";
    $result2= mysqli_query ($con, $sql2);

    if($result -> num_rows > 0)
    {
        if(isset($_SESSION['user_auth2']))
        {
            unset($_SESSION['user_auth2']);
        }

        $_SESSION['user_auth'] = true;
        $_SESSION['user_data'] = mysqli_fetch_assoc($result);
        header('location: ../index.php');
    }
    elseif($result2 -> num_rows > 0)
    {
        if(isset($_SESSION['user_auth']))
        {
            unset($_SESSION['user_auth']);
        }

        $_SESSION['user_auth2'] = true;
        $_SESSION['user_data2'] = mysqli_fetch_assoc($result2);
        header('location: ../index.php');
    }
    else
    {
        header('location: ../login.php?error');
    }

}

if(isset($_POST['contact']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $subject=$_POST['subject'];
    $message=$_POST['message'];

    $sql="INSERT INTO `contact` (`name`, `email`, `subject`, `message`) VALUES ('$name', '$email', '$subject', '$message')";
    $result=mysqli_query($con,$sql);
    header('location: ../contact.php');
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $dock = $_POST['dock'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];

    // Check if an image file was uploaded
    $image = $_FILES['img']['name'];
    $target_dir = "include/css/img/"; // Specify the upload directory
    $target_file = $target_dir . basename($image);

    // Move the uploaded image to the target directory
    if (move_uploaded_file($_FILES['img']['tmp_name'], $target_file)) {
        // Insert the boat details along with the image path into the database
        $query = "INSERT INTO boat (`name`, `dock`, `price`, `capacity`, `img`) VALUES ('$name', '$dock', $price, $capacity, '$target_file')";
        $result = mysqli_query($con, $query);

        if ($result) {
            header('Location: ../admin.php'); // Redirect to admin page
            exit;
        } else {
            echo "Error adding boat: " . mysqli_error($con);
        }
    } else {
        echo "<br>Error moving the uploaded file.<br>";
    }
} else {
    echo "<br>Error uploading image: " . $_FILES['img']['error'];
}






if(isset($_POST['update_boat']))
{
    $boat_id = $_POST['boat_id'];
    $name = $_POST['name'];
    $dock = $_POST['dock'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        
        $imageName = basename($_FILES['image']['name']);
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imagePath = 'include/css/img/' . $imageName;

        move_uploaded_file($imageTmpName, $imagePath);
    }

    $sql="UPDATE `boat` SET `name` = '$name',`dock` = '$dock',`price` = '$price',`capacity` = '$capacity',`img` = '$imagePath' WHERE `id` = '$boat_id'";
    if (mysqli_query($con, $sql)) 
    {
        $_SESSION['message1'] = "Boat updated successfully.";
        header('location: ../admin.php');
        
        
    } 
    else 
    {
        echo "Error updating property: ";
    }
}


if(isset($_POST['delete_boat']))
{
    $boat_id = $_POST['boat_id'];
    $sql = "DELETE FROM `boat` WHERE `id` = '$boat_id'";
    if (mysqli_query($con, $sql)) 
    {
        header('Location: ../admin.php');
    } 
    else 
    {
        echo "Error deleting property: " . mysqli_error($con);
    }
}
else 
{
    echo "No delete request received.";
}


if(isset($_POST['delete_record']))
{
    $record_id =$_POST['record_id'];
    $sql = "DELETE FROM `user` WHERE `id` = '$record_id'";
    if (mysqli_query($con, $sql)) 
    {
        header('Location: ../admin.php');
    } 
}
else 
{
    echo "No delete request received.";
}




if(isset($_POST['booking']))
{
    if(isset($_SESSION['user_auth']))
    {
        $_SESSION['boat_id']=$_POST['boat_id'];
        header('location: ../booking.php');
    }
    else
    {
        header('location: ../login.php');
    }
    
}


if(isset($_POST['book']))
{
    $user_id = $_SESSION['user_data']['id'];
    $boat_id = $_SESSION['boat_id'];
    $start=$_POST['start_date'];
    $end=$_POST['end_date'];
    $price=$_POST['total_price'];

    $start_date = new DateTime($start);
    $end_date = new DateTime($end);
    $interval = $start_date->diff($end_date);
    $days_diff = $interval->days;

    $price=$_SESSION['p_price'];

    if ($days_diff > 0) 
    {
        $price_per_night = $price;
        $total_cost = $days_diff * $price_per_night;
        $_SESSION['total_cost'] = $total_cost;
    }

    $start_date_sql = $start_date->format('Y-m-d');
    $end_date_sql = $end_date->format('Y-m-d');

    $checkSql = "SELECT * FROM `booking` WHERE `boat_id` = '$boat_id' AND (
        (`start` <= '$end_date_sql' AND `end` >= '$start_date_sql')
    )";
    $checkResult = mysqli_query($con, $checkSql);

    if (mysqli_num_rows($checkResult) > 0) {
        $_SESSION['message1'] = "Boat is already booked for the selected dates";
        header('location: ../booking.php');
        exit();
    }

    
    $sql="INSERT INTO `booking`( `user_id`,`boat_id`, `start`, `end`, `Totalprice`) VALUES ('$user_id','$boat_id','$start','$end','$total_cost')";
    $result=mysqli_query($con,$sql);
    if($result)
    {
        $_SESSION['message']="Booked property successfully.";
        header('location: ../booking.php');
    }
    else
    {
        header('location: ../booking.php');
    }

}


if(isset($_POST['update_profile']))
{
    $user_id=$_SESSION['user_data']['id'];
    $name = $_POST['name'];
    $username = $_POST['username'];    
    $email = $_POST['email'];    
    $password = $_POST['password'];  
    $pass_enc =md5($password);
    
    $sql="UPDATE `user` SET `name`='$name',`email`='$email',`pass`='$pass_enc' WHERE `id`='$user_id'";
    if (mysqli_query($con, $sql)) 
    {
        $_SESSION['message']="Profile updated successfully.";
        header('location: ../profile.php');
    } 
    else 
    {
        echo "Error updating Profile: ";
    }

}
?>
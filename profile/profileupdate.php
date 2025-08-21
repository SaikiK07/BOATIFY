<?php
if(isset($_POST['update']))
{
    $user_id=$_SESSION['user_data']['id'];
    $sql="SELECT * FROM `user` WHERE `id`='$user_id'";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) 
    {
        $user = mysqli_fetch_assoc($result);
?>

<form action="include\function.php" method="post" class="mt-5 ms-5">
        <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" name="name" class="form-control form-control-lg" value="<?=$user['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" class="form-control form-control-lg" value="<?=$user['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" name="password" class="form-control form-control-lg" value="" required>
            </div>

            <button type="submit" class="btn btn-dark p-3" name="update_profile">Update Profile</button>
        </form>


<?php
    }
}
?>
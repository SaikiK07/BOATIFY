<?php include 'include/nav.php' ?>



<div class="login mt-5 p-3 d-flex justify-content-center align-items-center">
<div class="container mt-5 border p-5 rounded" style="width:450px;">
<form method="post" action="include\function.php">
    <h1><strong>LOGIN</strong></h1>
    <div class ="mt-5">
        <label for="email" class ="form-label">Email:</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <div class ="mt-3">
        <label for="password" class ="form-label">Password:</label>
        <input type="password" class="form-control" id="password" name="password">
    </div>
    <div class ="mt-3">
        <a href="signup.php" class="link-secondary text-decoration-none fs-7">Forget Password?</a>
    </div>
    <div class ="mt-3">
        <label  class ="">Don't have an account?</label>
        <a href="signup.php" class="link-secondary text-decoration-none fs-7">Sign In</a>
    </div>

    <div class ="mt-3">
        <button class="btn btn-primary" name="login" id="login" style="width:355px;">Log In</button>
    </div>
    
    <?php
        if(isset($_GET['error']))
        {
            echo "<p class='text-danger fs-6'>Incorrect Email and Password</p>";
        } 
    ?>
</form>
</div>
</div>

<?php include 'include/footer.php' ?>
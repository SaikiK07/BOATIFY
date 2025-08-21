<?php include 'include/nav.php' ?>


    


<div class="sign mt-5 p-3 d-flex justify-content-center align-items-center" ng-app="boatify" ng-controller="boat">
<div class="container mt-5 border p-5 rounded" style="width:450px;">
<form method="post" action="include\function.php" name="signform" novalidate>
    <h1><strong>SIGN UP</strong></h1>
    <div class ="mt-5" >
        <label for="name" class ="form-label">Name:</label>
        <input type="text" class="form-control" id="name" name="name" ng-minlength="3" ng-maxlength="20" ng-model="user.name" ng-required="true">
        <div class="text-danger" ng-show="signform.name.$dirty && signform.name.$invalid">
            <span ng-show="signform.name.$error.required">Name is Required.</span>
            <span ng-show="signform.name.$error.minlength">Name must contain atleast 3 characters.</span>
            <span ng-show="signform.name.$error.maxlength">Name not be greater than 20 characters.</span>
        </div>
    </div>
    <div class ="mt-3">
        <label for="username" class ="form-label">Username:</label>
        <input type="text" class="form-control" id="username" name="username" ng-minlength="3" ng-maxlength="20" ng-model="user.username" ng-required="true">
        <div class="text-danger" ng-show="signform.name.$dirty && signform.name.$invalid">
            <span ng-show="signform.name.$error.required">UserName is Required.</span>
            <span ng-show="signform.name.$error.minlength">UserName must contain atleast 3 characters.</span>
            <span ng-show="signform.name.$error.maxlength">UserName not be greater than 20 characters.</span>
        </div>
    </div>
    <div class ="mt-3">
        <label for="email" class ="form-label">Email:</label>
        <input type="email" class="form-control" id="email" name="email" ng-model="user.email" ng-required="true"> 
        <div class="text-danger" ng-show="signform.email.$dirty && signform.email.$invalid">
            <span ng-show="signform.email.$error.required">Email is Required.</span>
            <span ng-show="signform.email.$error.email">Invalid email format.</span>
        </div>
    </div>
    <div class ="mt-3">
        <label for="password" class ="form-label">Password:</label>
        <input type="password" class="form-control" id="password" name="password" ng-model="user.password" ng-required="true">
        <div class="text-danger" ng-show="signform.password.$dirty && signform.password.$invalid">
            <span ng-show="signform.password.$error.required">Password is Required.</span>
        </div>
    </div>
    <div class ="mt-3">
        <label for="confirm" class ="form-label">Confirm Password:</label>
        <input type="password" class="form-control" id="confirm" name="confirm" ng-model="user.confirm" ng-required="true">
        <div class="text-danger" ng-show="signform.confirm.$dirty && signform.confirm.$invalid || signform.confirm.$dirty && user.confirm != user.password">
            <span ng-show="signform.confirm.$error.required">Confirm Password is Required.</span>
            <span ng-show="!signform.confirm.$error.required && user.confirm != user.password">Password did not match.</span>
        </div>
    </div>
    <div class="mt-3">
        <input type="checkbox" id="agree" name="agree" ng-model="user.agree" ng-required="true">
        <div class="text-danger" ng-show="signform.agree.$dirty && signform.agree.$invalid">
        </div>
        <label for="agree">I agree to the<a href="agree.php" class="link-secondary text-decoration-none"> terms and conditions</a></label>
    </div>
    <div class ="mt-3">
        <button class="btn btn-primary" name="signup" style="width:355px;" ng-disabled="signform.$invalid || user.confirm != user.password" ng-click="submit()">Sign Up</button>

        <?php
        if(isset($_GET['error']))
        {
            echo "<p class='text-danger fs-6'>Something went wrong</p>";
        } 
        ?>
    </div>
    <div class ="mt-3">
        <label  class ="">Already have an account?</label>
        <a href="login.php" class="link-secondary text-decoration-none fs-7">Log In</a>
    </div>
</form>
</div>
</div>
<script>
        var app=angular.module('boatify',[]);
        app.controller('boat',function($scope)
    {
        $scope.valid = false;
        $scope.submit = function()
        {
            $scope.valid = true;
        }
    });
</script>

<?php include 'include/footer.php' ?>
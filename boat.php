<?php include 'include/nav.php'; 

$sql = "SELECT * FROM `boat`";
$result = mysqli_query($con, $sql);
?>

<section class="property-grid grid" style="margin-top: 110px;">
    <h1 class="text-center mb-4">BOATS</h1>
    <div class="container">
        <div class="row">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($data = mysqli_fetch_assoc($result)) {
            ?>
                <div class="col-md-4">
                    <div class="card mb-4 custom-card">
                        <img src="<?=$data['img']?>" class="card-img-top" alt="<?=$data['name']?>" style="height:340px;">
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold"><?php echo $data['name']?></h5>
                            <p class="card-text price-text">$<?=$data['price']?></p>
                            <p class="card-text">Explore the features of this boat, designed for comfort and performance.</p>
                            <form action="include/function.php" method="post">
                                <input type="hidden" name="boat_id" value="<?=$data['id']; ?>">
                                <button class="btn btn-primary btn-block" name="booking">Book Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No properties found.</p>";
            }
            ?>
        </div>
    </div>
</section>

<?php include 'include/footer.php'; ?>

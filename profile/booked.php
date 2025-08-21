<?php

if(isset($_POST['booked']))
{
    $user_id=$_SESSION['user_data']['id'];
    $sql = "SELECT b.id AS booking_id, p.id AS boat_id, p.name, p.price, p.img, b.start, b.end, b.Totalprice
    FROM booking b
    JOIN boat p ON b.boat_id = p.id
    WHERE b.user_id = '$user_id'
    ORDER BY b.start DESC";
    $result = mysqli_query($con, $sql);
    

?>

<div class="container mt-5">
    <h1 class="mb-4">Your Booked Boats</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?=$row['img']; ?>" class="card-img-top" alt="boat Image" style="height:340px;">
                        <div class="card-body">
                            <h5 class="card-title"><?=$row['name']; ?></h5>
                            <p class="card-text">
                                <strong>Price per Day:</strong> ₹<?=$row['price']; ?><br>
                                <strong>Booking Dates:</strong> <?=$row['start']; ?> to <?=$row['end']; ?><br>
                                <strong>Total price:</strong> ₹<?=$row['Totalprice']; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>You have no bookings yet.</p>
    <?php endif; ?>
</div>
<?php
}
?>
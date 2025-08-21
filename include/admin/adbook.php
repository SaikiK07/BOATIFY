<?php

if(isset($_POST['bookrecords']))
{
    $sql = "SELECT b.id AS booking_id, p.id AS boat_id, b.user_id, p.name, p.price, p.img, b.start, b.end, b.Totalprice
    FROM booking b
    JOIN boat p ON b.boat_id = p.id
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
                        <div class="card-body">
                            <h5 class="card-title"><?=$row['name']; ?></h5>
                            <p class="card-text">
                                <strong>User_id:</strong><?=$row['user_id']; ?><br>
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
        <p>no bookings yet.</p>
    <?php endif; ?>
</div>
<?php
}
?>
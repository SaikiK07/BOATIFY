<?php include 'include/nav.php';

if (!isset($_SESSION['user_auth'])) {
    header('location: login.php');
}

if (isset($_SESSION['boat_id'])) {
    $boat_id = $_SESSION['boat_id'];
    $sql = "SELECT * FROM `boat` WHERE `id` = '$boat_id'";
    $result = mysqli_query($con, $sql);
    $data = mysqli_fetch_assoc($result);
    $_SESSION['p_price'] = $data['price'];
}
?>

<div class="container" style="width: 600px;margin-top: 200px;">
    <div class="text-center mb-4">
        <h1 class="display-4">Book Your Dream Boat</h1>
        <p class="lead">Embark on an unforgettable journey!</p>
    </div>

    <div class="card shadow mb-4" style="border-radius: 15px;">
        <img src="<?= $data['img']; ?>" class="card-img-top" alt="Boat Image" style="height: 300px; object-fit: cover; border-radius: 15px 15px 0 0;">
        <div class="card-body">
            <h5 class="card-title text-center" style="font-weight: bold;"><?= $data['name']; ?></h5>
            <p class="card-text text-center"><strong>Dock:</strong> <?= $data['dock']; ?></p>
            <p class="card-text text-center"><strong>Price per Night:</strong> $<?= $data['price']; ?></p>
        </div>
    
        <div class="card-body">

            <form action="include/function.php" method="post">
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                </div>

                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                </div>

                <div class="mb-3">
                    <label for="total_price" class="form-label">Total Price</label>
                    <input type="text" class="form-control" id="total_price" name="total_price" value="" readonly>
                </div>

                <button type="submit" name="book" id="book" class="btn btn-primary btn-lg w-100">Book Now</button>

                <?php
                if (isset($_SESSION['message'])) {
                    echo "<div class='alert alert-success mt-3'>" . $_SESSION['message'] . "</div>";
                    unset($_SESSION['message']);
                }
                if (isset($_SESSION['message1'])) {
                    echo "<div class='alert alert-danger mt-3'>" . $_SESSION['message1'] . "</div>";
                    unset($_SESSION['message1']);
                }
                ?>
            </form>
        </div>
    </div>
</div>

<script>
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const totalpriceInput = document.getElementById('total_price');

    startDateInput.addEventListener('change', calculateTotalprice);
    endDateInput.addEventListener('change', calculateTotalprice);

    function calculateTotalprice() {
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        const price = <?php echo $_SESSION['p_price']; ?>;

        if (startDate && endDate) {
            const startDateTime = new Date(startDate);
            const endDateTime = new Date(endDate);
            const daysDiff = (endDateTime - startDateTime) / (1000 * 60 * 60 * 24); // convert milliseconds to days

            if (daysDiff >= 0) {
                const totalprice = daysDiff * price;
                totalpriceInput.value = totalprice.toFixed(2);
            } else {
                totalpriceInput.value = '';
            }
        } else {
            totalpriceInput.value = '';
        }
    }
</script>

<?php include 'include/footer.php' ?>

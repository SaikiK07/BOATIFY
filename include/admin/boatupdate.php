<?php
if(isset($_POST['update']))
{

    $boat_id = $_POST['boat_id'];

    $sql = "SELECT * FROM `boat` WHERE `id` = '$boat_id'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) 
    {
        $boat = mysqli_fetch_assoc($result);
?>
        <form action="include\function.php" method="post" class="mt-5 ms-5" enctype="multipart/form-data">
        <div class="mb-3">
                <input type="hidden" name="boat_id" value="<?=$boat['id']; ?>">
                <label for="name" class="form-label">Name:</label>
                <input type="text" name="name" class="form-control form-control-lg" value="<?=$boat['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">Dock:</label>
                <input type="text" name="dock" class="form-control form-control-lg" value="<?=$boat['dock']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price:</label>
                <input type="number" name="price" class="form-control form-control-lg" value="<?=$boat['price']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="area" class="form-label">capacity:</label>
                <input type="number" name="capacity" class="form-control form-control-lg" value="<?=$boat['capacity']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image:</label>
                <input type="file" name="image" class="form-control form-control-lg" value="<?=$boat['img']; ?>">
            </div>

            <button type="submit" class="btn btn-dark p-3" name="update_boat">Update boat</button>
        </form>

<?php
    } 
    else 
    {
        echo "Boat not found.";
    }
}
?>
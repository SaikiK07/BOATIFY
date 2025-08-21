<?php

    if(isset($_POST['boats']))
    {
        $sql = "SELECT * FROM `boat`";
        $result = mysqli_query($con, $sql);
?>

<table class="table table-bordered mt-5 ms-5">
    <thead>
        <tr>
            <th>Name</th>
            <th>dock</th>
            <th>capacity</th>
            <th>price</th>
            <th>img</th>
            <th>Actions</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        while ($row = mysqli_fetch_assoc($result))
        {
        ?>
        <tr>
        
            <td><?=$row['name']; ?></td>
            <td><?=$row['dock']; ?></td>
            <td><?=$row['capacity']; ?></td>
            <td><?=$row['price']; ?></td>
            <td><?=$row['img']; ?></td>
            
            <td>
                <form action="" method="post" style="display:inline;">
                    <input type="hidden" name="boat_id" value="<?=$row['id']; ?>">
                    <button type="submit" class="btn btn-secondary btn-sm" name="update" style="width:70px">Update</button>
                </form>
            </td>
            <td>
                <form action="include\function.php" method="post" style="display:inline;">
                    <input type="hidden" name="boat_id" value="<?=$row['id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm" name="delete_boat" style="width:70px">Delete</button>
                </form>
            </td>
            
        </tr>
        <?php
        }
        ?>
        <tr>
        
            <td>
                <form action="" method="post" style="display:inline;">
                    <button type="submit" class="btn btn-success btn-sm" name="add" style="width:70px">Add</button>
                </form>
            </td>
            <td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>
    </tbody>
</table>

<?php
    }
?>
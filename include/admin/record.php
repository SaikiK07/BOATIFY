<?php

    if(isset($_POST['records']))
    {
        $sql = "SELECT * FROM `user`";
        $result = mysqli_query($con, $sql);
?>

<table class="table table-bordered mt-5 ms-5">
    <thead>
        <tr>
            <th>Name</th>
            <th>UserName</th>
            <th>Email</th>
            <th>Aggreement</th>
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
            <td><?=$row['username']; ?></td>
            <td><?=$row['email']; ?></td>
            <td><?=$row['agree']; ?></td>
            <td>
                <form action="include\function.php" method="post" style="display:inline;">
                    <input type="hidden" name="record_id" value="<?=$row['id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm" name="delete_record" style="width:70px">Delete</button>
                </form>
            </td>
            
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<?php
    }
?>
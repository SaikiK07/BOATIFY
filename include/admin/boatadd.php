<?php

    if(isset($_POST['add']))
    {
    ?>

        <form action="include\function.php" method="post" class="mt-5 ms-5" enctype="multipart/form-data">
            <h1 class="text-body-secondary"><strong>Boat Details:</strong></h1>
                      <div class="mb-3">
                        <input type="text" name="name" class="form-control form-control-lg " placeholder="Name" required>
                      </div>

                      <div class="mb-3">
                        <input type="text" name="dock" class="form-control form-control-lg " placeholder="dock" required>
                      </div>

                      <div class="mb-3">
                        <input type="number" name="price" class="form-control form-control-lg " placeholder="Price ₹" required>
                      </div>

                      <div class="mb-3">
                        <input type="number" name="capacity" class="form-control form-control-lg " placeholder="capacity " required>
                      </div>

                      <div class="mb-3">
                        <input type="file" name="img" class="form-control form-control-lg " required>
                      </div>
   
                      <button type="submit" class="btn btn-dark p-3" id="add" name="add">Add boat</button>

            </form>

    <?php
    }

    ?>
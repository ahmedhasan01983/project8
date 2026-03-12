<div class="container m-5">
    <div class="row">
        <div class="col-12">
            <h4>Add New Product </h4>
            <div class="card">
                <form action="../code.php" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control" id="floatingInput" placeholder="product_name">
                            <label for="floatingInput">product_name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="description" class="form-control" id="floatingInput" placeholder="product_description">
                            <label for="floatingInput">product_description</label>
                        </div>


                        <div class="form-floating mb-3">
                            <input type="number" name="price" class="form-control" id="floatingInput" placeholder="product_price">
                            <label for="floatingInput">product_price</label>
                        </div>


                        <div class="form-floating mb-3">
                            <input type="number" name="quantity" class="form-control" id="floatingInput" placeholder="product_quantity">
                            <label for="floatingInput">product_quantity</label>
                        </div>


                        <div class="form-floating mb-3">
                            <input type="file" name="image" class="form-control" id="floatingPassword" placeholder="Upload Image">
                            <label for="floatingPassword">Upload Product Image</label>
                        </div>
                        <span class="text-danger">
                            
                            <?php

use Dba\Connection;

                                if(isset($_SESSION['sizeerror'])){
                                    echo  $_SESSION['sizeerror'];
                                }
                            ?>
                        </span>


                        <div class="form-floating mb-3">
                            <select class="form-control" name="category_id" id="">
                                    <?php
                                        $query = mysqli_query(Connection(),"SELECT * FROM category");

                                        foreach($query as $row){
                                            ?>
                                            <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
                                            <?php 
                                        }

                                    ?>
                            </select>
                        </div>

                        <button class="btn btn-primary " type="submit" name="addcategory">Add</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="container m-5">
    <div class="row">
        <div class="col-12">
            <h4>Category New Category </h4>
            <div class="card">
                <form action="../code.php" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control" id="floatingInput" placeholder="category_name">
                            <label for="floatingInput">Category_name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="file" name="image" class="form-control" id="floatingPassword" placeholder="Upload Image">
                            <label for="floatingPassword">Upload Category Image</label>
                        </div>
                        <span class="text-danger">
                            
                            <?php 
                                if(isset($_SESSION['sizeerror'])){
                                    echo  $_SESSION['sizeerror'];
                                }
                            ?>
                        </span>

                        <button class="btn btn-primary " type="submit" name="addcategory">Add</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
 <!-- Table Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    
                    
                    <div class="col-12">
                        <div class="bg-light rounded h-100 p-4">
                            <h6 class="mb-4">
                                <a class="btn btn-primary" href="">Add User</a>
                            </h6>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Password</th>
                                            <th scope="col">Role</th>
                                            <th scope="col">Created Date</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php



                                     $getAllUsers =  mysqli_query(Connection(),"SELECT * FROM registers");


                                     foreach ($getAllUsers as $user) {
                                     ?>
                                     <tr>
                                            <th>1</th>
                                            <td><?php echo $user['name'] ?></td>
                                            <td><?php echo $user['email'] ?></td>
                                            <td><?php echo $user['password'] ?></td>
                                            <td><?php echo $user['role'] ?></td>
                                            <td><?php echo $user['created_date'] ?></td>
                                            <td>
                                                <a class="btn btn-danger" href="">Delete</a>
                                                <a class="btn btn-success" href="">Edit</a>
                                            </td>
                                        </tr>
                                     <?php 
                                     
                                     }
                                    ?>
                                        
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Table End -->

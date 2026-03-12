
<?php 

// Serssion Start Here

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

session_start();
//Connection With Database

    function Connection(){
           return mysqli_connect("localhost","root","","bazaar");
    }

   
    //Login Process

    if(isset($_POST["login"])){

    
        $email = $_POST["email"];
        $password = sha1($_POST["password"]);

        //Match Data From Table
        $query = mysqli_query(Connection(),"SELECT * FROM registers WHERE email = '$email' AND password = '$password'");

        if(mysqli_num_rows($query) > 0){

            //RoleBaseLoginLogic
            //convert data into array
            $row = mysqli_fetch_array($query);

            if($row['role'] == 'admin'){
                //Store name and email into session 
                $_SESSION['name'] = $row['name'];
                $_SESSION['email'] = $row['email'];
                header("location:adminDashboard/public.php?index");
            }else if($row["role"] == "user"){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                header("location:index.php");
            }

        }else{
            ?>
            <script>
                alert('Email Or Password Not Correct')
                location.assign('login.php')
            </script>
            <?php 
        }
    }



    //register process

    if(isset($_POST["register"])){
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = sha1($_POST["password"]);
        //sha1
        //password_hashed();


        $query = mysqli_query(Connection(),"INSERT INTO registers(name,email,password,role)VALUES('$name','$email','$password','user')");
    
        if($query == true){
            
            ?>
            <script>
                alert("Account Created Successfully");
                location.assign("login.php");
            </script>
            <?php 
        }
    }


    //Add Category

    if(isset($_POST["addcategory"])){

       $category_name = $_POST["name"];

       $CategoryAlreadyExists = mysqli_query(Connection(),"SELECT * FROM category WHERE name = '$category_name'");

       if(mysqli_num_rows($CategoryAlreadyExists) > 0){
            ?>
                    <script>
                        alert("Category Already Added")
                        location.assign("adminDashboard/public.php?createCategory")
                    </script>
            <?php 

       }

        $imagename = $_FILES['image']['name'];
        $imagesize = $_FILES['image']['size']; //byte

        //Get Extension
      $extesion = pathinfo( $imagename, PATHINFO_EXTENSION );

      //Destination
      $destination = "adminDashboard/uploads/".$imagename;
      //tmperary name

      $tmp_name = $_FILES['image']['tmp_name'];
     
        //Condition On Size Less then 2mb

        if($imagesize <= 2000000){
                //Check File Extension
                if($extesion == "png" || $extesion == "jpg" || $extesion == "jpeg"){
                    
                //Move Image Into Folder
                    if(move_uploaded_file($tmp_name, $destination)){
                    //Insert Into Table
                    $query = mysqli_query(Connection(),"INSERT INTO category (name,image)VALUES('$category_name','$imagename')");
                     ?>
                    <script>
                        alert("Category Added Successfully")
                        location.assign("adminDashboard/public.php?createCategory")
                    </script>
            <?php 
                    }else{
                        ?>
                    <script>
                        alert("Category Uploaded Failed")
                        location.assign("adminDashboard/public.php?createCategory")
                    </script>
            <?php 
                    }

                }else{
                     ?>
            <script>
                alert("File Type Must Be Less JPG OR PNG")
                location.assign("adminDashboard/public.php?createCategory")
            </script>
            <?php 
                }
        }else{


            $_SESSION['sizeerror'] = "File Size Must Be Less Then 2MB";
            header("location:adminDashboard/public.php?createCategory");
            
            // ?>
            // <script>
            //     alert("File Size Must Be Less Then 2MB")
            //     location.assign("adminDashboard/public.php?createCategory")
            // </script>
            // <?php 
        }
    }


    //search process


    if(isset($_POST['search'])){
        $search = $_POST['search'];

        $query = mysqli_query(Connection(),
    "SELECT * FROM products WHERE name LIKE '%".$search."%'");
    
    
        if(mysqli_num_rows($query) > 0){    

        $searchproducts = "";

        foreach($query as $product){
            
        $searchproducts .= '

        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item '.$product['category_id'].'">
                            <!-- Block2 -->
                            <div class="block2">
                                <div class="block2-pic hov-img0">
                                    <img src="adminDashboard/uploads/'.$product['image'].'" alt="IMG-PRODUCT">

                                    <a href="#" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                        Quick View
                                    </a>
                                </div>

                                <div class="block2-txt flex-w flex-t p-t-14">
                                    <div class="block2-txt-child1 flex-col-l ">
                                        <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                            '.$product['name'].'
                                        </a>

                                        <span class="stext-105 cl3">
                                            '.$product['price'].'
                                        </span>
                                    </div>

                                    <div class="block2-txt-child2 flex-r p-t-3">
                                        <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                            <img class="icon-heart1 dis-block trans-04" src="images/icons/icon-heart-01.png" alt="ICON">
                                            <img class="icon-heart2 dis-block trans-04 ab-t-l" src="images/icons/icon-heart-02.png" alt="ICON">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';

           
        }

        echo $searchproducts;
            
        
        }


}


//Low To Hight PROCESS


if(isset($_POST['lowtohigh'])){


$lowtohigt = $_POST['lowtohigh'];

        $query = mysqli_query(Connection(),
    "SELECT * FROM products ORDER BY price ASC");
    
    
        if(mysqli_num_rows($query) > 0){    

        $searchproducts = "";

        foreach($query as $product){
            
        $searchproducts .= '

        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item '.$product['category_id'].'">
                            <!-- Block2 -->
                            <div class="block2">
                                <div class="block2-pic hov-img0">
                                    <img src="adminDashboard/uploads/'.$product['image'].'" alt="IMG-PRODUCT">

                                    <a href="#" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                                        Quick View
                                    </a>
                                </div>

                                <div class="block2-txt flex-w flex-t p-t-14">
                                    <div class="block2-txt-child1 flex-col-l ">
                                        <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                            '.$product['name'].'
                                        </a>

                                        <span class="stext-105 cl3">
                                            '.$product['price'].'
                                        </span>
                                    </div>

                                    <div class="block2-txt-child2 flex-r p-t-3">
                                        <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                            <img class="icon-heart1 dis-block trans-04" src="images/icons/icon-heart-01.png" alt="ICON">
                                            <img class="icon-heart2 dis-block trans-04 ab-t-l" src="images/icons/icon-heart-02.png" alt="ICON">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';

           
        }

        echo $searchproducts;
            
        
        }

}

//AddToCart

if(isset($_POST['addtocart'])){
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $query = mysqli_query(Connection(),"INSERT INTO cart (user_id,product_id,quantity)VALUES('$user_id','$product_id','$quantity')");

    if($query){
        ?>
        <script>
                        alert("Product Added Into Cart")
                        location.assign("cart.php")
                    </script>
        <?php 
    }

}
// checkout work

if(isset($_GET['checkout'])){
   $user_id = $_SESSION['user_id'];
   

   $getallproducts =mysqli_query(Connection(),"SELECT * FROM cart WHERE user_id = '$user_id' ");
   
 echo  $ordercode = rand(1000000000,99999999999);

   die();

   foreach($getallproducts as $product){
    $product_id = $product['product_id'];
    $quantity = $product['quantity'];

   $query =mysqli_query(Connection(),"INSERT INTO orders(user_id,product_id,quantity)VALUES('$user_id','$product_id','$quantity')");

   }

   $deletecartdata =mysqli_query(Connection(),"DELETE FROM cart WHERE user_id = '$user_id' ");

   if($deletecartdata){

   
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'ahmed.hasan01983@gmail.com';                     //SMTP username
    $mail->Password   = 'yqpvgntsnpgvogfo';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('ahmed.hasan01983@gmail.com', 'saqib');
    $mail->addAddress( $_SESSION['user_email'], $_SESSION['user_name']);     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'order confirmed mail';
    $mail->Body    = 'your order has been delevered to us now wait 2 to 3 days to order delevered</b>';
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo '<script>

    alert(order added succesfully now check your email)
    location.assign(cart.php); 
    </script>';
}

   }

   

}

?>
<?php 
session_start();
include 'header.php';
include 'db.php';

if (isset($_GET['order_id'])) {
    // Get the order_id from the URL
    $order_ids = $_GET['order_id'];

    
    $decoded_order_id = base64_decode($order_ids);
    
    if (!$decoded_order_id || !is_numeric($decoded_order_id)) {
        
        // http_response_code(404);
        // include('404.php');  
        // exit;  
    }
    
    $select_thank="SELECT * FROM `user_order` WHERE order_id='$decoded_order_id' ";
    $result_thank=mysqli_query($connection , $select_thank);
    $rows=mysqli_fetch_array($result_thank);
    $id=$rows['order_id'];
    $username=$rows['user_name'];
    $usermail=$rows['user_mail'];
    $usernumber=$rows['user_number'];
    $topic=$rows['topic'];
    $invoice_number=$rows['invoice_number'];
    $Subject=$rows['subject'];
    $order_type=$rows['order_type'];
    $citation=$rows['citation'];
    $time=$rows['time'];
    $price=$rows['price'];
    $description=$rows['description'];
    $docs=$rows['Documents'];
    $currency=$rows['Currency'];
    $DeadLine=$rows['DeadLine'];
    $academic=$rows['academic'];
    $paper=$rows['paper'];
}

?>

<style>
    li{
        margin : 10px;
    }
    .thank h1, h3{
        text-align: center;
        font-weight: 800;
        color: #4e888f;
        padding: 20px;
    }
    .thank h2{
        font-weight: 600;
        color: #4e888f;
    }
</style>


    <div class="container">
        <div class="row thank">
            <h1>Thank you for the placing the order</h1>
            <h3>Please Check Your email for more details.</h1>
            
            <div class="col-md-12">
                <h2>Order Summary given Below :</h2>
                <h2 >Hello <?php echo $username ?></h2>
                <p >Thank you for the order </p>
                <p >We have received the assignment and our expert team is going through it. You will receive a confirmation email soon once the assignment is confirmed. Meanwhile, you can check the detail of your order below:-</p>
                <ul>
                <li><strong > Username:</strong><?php echo $username ?></li>
                        <li><strong>Email:</strong><?php echo $usermail ?></li>
                        <li><strong>Mobile Number:</strong><?php echo $usernumber ?></li>
                        <li><strong>dissertation Topic:</strong><?php echo $topic ?></li>
                        <li><strong>Dissertation ID:</strong><?php echo $invoice_number ?></li>
                        <li><strong>Subject:</strong><?php echo $Subject ?></li>
                        <li><strong>Order type:</strong><?php echo $order_type ?></li>
                        <li><strong>Citation :</strong><?php echo $citation ?></li>
                        <li><strong>Academic:</strong><?php echo $academic ?></li>
                        <li><strong>Deadline:</strong><?php echo $DeadLine ?></li>
                        <li><strong>Time Zone:</strong> <?php echo $time ?></li>
                        <li><strong>Page:</strong> <?php echo $page ?></li>
                        <li><strong>paper:</strong> <?php echo $paper ?></li>
                        <li><strong>Accurate Price:</strong> <?php echo $price ?></li>
                        <li><strong>Additional Comments:</strong> <?php echo $description ?></li>
</ul>
            </div>
        </div>
    </div>
<?php 
include 'Footer.php';
?>

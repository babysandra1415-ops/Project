<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");

// Update booking status actions
if(isset($_GET['pid']))
{
    $upQry="update tbl_booking set booking_status=3 where booking_id='".$_GET['pid']."'";
    if($Con->query($upQry))
    {
        ?>
        <script>
        alert("Packed")
        window.location="ViewBooking.php"
        </script>
        <?php
    }
}

if(isset($_GET['sid']))
{
    $upQry="update tbl_booking set booking_status=4 where booking_id='".$_GET['sid']."'";
    if($Con->query($upQry))
    {
        ?>
        <script>
        alert("Shipped")
        window.location="ViewBooking.php"
        </script>
        <?php
    }
}

if(isset($_GET['did']))
{
    $upQry="update tbl_booking set booking_status=5 where booking_id='".$_GET['did']."'";
    if($Con->query($upQry))
    {
        ?>
        <script>
        alert("Dispatched")
        window.location="ViewBooking.php"
        </script>
        <?php
    }
}

if(isset($_GET['rid']))
{
    $upQry="update tbl_booking set booking_status=6 where booking_id='".$_GET['rid']."'";
    if($Con->query($upQry))
    {
        ?>
        <script>
        alert("Delivered")
        window.location="ViewBooking.php"
        </script>
        <?php
    }
}
if (isset($_GET['cid'])) {
    // Cancel booking
    $upBooking = "UPDATE tbl_booking SET booking_status=7 WHERE booking_id='".$_GET['cid']."'";
    if ($Con->query($upBooking)) {
        // Set related cart items back to available
        $upCart = "UPDATE tbl_cart SET cart_status=0 WHERE booking_id='".$_GET['cid']."'";
        $Con->query($upCart);
        ?>
        <script>
            alert("Order Cancelled & Refunded");
            window.location = "ViewBooking.php";
        </script>
        <?php
    }
}

?>

<?php include("SHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Booking List</title>
<style>
body {
     font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff;
    margin: 0;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 25px;
}
.table-container {
    max-width: 1200px;
    margin: 20px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 20px;
}
.filter-box {
    text-align: center;
    margin-bottom: 20px;
}
.filter-box select {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}
table.data-table {
    width: 100%;
    border-collapse: collapse;
}
table.data-table th, table.data-table td {
    border: 1px solid #fff;
    padding: 10px;
    text-align: center;
    vertical-align: middle;
}
table.data-table th {
    background: #fff;
}
table.data-table tr:hover {
    background: #f9f9f9;
}
a.action-link {
    text-decoration: none;
    color: #1976d2;
    font-weight: bold;
    margin: 0 5px;
}
a.action-link:hover {
    color: #0d47a1;
}
img.product-img {
    height: 100px;
    width: 75px;
    object-fit: cover;
    border-radius: 5px;
}
</style>
<script>
function filterStatus() {
    var status = document.getElementById("status_filter").value;
    window.location = "ViewBooking.php?status=" + status; // reload page with status param
}

// Prevent resubmission / unwanted action on refresh
window.addEventListener('load', function(){
    if(window.location.search.includes("pid=") || window.location.search.includes("sid=") || window.location.search.includes("did=") || window.location.search.includes("rid=")|| window.location.search.includes("cid=")){
        const url = new URL(window.location.href);
        url.searchParams.delete('pid');
        url.searchParams.delete('sid');
        url.searchParams.delete('did');
        url.searchParams.delete('rid');
        url.searchParams.delete('cid');
        window.history.replaceState({}, document.title, url.toString());
    }
});
</script>
</head>

<body>
<div class="table-container">
<h1>Booking List</h1>

<div class="filter-box">
    <label><b>Filter by Status:</b></label>
    <select id="status_filter" onchange="filterStatus()">
        <option value="">-- All --</option>
        <option value="1" <?php if(isset($_GET['status']) && $_GET['status']=="1") echo "selected";?>>Payment Pending</option>
        <option value="2" <?php if(isset($_GET['status']) && $_GET['status']=="2") echo "selected";?>>Payment Success</option>
        <option value="3" <?php if(isset($_GET['status']) && $_GET['status']=="3") echo "selected";?>>Product Packed</option>
        <option value="4" <?php if(isset($_GET['status']) && $_GET['status']=="4") echo "selected";?>>Product Shipped</option>
        <option value="5" <?php if(isset($_GET['status']) && $_GET['status']=="5") echo "selected";?>>Product Dispatched</option>
        <option value="6" <?php if(isset($_GET['status']) && $_GET['status']=="6") echo "selected";?>>Product Delivered</option>
        <option value="7" <?php if(isset($_GET['status']) && $_GET['status']=="7") echo "selected";?>>Cancelled</option>

    </select>
</div>

<div id="booking_result">
<form action="" method="post"  enctype="multipart/form-data">
<table class="data-table">
  <tr>
    <th>SlNo</th>
    <th>User Details</th>
    <th>Product Name</th>
    <th>Photo</th>
    <th>Price</th>
    <th>Details</th>
    <th>Category</th>
    <th>SubCategory</th>
    <th>Booking Date</th>
    <th>Booking Amount</th>
    <th>Cart Quantity</th>
    <th>Action</th>
  </tr>
  <?php 
  $i=0;
  $selQry="select * from tbl_category c 
           inner join tbl_subcategory s on c.category_id=s.category_id 
           inner join tbl_product p on s.subcategory_id=p.subcategory_id 
           inner join tbl_cart t on p.product_id=t.product_id 
           inner join tbl_booking b on t.booking_id=b.booking_id 
           inner join tbl_user u on b.user_id=u.user_id 
            WHERE seller_id='".$_SESSION['sid']."' and b.booking_status>0";

  // filter by status if selected
  if(isset($_GET['status']) && $_GET['status']!=""){
      $selQry .= " AND b.booking_status='".$_GET['status']."'";
  }

  $result=$Con->query($selQry);
  while($data=$result->fetch_assoc())
  { $i++; ?>
  <tr>
    <td><?php echo $i;?></td>
    <td>
        <?php echo $data['user_name'];?><br/>
        <?php echo $data['user_email'];?><br/>
        <?php echo $data['user_address'];?><br/>
        <?php echo $data['user_contact'];?><br/>
    </td>
    <td><?php echo $data['product_name'];?></td>
    <td><img src="../Assets/Files/Seller/Product/<?php echo $data['product_photo'];?>" class="product-img"/></td>
    <td><?php echo $data['product_price'];?></td>
    <td><?php echo $data['product_details'];?></td>
    <td><?php echo $data['category_name'];?></td>
    <td><?php echo $data['subcategory_name'];?></td>
    <td><?php echo $data['booking_date'];?></td>
    <td><?php echo $data['booking_amount'];?></td>
    <td><?php echo $data['cart_quantity'];?></td>
    <td>
    <?php
       if($data['booking_status']==1){ ?>
    Payment Pending
    <a href="ViewBooking.php?cid=<?php echo $data['booking_id']; ?>" class="action-link" style="color:green;">Cancel</a>
    <?php }
      else if($data['booking_status']==2){
            echo "Payment Success";
            echo ' <a href="ViewBooking.php?pid='.$data['booking_id'].'" class="action-link">Pack</a>';
        }
        else if($data['booking_status']==3){
            echo "Product Packed";
            echo ' <a href="ViewBooking.php?sid='.$data['booking_id'].'" class="action-link">Ship</a>';
        }
        else if($data['booking_status']==4){
            echo "Product Shipped";
            echo ' <a href="ViewBooking.php?did='.$data['booking_id'].'" class="action-link">Dispatch</a>';
        }
        else if($data['booking_status']==5){
            echo "Product Dispatched";
            echo ' <a href="ViewBooking.php?rid='.$data['booking_id'].'" class="action-link">Deliver</a>';
        }
        else if($data['booking_status']==6){
            echo "Product Delivered";
        }
    else if($data['booking_status']==7){
    echo "<span style='color:red; font-weight:bold;'>Cancelled</span>";
        }
    ?>
    </td>
  </tr>
  <?php } ?>
</table>
</form>
</div>
</div>
</body>
</html>

<?php include("SFoot.php");?>

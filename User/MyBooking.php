<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
include("Head.php");

// ✅ Cancel order action
if (isset($_GET['cid'])) {
    $cancelId = $_GET['cid'];
    $update = "UPDATE tbl_booking SET booking_status='7' WHERE booking_id='$cancelId'";
    if ($Con->query($update)) {
        echo "<script>alert('Your order has been cancelled. Amount will be refunded within 2–3 days.');</script>";
        echo "<script>window.location='MyBooking.php';</script>";
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Booking</title>
<style>
   body {
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 100px;
        font-size: 38px;
        color: #1f6938ff;
    }

  .table-container {
    width: 98%;
    margin: 0 auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    padding: 20px;
    overflow-x: auto;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
  }
  th, td {
    border: 1px solid #ccc;
    padding: 12px;
    text-align: center;
    font-size: 15px;
  }
  th {
    background-color: #ecf0f1;
    font-weight: bold;
  }
  tr:hover {
    background-color: #f1f1f1;
  }
  img {
    border-radius: 8px;
    object-fit: cover;
  }
  a {
    text-decoration: none;
    color: #e74c3c;
    font-weight: bold;
  }
  .filter-box {
    margin-bottom: 15px;
  }
</style>

<script>
// ✅ Confirmation before cancel
function confirmCancel() {
    return confirm("Are you sure you want to cancel this order? The amount will be refunded within 2–3 days.");
}

// ✅ Filter bookings by status
function filterStatus() {
    var status = document.getElementById("status_filter").value;
    window.location = "MyBooking.php?status=" + status;
}

// ✅ Prevent unwanted URL parameters after reload
window.addEventListener('load', function(){
    if(window.location.search.includes("pid=") || window.location.search.includes("sid=") || 
       window.location.search.includes("did=") || window.location.search.includes("rid=") || 
       window.location.search.includes("cid=")){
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
<form action="" method="post">
<h1>My Booking</h1>
<div class="table-container">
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
        <option value="7" <?php if(isset($_GET['status']) && $_GET['status']=="7") echo "selected";?>>Cancelled/Refunded</option>
    </select>
  </div>

<table>
  <tr>
    <th>SlNo</th>
    <th>Product Name</th>
    <th>Photo</th>
    <th>Price</th>
    <th>Details</th>
    <th>Category</th>
    <th>Subcategory</th>
    <th>Booking Date</th>
    <th>BookingID</th>
    <th>Booking Amount</th>
    <th>Cart Quantity</th>
    <th>Actions</th>
  </tr>
  <tr>
  <?php 
  $i=0;
  $selQry="SELECT * FROM tbl_booking b 
            INNER JOIN tbl_cart c ON b.booking_id=c.booking_id 
            INNER JOIN tbl_product p ON c.product_id=p.product_id 
            INNER JOIN tbl_subcategory s ON p.subcategory_id=s.subcategory_id 
            INNER JOIN tbl_category m ON s.category_id=m.category_id 
            WHERE user_id='".$_SESSION['uid']."' and booking_status>0";

  if(isset($_GET['status']) && $_GET['status']!=""){
      $selQry .= " AND b.booking_status='".$_GET['status']."'";
  }

  $result=$Con->query($selQry);
  while($data=$result->fetch_assoc()) {
      $i++;
  ?>
    <td><?php echo $i;?></td>
    <td><?php echo $data['product_name'];?></td>
    <td><img src="../Assets/Files/Seller/Product/<?php echo $data['product_photo'];?>" height="100" width="75"/></td>
    <td><?php echo $data['product_price'];?></td>
    <td><?php echo $data['product_details'];?></td>
    <td><?php echo $data['category_name'];?></td>
    <td><?php echo $data['subcategory_name'];?></td>
    <td><?php echo $data['booking_date'];?></td>
    <td><?php echo $data['booking_id'];?></td>
    <td><?php echo $data['booking_amount'];?></td>
    <td><?php echo $data['cart_quantity'];?></td>
    <td>
    <?php
    // ✅ Booking Status Logic
	if($data['booking_status']==1) {
      echo "<a href='Payment.php?bid=".$data['booking_id']."' >PayNow</a>"; ?>
      <br><br>

      <?php
		echo "Payment Pending<br>";
        echo "<a href='MyBooking.php?cid=".$data['booking_id']."' onclick=\"return confirmCancel();\">Cancel</a> |"; 
      
	}
	else if($data['booking_status']==2) {
		echo "Payment Success<br>";
        echo "<a href='MyBooking.php?cid=".$data['booking_id']."' onclick=\"return confirmCancel();\">Cancel</a>";
	}
	else if($data['booking_status']==3) {
		echo "Product Packed<br>";
        echo "<a href='MyBooking.php?cid=".$data['booking_id']."' onclick=\"return confirmCancel();\">Cancel</a>";
	}
	else if($data['booking_status']==4) {
		echo "Product Shipped<br>";
	}
	else if($data['booking_status']==5) {
		echo "Product Dispatched";
	}
	else if($data['booking_status']==6) {
	    echo "Product Delivered<br>";
        // ✅ Rating option after delivery
        $bookingId = $data['booking_id'];
        $uniqueKey = $_SESSION['uid'] . "_" . $data['product_id'] . "_" . $bookingId;
        $rateCheck = "SELECT * FROM tbl_rating 
                      WHERE user_id = '".$_SESSION['uid']."' 
                      AND product_id = '".$data['product_id']."' 
                      AND rating_content LIKE '%<!--".$uniqueKey."-->%'";
        $rateResult = $Con->query($rateCheck);
        if($rateResult && $rateResult->num_rows > 0){
            echo "<span style='color:green;font-weight:bold;'>Rated</span>";
        } else {
            echo '<a href="Rating.php?rid='.$data['product_id'].'&bid='.$bookingId.'">Rate</a>';
        }
	}
	else if($data['booking_status']==7) {
		echo "Order Cancelled & Refunded";
	}
    ?>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
</form>
</body>
</html>

<?php include("Foot.php");?>

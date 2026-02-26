<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");

if(isset($_POST['btn_submit']))
{
	$Name=$_POST['txt_name'];
	$Price=$_POST['txt_price'];
	$Details=$_POST['txt_details'];
	$Category=$_POST['sel_category'];
	$Scategory=$_POST['sel_subcategory'];
	$Photo=$_FILES['file_photo']['name'];
	$Path=$_FILES['file_photo']['tmp_name'];
	
	
	move_uploaded_file($Path,"../Assets/Files/Seller/Product/".$Photo);
	
	
		$insQry="insert into tbl_product(product_name,product_price,product_details,subcategory_id,product_photo,seller_id) values ('".$Name."','".$Price."','".$Details."','".$Scategory."','".$Photo."','".$_SESSION['sid']."')";
	if($Con->query($insQry))
	{?>
    <script>
	alert("Inserted");
	//window.location="Product.php";
    </script>
    
     <?php
        }
		else
	  {
		  
			?>
		<script>
		alert("Error");
		window.location="Product.php";	
		</script>
		<?php  
		}
		
}
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_product where product_id='".$_GET['Did']."'"; 
	if($Con->query($delQry))
	{?>
    <script>
	alert("deleted");
	window.location="Product.php";
	</script>
		<?php }
}
	
?>
<?php include("SHead.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Product Entry</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff;
      margin: 0;
      padding: 0;
}
h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 25px;
}
.card {
    max-width: 650px;
    margin: 20px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 25px 30px;
}
.card table {
    width: 100%;
    border: none;
}
.card td {
    padding: 10px 8px;
}
.card input[type="text"], .card input[type="file"], .card select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
}
.btn {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    margin: 5px;
}
.btn-submit {
    background: #4CAF50;
    color: white;
}
.btn-submit:hover {
    background: #388e3c;
}
.table-container {
    max-width: 950px;
    margin: 40px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 20px;
}
table.data-table {
    width: 100%;
    border-collapse: collapse;
}
table.data-table th, table.data-table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}
table.data-table th {
    background: #f0f0f0;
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
</head>

<body>
<div class="card">
<h1>My Products</h1>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
    <table>
        <tr>
            <td>Name</td>
            <td><input type="text" name="txt_name" id="txt_name" placeholder="Enter Product Name" required/></td>
        </tr>
        <tr>
            <td>Photo</td>
            <td><input type="file" name="file_photo" id="file_photo" required/></td>
        </tr>
        <tr>
            <td>Price</td>
            <td><input type="text" name="txt_price" id="txt_price" placeholder="Enter Price" required pattern="[0-9]+" required/></td>
        </tr>
        <tr>
            <td>Details</td>
            <td><input type="text" name="txt_details" id="txt_details" placeholder="Enter Product Details" required/></td>
        </tr>
        <tr>
            <td>Category</td>
            <td>
                <select name="sel_category" id="sel_category" onChange="getsubcategory(this.value)" required>
                    <option value="">SELECT</option>
                    <?php
                    $selQry="select * from tbl_category";
                    $row=$Con->query($selQry);
                    while($data=$row->fetch_assoc())
                    {
                    ?>
                    <option value="<?php echo $data['category_id']?>"><?php echo $data['category_name']?></option>
                    <?php } ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Subcategory</td>
            <td>
                <select name="sel_subcategory" id="sel_subcategory" required>
                    <option value="">SELECT</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit"/>
            </td>
        </tr>
    </table>
</form>
</div>
<h1 id="product">Your Products</h2>
<div class="table-container">
    <table class="data-table">
        <tr>
            <th>SL NO.</th>
            <th>Name</th>
            <th>Photo</th>
            <th>Price</th>
            <th>Details</th>
            <th>Category</th>
            <th>Subcategory</th>
             <th>Remaining Stock</th>
            <th>Action</th>
        </tr>
        <?php 
        $i=0; 
        $Selquery="select * from tbl_product p inner join tbl_subcategory s on p.subcategory_id=s.subcategory_id inner join tbl_category c on s.category_id=c.category_id WHERE p.seller_id = '".$_SESSION['sid']."'";
        $result=$Con->query($Selquery);
        while($data=$result->fetch_assoc())
        { 
            $i++; 
            $selstock = "SELECT sum(stock_quantity) as stock FROM tbl_stock WHERE product_id='" . $data["product_id"] . "'";
      $selstock1 = "SELECT sum(cart_quantity) as cart_qty FROM tbl_cart WHERE product_id='" . $data["product_id"] . "' AND cart_status > 0";
      $stockRes = $Con->query($selstock)->fetch_assoc();
      $cartRes = $Con->query($selstock1)->fetch_assoc();

      $totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
      $totalCart = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
      $remaining = $totalStock - $totalCart;
        ?>
        <tr>
            <td><?php echo $i?></td>
            <td><?php echo $data['product_name']?></td>
            <td><img src="../Assets/Files/Seller/Product/<?php echo $data['product_photo'];?>" class="product-img"/></td>
            <td><?php echo $data['product_price']?></td>
            <td><?php echo $data['product_details']?></td>
            <td><?php echo $data['category_name']?></td>
            <td><?php echo $data['subcategory_name']?></td>
            <td><?php echo $remaining?></td>
            <td>
                <a href="Product.php?Did=<?php echo $data['product_id'];?>" class="action-link">Delete</a> |
                <a href="Stock.php?Sid=<?php echo $data['product_id'];?>" class="action-link">Add_Stock</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>


<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getsubcategory(cid) {
    $.ajax({
      url: "../Assets/Ajaxpages/Ajaxsubcategory.php?cid=" + cid,
      success: function (result) {

        $("#sel_subcategory").html(result);
      }
    });
  }
</script>
<?php include("SFoot.php");?>
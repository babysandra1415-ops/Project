<?php 
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
	$Stock=$_POST['txt_squantity'];
	
	
	 
	 $insQry="insert into tbl_stock(stock_quantity,stock_edate,product_id) values('".$Stock."',Curdate(),'".$_GET['Sid']."')";
	 if($Con->query($insQry))
	 {?>
     <script>
	alert("inserted");
	window.location="Stock.php?Sid=<?php echo $_GET['Sid']?>";	 
	</script>
		 <?php 
		}}
		
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_stock where stock_id='".$_GET['Did']."'";
	if($Con->query($delQry))
	{?>
    <script>
    alert("Deleted");
	window.location="Stock.php?Sid=<?php echo $_GET['Sid']?>";
    </script>
	<?php 
	}}

?>
<?php include("SHead.php");?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Stock Entry</title>
<style>
    body {
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 100px;
        font-size: 28px;
        color: #2e7d32;
    }

    .form-container {
        max-width: 500px;
        margin: 30px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: #222;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #2e7d32;
        outline: none;
        box-shadow: 0 0 6px rgba(46,125,50,0.3);
    }

    .form-actions {
        text-align: center;
    }

    .form-actions input {
        background-color: #2e7d32;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .form-actions input:hover {
        opacity: 0.9;
    }

    /* Stock Table */
    .stock-table {
        max-width: 800px;
        margin: 40px auto;
        border-collapse: collapse;
        width: 100%;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }

    .stock-table th, .stock-table td {
        padding: 14px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }

    .stock-table th {
        background-color: #2e7d32;
        color: white;
        font-size: 16px;
    }

    .stock-table tr:hover {
        background-color: #f5f5f5;
    }

    .delete-link {
        color: #d32f2f;
        text-decoration: none;
        font-weight: bold;
    }

    .delete-link:hover {
        text-decoration: underline;
    }
</style>
</head>

<body>
    <h1>Stock Entry</h1>

    <div class="form-container">
        <form action="" method="post">
            <div class="form-group">
                <label for="txt_squantity">Stock Quantity</label>
                <input type="text" name="txt_squantity" id="txt_squantity" placeholder="Enter Quantity" required />
            </div>
            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </div>
        </form>
    </div>

    <table class="stock-table">
        <tr>
            <th>Sl No.</th>
            <th>Date</th>
            <th>Quantity</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $selQry="select * from tbl_stock where product_id='".$_GET['Sid']."'";
        $result=$Con->query($selQry);
        while($data=$result->fetch_assoc()) {
            $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $data['stock_edate'];?></td>
            <td><?php echo $data['stock_quantity'];?></td>
            <td><a class="delete-link" href="Stock.php?Did=<?php echo $data['stock_id'];?>&Sid=<?php echo $_GET['Sid']?>">Delete</a></td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>

<?php include("SFoot.php");?>
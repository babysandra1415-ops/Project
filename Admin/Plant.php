<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
$plantid="";
$plantname="";
$txtid="";
if(isset($_POST['btn_submit']))
{
	$Plant=$_POST['txt_plantname'];
	$txtid="";
	$txtid=$_POST['txt_id'];
	

	if(!$txtid == "")
	{
	$upquery="update tbl_plant set plant_name='".$Plant."' where plant_id='".$txtid."'";
		if($Con->query($upquery))
		{
		?>
		<script>
		alert("updated");
		window.location="Plant.php";
		</script>
		<?php 
		}
 	}
	else
  	{
		$insqry="insert into tbl_plant(plant_name) values('".$Plant."')";
		echo $insqry;
		if($Con->query($insqry))
		{
			?>
			<script>
				alert("Inserted");
				window.location="Plant.php";
			</script>
			<?php
		}
	}
}
if(isset($_GET['Cid']))
{
	$delquery="delete from tbl_plant where plant_id='".$_GET['Cid']."'";
	
	if($Con->query($delquery))
	{?>
    <script>
	alert("Deleted");
	window.location="Plant.php";
	</script>
    <?php 
	}}
if(isset($_GET['Eid']))
{
	$plantid="";
	$Selquery="select * from tbl_plant where plant_id='".$_GET['Eid']."'";
	$row=$Con->query($Selquery);
	$data=$row->fetch_assoc();
	$plantid=$data['plant_id'];
	$plantname=$data['plant_name'];
	
}		
?>
<?php include("AHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Plant</title>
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
    padding: 20px;
  }
  .card {
    max-width: 500px;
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
  .card input[type="text"] {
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
  .btn-clear {
    background: #f44336;
    color: white;
  }
  .btn-clear:hover {
    background: #d32f2f;
  }
  .table-container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 20px;
  }
  .table-container h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #333;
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
</style>
</head>

<body>
<form action="" method="post">

  <h1>Plant</h1>
  
  <!-- Card for Form -->
  <div class="card">
    <table>
      <tr>
        <td>Plant</td>
        <td>
          <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $plantid ?>"/>
          <input type="text" name="txt_plantname" id="txt_plantname" placeholder="Enter Plant Name" value="<?php echo $plantname ;?>" required/>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit"/> 
          <input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="btn btn-clear"/>
        </td>
      </tr>
    </table>
  </div>

  <!-- Card for Plant List -->
  <div class="table-container">
    <h2>Plant List</h2>
    <table class="data-table">
      <tr>
        <th>Sl No</th>
        <th>Plant</th>
        <th>Actions</th>
      </tr>
      <?php 
      $selquery="select * from tbl_plant";
      $result=$Con->query($selquery);
      $i=0;
      while($data=$result->fetch_assoc())
      {
        $i++; ?>
      <tr>
        <td><?php echo $i;?></td>
        <td><?php echo $data['plant_name']?></td>
        <td>
          <a href="Plant.php?Cid=<?php echo $data['plant_id']; ?>" class="action-link">Delete</a> | 
          <a href="Plant.php?Eid=<?php echo $data['plant_id'];?>" class="action-link">Edit</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

</form>
</body>
</html>

<?php include("AFoot.php");?>
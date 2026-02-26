<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
$subcategoryid="";
$subcategoryname="";
$categoryid="";
if(isset($_POST['btn_submit']))
{
	$Category=$_POST['sel_category'];
	
	$subcategoryid=$_POST['txt_id'];
	$Subcategory=$_POST['txt_subcategory'];
if($subcategoryid == "")	
{
	$insquery="insert into tbl_subcategory(category_id,subcategory_name) values('".$Category."','".$Subcategory."')";
	if($Con->query($insquery))
	{?>
    <script>
	alert("Inserted");
	window.location="Subcategory.php"
    </script>
    <?php 
	}
}
else
{$Upquery="update tbl_subcategory set subcategory_name='".$Subcategory."', category_id='".$Category."' where subcategory_id='".$subcategoryid."'";
	if($Con->query($Upquery))
	{?>
    <script>
    alert("Updated");
    window.location="Subcategory.php";
    </script>
    <?php } }
}
if(isset($_GET['Did']))
{
	$delquery="delete from tbl_subcategory where subcategory_id='".$_GET['Did']."'";
	if($Con->query($delquery))
	{?>
    <script>
    alert("Deleted")
    window.location="Subcategory.php"</script>
    <?php }
}
if(isset($_GET['Eid']))
{
	$selQry="select * from tbl_subcategory where subcategory_id='".$_GET['Eid']."'";
	$row=$Con->query($selQry);
	$data=$row->fetch_assoc();
	$subcategoryid=$data['subcategory_id'];
	$categoryid=$data['category_id'];
	$subcategoryname=$data['subcategory_name'];}
?>
<?php include("AHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Sub Category</title>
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
  .card input[type="text"], .card select {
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
    max-width: 700px;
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
</style>
</head>
<body>
<h1>Sub Category</h1>

<!-- Card for Form -->
<div class="card">
<form action="" method="post">
    <table>
      <tr>
        <td>Category</td>
        <td>
          <select name="sel_category" id="sel_category" required>
            <option value="">SELECT</option>
            <?php
            $selQry="select * from tbl_category";
            $row=$Con->query($selQry);
            while($data=$row->fetch_assoc())
            {
                $selected = ($categoryid == $data['category_id']) ? "selected" : "";
                echo '<option value="'.$data['category_id'].'" '.$selected.'>'.$data['category_name'].'</option>';
            }
            ?>
          </select>
        </td>
      </tr>
      <tr>
        <td>SubCategory</td>
        <td>
          <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $subcategoryid ?>"/>
          <input type="text" name="txt_subcategory" id="txt_subcategory" placeholder="Enter SubCategory" value="<?php echo $subcategoryname?>" required/>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit" />
          <input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="btn btn-clear"/>
        </td>
      </tr>
    </table>
</form>
</div>

<!-- Card for Table -->
<div class="table-container">
  <table class="data-table">
      <tr>
        <th>SL.NO</th>
        <th>Category</th>
        <th>SubCategory</th>
        <th>Actions</th>
      </tr>
      <?php 
      $i=0;
      $selquery="select * from tbl_subcategory s inner join tbl_category c on s.category_id = c.category_id";
      $result=$Con->query($selquery);
      while($data=$result->fetch_assoc())
      {
          $i++; ?>
      <tr>
        <td><?php echo $i?></td>
        <td><?php echo $data['category_name']?></td>
        <td><?php echo $data['subcategory_name']?></td>
        <td>
          <a href="Subcategory.php?Did=<?php echo $data['subcategory_id']?>" class="action-link">Delete</a> | 
          <a href="Subcategory.php?Eid=<?php echo $data['subcategory_id']?>" class="action-link">Edit</a>
        </td>
      </tr>
      <?php } ?>
  </table>
</div>

</body>
</html>

<?php include("AFoot.php");?>
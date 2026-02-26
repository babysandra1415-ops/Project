<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
$plantid="";


if(isset($_POST['btn_submit']))

{$Photo = time()."_".basename($_FILES['file_photo']['name']);
$Path = $_FILES['file_photo']['tmp_name'];
move_uploaded_file($Path, "../Assets/Files/Blogphoto/".$Photo);

	$Plant=$_POST['sel_plant'];
	$details=$_POST['txt_pdetails'];
	
	$insquery="insert into tbl_information(plant_id,information_photo,information_details,information_date,user_id) values('".$Plant."','".$Photo."','".$details."',Curdate(),'".$_SESSION['uid']."')";
	if($Con->query($insquery))
	{?>
    <script>
	alert("Inserted");
	window.location="UInformation.php";
    </script>
    <?php 
	}}
	
	if(isset($_GET['Did']))
{
	$delquery="delete from tbl_information where information_id='".$_GET['Did']."'";
	if($Con->query($delquery))
	{?>
    <script>
    alert("Deleted")
    window.location="UInformation.php"</script>
    <?php }
}
	?>
  <?php include("Head.php");?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Plant Info</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #fff;
    margin: 0;
    padding: 0;
  }

  h1 {
    text-align: center;
    margin: 20px 0;
    color: #2e7d32;
  }

  /* Fixed Add Form (below header) */
  .feedback-box {
    position: sticky;
    top: 0;
    z-index: 1000;
    width: 100%;
    background: #fff;
    padding: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
  }
  .feedback-box form {
    max-width: 800px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
  }
  .feedback-box select,
  .feedback-box input[type="file"],
  .feedback-box textarea {
    flex: 1 1 200px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #fff;
  }
  .feedback-box textarea {
    min-height: 60px;
  }
  .feedback-box input[type="submit"] {
    padding: 10px 20px;
    background: #2ecc71;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
  }
  .feedback-box input[type="submit"]:hover {
    background: #27ae60;
  }

  /* Plant List (one per row) */
  .plant-list {
    max-width: 900px;
    margin: 30px auto;
    padding: 0 15px;
  }

  .plant-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    overflow: hidden;
    transition: 0.3s;
  }
  .plant-card:hover {
    transform: translateY(-5px);
  }
  .plant-card img {
    width: 100%;
    height: 500px;   /* Big photo */
    object-fit: cover;
  }
  .plant-info {
    padding: 20px;
    text-align: left;
  }
  .plant-info h3 {
    margin: 0;
    font-size: 24px;
    color: #34495e;
  }
  .plant-info p {
    margin: 15px 0 0;
    font-size: 16px;
    color: #555;
    line-height: 1.5em;
  }
  .plant-info a {
    display: inline-block;
    margin-top: 12px;
    color: #e74c3c;
    text-decoration: none;
    font-weight: bold;
  }
</style>
</head>

<body>
  <h1>Share Your Mind</h1>

  <!-- Add Plant Form -->
  <div class="feedback-box">
    <form action="" method="post" enctype="multipart/form-data">
      <select name="sel_plant" id="sel_plant" required>
        <option value="">SELECT</option>
        <?php
        $selQry="select * from tbl_plant";
        $row=$Con->query($selQry);
        while($data=$row->fetch_assoc()) {
        ?>
        <option 
        <?php if($plantid == $data['plant_id']) { echo "Selected"; } ?>
        value="<?php echo $data['plant_id']?>"><?php echo $data['plant_name']?></option>
        <?php } ?>
      </select>

      <input type="file" name="file_photo" id="file_photo" placeholder="Insert Images" />

      <textarea name="txt_pdetails" id="txt_pdetails" placeholder="Enter Plant Details" required></textarea>

      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </form>
  </div>

  <h1>Your Shares</h1>
  <!-- Plant Cards (One per Row) -->
  <div class="plant-list">
    <?php
    $i=0;
    $selQry="select * from tbl_information i 
            inner join tbl_plant p on p.plant_id=i.plant_id 
            where i.user_id='".$_SESSION['uid']."'  ORDER BY i.information_date DESC";
    $result=$Con->query($selQry);
    while($data=$result->fetch_assoc()) { $i++; ?>
      <div class="plant-card">
        <img src="../Assets/Files/Blogphoto/<?php echo $data['information_photo'];?>" alt="Plant Image">
        <div class="plant-info">
          <h3><?php echo $data['plant_name']; ?></h3>
          <p><?php echo $data['information_details'];?></p>
          <a href="UInformation.php?Did=<?php echo $data['information_id'];?>">Delete</a>
        </div>
      </div>
    <?php } ?>
  </div>
</body>
</html>

<?php include("Foot.php");?>
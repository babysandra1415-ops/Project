<?php
include("../Assets/Connection/Connection.php");
session_start();
$Feedback="";
if(isset($_POST['btn_submit']))
{
$Feedback=$_POST['txt_feedback'];
$insQry="insert into tbl_feedback(feedback_content,user_id) values('".$Feedback."','".$_SESSION['uid']."')" ;
if($Con->query($insQry))
{?>
<script>
alert("Feedback Entered");
window.location="HomePage.php";
</script>
<?php
}}

if(isset($_GET['Did']))
{
	$delQry="delete from tbl_feedback where feedback_id='".$_GET['Did']."'";
	if($Con->query($delQry))
	{?><script>
    alert(Deleted);
    window.location="Feedback.php";
    </script>
		<?php
        }}
        
?>
<?php include("Head.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Feedback</title>
<style>
  body {
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    margin: 0;
    padding: 0;
  }
  h1 {
        text-align: center;
       
        font-size: 38px;
        color: #2e7d32;
    }
  .form-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 70vh;
    padding: 30px;
  }

  .card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    padding: 25px;
    width: 450px;
    margin-bottom: 30px;
  }

  .card h1 {
    text-align: center;
    font-size: 38px;
    color: #2e7d32;
    margin-bottom: 20px;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
  }

  .form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
    transition: border 0.3s;
  }

  .form-group input:focus {
    border-color: #4CAF50;
  }

  .btn-container {
    text-align: center;
    margin-top: 15px;
  }

  .btn {
    background: #4CAF50;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
  }

  .btn:hover {
    background: #45a049;
  }

  /* Feedback List Styling */
  .feedback-list {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    padding: 20px;
    width: 700px;
  }

  .feedback-list table {
    width: 100%;
    border-collapse: collapse;
  }

  .feedback-list th, 
  .feedback-list td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }

  .feedback-list th {
    background: #4CAF50;
    color: white;
    font-weight: 600;
  }

  .feedback-list tr:hover {
    background: #f9f9f9;
  }

  .feedback-list a {
    color: #d9534f;
    text-decoration: none;
    font-weight: 600;
  }

  .feedback-list a:hover {
    text-decoration: underline;
  }
</style>
</head>

<body>
<div class="form-container">

  <!-- Feedback Form -->
  <div class="card">
    <h1>Feedback</h1>
    <form action="" method="post">
      <div class="form-group">
        <label for="txt_feedback">Feedback Content</label>
        <input type="text" name="txt_feedback" id="txt_feedback" placeholder="Enter feedback" required/>
      </div>
      <div class="btn-container">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn"/>
      </div>
    </form>
  </div>

  <!-- Feedback List -->
  <div class="feedback-list">
    <h2>Previous Feedbacks</h2>
    <table>
      <tr>
        <th>Sl No</th>
        <th>Feedback Content</th>
        <th>Action</th>
      </tr>
      <?php 
      $i=0;
      $selQry="select * from tbl_feedback where user_id='".$_SESSION['uid']."'";
      $result=$Con->query($selQry);
      while($data=$result->fetch_assoc()) { $i++; ?>
      <tr>
        <td><?php echo $i;?></td>
        <td><?php echo $data['feedback_content'];?></td>
        <td><a href="Feedback.php?Did=<?php echo $data['feedback_id']?>">Delete</a></td>
      </tr>
      <?php } ?>
    </table>
  </div>

</div>
</body>
</html>

<?php include("Foot.php");?>
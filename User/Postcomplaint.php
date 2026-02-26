<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
if(isset($_POST['btn_submit']))
{ $Title=$_POST['txt_title'];
  $Content=$_POST['txt_content'];
  $Booking=$_POST['sel_booking'];
  $Seller=$_POST['txt_sellername'];
  $insQry="insert into tbl_complaint(complaint_title,complaint_content,complaint_date,user_id,booking_id,complaint_seller) values('".$Title."','".$Content."',Curdate(),'".$_SESSION['uid']."','".$Booking."','".$Seller."')";
	if($Con->query($insQry))
	{?>
	<script>
	alert("Inserted");
	window.location="Postcomplaint.php";
	</script>
    <?php
    }}
	
if(isset($_GET['Did']))
{
	$delQry="delete from tbl_complaint where complaint_id='".$_GET['Did']."'";
	if($Con->query($delQry))
	{?><script>
    alert(Deleted);
    window.location="Postcomplaint.php";
    </script>
		<?php
        }}
?>
<?php include("Head.php");?>
<style>
body {
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff;
    margin: 0;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #2e7d32;
    font-size: 38px;
    margin-bottom: 30px;
}
.card {
    max-width: 900px;
    margin: 0 auto 40px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    padding: 30px;
}
.card table {
    width: 100%;
    border-collapse: collapse;
    font-size: 16px;
}
.card table th, .card table td {
    border: 1px solid #ccc;
    padding: 12px 10px;
    text-align: center;
}
.card table th {
    background: #f5f5f5;
    font-weight: bold;
    font-size: 18px;
}
.card table tr:hover {
    background: #f9f9f9;
}
input[type="text"], select {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}
input[type="submit"] {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    background: #4CAF50;
    color: white;
    font-size: 16px;
    cursor: pointer;
}
input[type="submit"]:hover {
    background: #388e3c;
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

<form action="" method="post">
    <h1>Post Complaints</h1>

    <!-- Form Card -->
    <div class="card">
        <table>
            <tr>
                <td>Booking</td>
                <td>
                    <select name="sel_booking" id="sel_booking" required>
                        <option value="">--Select Booking--</option>
                        <?php
                        $bookQry="select * from tbl_booking where user_id='".$_SESSION['uid']."'";
                        $bookResult=$Con->query($bookQry);
                        while($bookData=$bookResult->fetch_assoc()) {
                            echo '<option value="'.$bookData['booking_id'].'">Booking #'.$bookData['booking_id'].'</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Seller Name</td>
                <td><input type="text" name="txt_sellername" id="txt_sellername" placeholder="Enter Seller Name" /></td>
            </tr>
            <tr>
                <td>Title</td>
                <td><input type="text" name="txt_title" id="txt_title" placeholder="Enter Complaint Title" required/></td>
            </tr>
            <tr>
                <td>Content</td>
                <td><input type="text" name="txt_content" id="txt_content" placeholder="Enter your complaint" required/></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_submit" value="Submit" />
                </td>
            </tr>
        </table>
    </div>

    <!-- Table Card -->
    <div class="card">
        <table>
            <tr>
                <th>SlNo</th>
                <th>BookingID</th>
                <th>Seller</th>
                <th>Title</th>
                <th>Content</th>
                <th>Reply</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php
            $i=0;
            $selQry="select * from tbl_complaint WHERE user_id='".$_SESSION['uid']."'";
            $result=$Con->query($selQry);
            while($data=$result->fetch_assoc()) { $i++; ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $data['booking_id'];?></td>
                <td><?php echo $data['complaint_seller'];?></td>
                <td><?php echo $data['complaint_title'];?></td>
                <td><?php echo $data['complaint_content'];?></td>
                <td><?php echo $data['complaint_reply'];?></td>
                <td><?php echo $data['complaint_date'];?></td>
                <td><a class="action-link" href="Postcomplaint.php?Did=<?php echo $data['complaint_id'];?>">Delete</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</form>
            </body>
            </html>
<?php include("Foot.php");?>
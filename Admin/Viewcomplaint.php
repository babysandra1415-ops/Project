<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");

if(isset($_GET['eid']))
{
	$upQry="update tbl_complaint set complaint_status=1 where complaint_id='".$_GET['eid']."'";
	if($Con->query($upQry))
		{
			?>
            <script>
			alert("Enquiring")
			window.location="Viewcomplaint.php"
			</script>
            <?php
		}
}
if(isset($_GET['rid']))
{
	$upQry="update tbl_complaint set complaint_status=2 where complaint_id='".$_GET['rid']."'";
	if($Con->query($upQry))
		{
			?>
            <script>
			alert("Solved")
			window.location="Viewcomplaint.php"
			</script>
            <?php
		}
}
if(isset($_GET['sid']))
{
	$upQry="update tbl_complaint set complaint_status=3 where complaint_id='".$_GET['sid']."'";
	if($Con->query($upQry))
		{
			?>
            <script>
			alert("Replied")
			window.location="Viewcomplaint.php"
			</script>
            <?php
		}
}

if(isset($_GET['Did']))
{
	$Delquery="delete from tbl_complaint where complaint_id='".$_GET['Did']."'";
	if($Con->query($Delquery))
	{
		?>
	<script>
	alert("Deleted");
	window.location="Viewcomplaint.php";
	</script>
	<?php
	}
}
?>

<?php include("AHead.php");?>
<style>
/* Unique styling for complaint page */
.complaint-container {
    margin-left: 260px; /* same as sidebar width */
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff;
    min-height: 100vh;
}

.complaint-container h1 {
    text-align: center;
    color: #2e7d32;
    font-size: 28px;
    margin-bottom: 25px;
}

.complaint-card {
    width: 95%;
    margin: 0 auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    padding: 20px;
    overflow-x: auto;
}

.complaint-card table {
    width: 95%;
    margin: 0 auto;
    border-collapse: collapse;
    font-size: 14px;
}

.complaint-card th, .complaint-card td {
    border: 1px solid #ccc;
    padding: 10px 8px;
    text-align: center;
}

.complaint-card th {
    background: #f0f0f0;
    font-weight: bold;
    font-size: 15px;
}

.complaint-card tr:hover {
    background: #f9f9f9;
}

a.action-link {
    text-decoration: none;
    color: #1976d2;
    font-weight: bold;
    margin: 0 4px;
}
a.action-link:hover {
    color: #0d47a1;
}
</style>
<br/>
<br/>
<vr/>
<div class="complaint-container">
<form action="" method="post">
    <h1>View Complaints</h1>
<div class="filter-box">
    <label><b>Filter by Status:</b></label>
    <select id="status_filter" onchange="filterStatus()">
        <option value="">-- All --</option>
        <option value="0" <?php if(isset($_GET['status']) && $_GET['status']=="1") echo "selected";?>>Pending</option>
        <option value="1" <?php if(isset($_GET['status']) && $_GET['status']=="1") echo "selected";?>>Enquired</option>
        <option value="2" <?php if(isset($_GET['status']) && $_GET['status']=="2") echo "selected";?>>Solved</option>
        <option value="3" <?php if(isset($_GET['status']) && $_GET['status']=="3") echo "selected";?>>Replied</option>
        
    </select>
</div>
    <div class="complaint-card">
        <table>
            <tr>
                <th>SlNo</th>
                <th>User Details</th>
                <th>SellerName</th>
                <th>BookingID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Date</th>
                <th>Action</th>
                <th>Reply</th>
                <th>ComplaintStatus</th>
                <th>Delete</th>
            </tr>
            <?php 
            $i=0;
            $selQry="select * from tbl_complaint c inner join tbl_user u on c.user_id=u.user_id";
            if(isset($_GET['status']) && $_GET['status']!=""){
      $selQry .= " AND c.complaint_status='".$_GET['status']."'";
  }
  
  
            $result=$Con->query($selQry);
            while($data=$result->fetch_assoc()) { $i++; ?>
            <tr>
                <td><?php echo $i;?></td>
                <td><?php echo $data['user_name'];?> <br />
                    <?php echo $data['user_email'];?></td>
                <td><?php echo $data['complaint_seller'];?></td>
                <td><?php echo $data['booking_id'];?></td>
                <td><?php echo $data['complaint_title'];?></td>
                <td><?php echo $data['complaint_content'];?></td>
                <td><?php echo $data['complaint_date'];?></td>
                <td><a class="action-link" href="Reply.php?Rid=<?php echo $data['complaint_id'];?>">Reply</a></td>
                <td><?php echo $data['complaint_reply'];?></td>
                <td>
                <?php 
                if($data['complaint_status']==0) {
                    echo "Pending"; ?>
                    <br><a href="Viewcomplaint.php?eid=<?php echo $data['complaint_id']?>">Enquire</a>
                <?php } elseif($data['complaint_status']==1) {
                    echo "Enquired"; ?>
                    <br><a href="Viewcomplaint.php?rid=<?php echo $data['complaint_id']?>">RepliedTo</a>
                <?php } elseif($data['complaint_status']==2) {
                    echo "Replied"; ?>
                    <br><a href="Viewcomplaint.php?sid=<?php echo $data['complaint_id']?>">Solve</a>
                <?php } elseif($data['complaint_status']==3) {
                    echo "Solved";
                } ?>
                </td>
                <td><a class="action-link" href="Viewcomplaint.php?Did=<?php echo $data['complaint_id'];?>">Delete</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>
    <script>
function filterStatus() {
    var status = document.getElementById('status_filter').value;
    if(status) {
        window.location = "Viewcomplaint.php?status=" + status;
    } else {
        window.location = "Viewcomplaint.php";
    }
}
</script>

</form>
</div>

<?php include("AFoot.php");?>

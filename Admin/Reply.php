<?php
include("../Assets/Connection/Connection.php");
$Reply="";

if(isset($_POST['btn_submit']))
{   
	$Reply=$_POST['txt_reply'];
	$upQry="update tbl_complaint set complaint_reply='".$Reply."' where complaint_id='".$_GET['Rid']."'";
	if($Con->query($upQry))
	{?>
	<script>
    alert("Replied")
    window.location="Viewcomplaint.php";
    </script>
		<?php 
		}}
?>
<?php include("AHead.php");?>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9f9f9;
    margin: 0;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #2e7d32;
    font-size: 28px;
    margin-bottom: 30px;
}
.card {
    max-width: 600px;
    margin: 0 auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    padding: 25px 30px;
}
.card table {
    width: 100%;
    border-collapse: collapse;
    font-size: 16px;
}
.card td {
    padding: 12px 10px;
    vertical-align: top;
}
textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    resize: vertical;
}
input[type="submit"] {
    padding: 10px 25px;
    border-radius: 8px;
    border: none;
    background-color: #4CAF50;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
}
input[type="submit"]:hover {
    background-color: #388e3c;
}
</style>

<form action="" method="post">
<h1>Reply to Comments</h1>

<div class="card">
    <table>
        <tr>
            <td>Reply</td>
            <td>
                <label for="txt_reply"></label>
                <textarea name="txt_reply" id="txt_reply" cols="45" rows="5" placeholder="Reply to the comment" required></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</div>
</form>

</body>
</html>
<?php include("AFoot.php");?>
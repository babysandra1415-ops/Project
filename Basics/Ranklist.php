<?php
$Total='';
$Percentage='';
	if(isset($_POST['btn_sub']))
	{
		$Mark1=$_POST['txt_mark1'];
		$Mark2=$_POST['txt_mark2'];
		$Mark3=$_POST['txt_mark3'];
		$Total=$Mark1+$Mark2+$Mark3;
		$Percentage=($Total*100)/300;
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Ranklist</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">

<table width="200" border="1">
  <tr>
    <td width="81">Name</td>
    <td width="103"><label for="txt_name"></label>
    <input type="text" name="txt_name" id="txt_name" /></td>
  </tr>
  <tr>
    <td>RollNo</td>
    <td><label for="txt_RollNo"></label>
      <input type="text" name="txt_rollno" id="txt_rollno" /></td>
  </tr>
  <tr>
    <td>Mark 1</td>
    <td><label for="txt_mark1"></label>
      <input type="text" name="txt_mark1" id="txt_mark1" /></td>
  </tr>
  <tr>
    <td>Mark 2</td>
    <td><label for="txt_mark2"></label>
      <input type="text" name="txt_mark2" id="txt_mark2" /></td>
  </tr>
  <tr>
    <td>Mark 3</td>
    <td><label for="txt_mark3"></label>
      <input type="text" name="txt_mark3" id="txt_mark3" /></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="btn_sub" id="btn_sub" value="SUBMIT" />
    </div></td>
  </tr>
  <tr>
    <td>Total</td>
    <td><label for="txt_total"></label><?php echo $Total;?></td>
  </tr>
  <tr>
    <td>Percentage</td>
    <td><label for="txt_percentage"></label><?php echo $Percentage; ?></td>
  </tr>
</table></form>
</body>
</html>
<?php 
$Smallest='';
if(isset($_POST['btn_result']))
{
	$Number1=$_POST['txt_num1'];
	$Number2=$_POST['txt_num2'];
	$Number3=$_POST['txt_num3'];

{
	if($Number1<$Number2)
	{
		if($Number1<$Number3)
		$Smallest=$Number1;
		else
		$Smallest=$Number3;
	}
	else
	{
		if($Number2<$Number3)
		$Smallest=$Number2;
		else
		$Smallest=$Number3;
	}}}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Smallest</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="78"><p>Number 1</p></td>
      <td width="106"><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>Number 2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td>Number 3</td>
      <td><label for="txt_num3"></label>
      <input type="text" name="txt_num3" id="txt_num3" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_result" id="btn_result" value="Result" />
      </div></td>
    </tr>
    <tr>
      <td>Smallest</td>
      <td><?php echo $Smallest; ?>&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>
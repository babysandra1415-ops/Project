<?php 
  		$ans='';
		if(isset($_POST['btn_add']))
		{
			$number1=$_POST['num_num1'];
		 	$number2=$_POST['num_num2'];
			$ans=$number1+$number2;
		}
		if(isset($_POST['btn_sub']))
		{
			$number1=$_POST['num_num1'];
		 	$number2=$_POST['num_num2'];
		 	$ans=$number1-$number2;
		}
		if(isset($_POST['btn_div']))
		{
			$number1=$_POST['num_num1'];
		 	$number2=$_POST['num_num2'];
		 	$ans=$number1/$number2;
		}
		if(isset($_POST['btn_mul']))
		{
			$number1=$_POST['num_num1'];
		    $number2=$_POST['num_num2'];
		 	$ans=$number1*$number2;
		}
		
		?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Calculator</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="96">NUMBER 1</td>
      <td width="88"><label for="num_num1"></label>
      <input type="number" name="num_num1" id="num_num1" /></td>
    </tr>
    <tr>
      <td>NUMBER 2</td>
      <td><label for="num_num2"></label>
      <input type="number" name="num_num2" id="num_num2" /></td>
    </tr>
    <tr>
      <td colspan='2'><div align="center">
        <input type="submit" name="btn_add" id="+" value="+" />
        &nbsp;   &nbsp;      
        <input type="submit" name="btn_sub" id="btn_sub" value="-" />  &nbsp;  &nbsp;
        <input type="submit" name="btn_div" id="btn_div" value="/" />  &nbsp;  &nbsp;
        <input type="submit" name="btn_mul" id="btn_mul" value="*" />  
      </div></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>RESULT</td>
      <td><label for="num_ans"></label>
        <?php echo $ans?></td>
    </tr>
  </table>
</form>
</body>
</html>
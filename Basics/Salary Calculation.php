<?php 
$Name="";
$FirstName='';
$LastName='';
$Gender='';
$MaritalStatus='';
$Department='';
$BasicSalary='';
$TA='';
$DA='';
$HRA='';
$LIC='';
$PF='';
$Deduction='';
$Net='';
   if(isset($_POST['btn_submit']))
   {
	$FirstName=$_POST['txt_firstname'];
	$LastName=$_POST['txt_lastname'];
	$Gender=$_POST['rd_gender'];
    $MaritalStatus=$_POST['rd_marital'];
	$Department=$_POST['drop_department'];
	$BasicSalary=$_POST['txt_basicsalary'];
	
	if($Gender == "Male" &&  $MaritalStatus == "Single")
	{
		$Name = 'Mr.' . $FirstName . ' ' . $LastName;
		
	}
else if($Gender == "Male" &&  $MaritalStatus == "Married")
   {
	  $Name = 'Mr.' . $FirstName . ' ' . $LastName;
		
	}
else if($Gender == "Female" &&  $MaritalStatus == "Single")
    { 
	 $Name = 'Ms.' . $FirstName . ' ' . $LastName;
	}
   else
   { $Name = 'Mrs.' . $FirstName . ' ' . $LastName;
   }
   
   
	   if ($BasicSalary>=10000)
   {
   $TA=($BasicSalary/100)*40;
   $DA=($BasicSalary/100)*35;
   $HRA=($BasicSalary/100)*30;
   $LIC=($BasicSalary/100)*25;
   $PF=($BasicSalary/100)*20;
   }
	   
 if($BasicSalary>=5000 && $BasicSalary<10000)
{
	$TA=($BasicSalary/100)*35;
   $DA=($BasicSalary/100)*30;
   $HRA=($BasicSalary/100)*25;
 
   $PF=($BasicSalary/100)*15;
	
	}
   
   
	   $Deduction=$LIC+$PF;
	   $Net=$BasicSalary+$DA+$TA+$HRA-($Deduction);}
	?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Salary calculation</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="94">First Name</td>
      <td width="90"><label for="txt_firstname"></label>
      <input type="text" name="txt_firstname" id="txt_firstname" /></td>
    </tr>
    <tr>
      <td>Last Name</td>
      <td><label for="txt_lastname"></label>
      <input type="text" name="txt_lastname" id="txt_lastname" /></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><input type="radio" name="rd_gender" id="rd_male" value="Male" />
      <label for="btn_male">Male 
        <input type="radio" name="rd_gender" id="rd_female" value="Female" />
      Female</label></td>
    </tr>
    <tr>
      <td>Marital Status</td>
      <td><input type="radio" name="rd_marital" id="rd_marital" value="Single" />
      <label for="btn_single">Single
        <input type="radio" name="rd_marital" id="rd_marital" value="Married" /> 
      <label for="btn_married">Married </label></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><label for="drop_department"></label>
        <select name="drop_department" id="drop_department">
          <option value="">SELECT</option>
          <option value="Computer Science">Computer Science</option>
          <option value="English">English</option>
          <option value="Commerce">Commerce</option>
      </select></td>
    </tr>
    <tr>
      <td>Basic Salary</td>
      <td><label for="txt_basicsalary"></label>
      <input type="text" name="txt_basicsalary" id="txt_basicsalary" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="SUBMIT" />&nbsp;
        <input type="submit" name="btn_cancel" id="btn_cancel" value="CANCEL" />
      </div></td>
    </tr>
  </table>
  <table width="301" border="1">
    <tr>
      <td width="95">Name</td>
      <td><?php echo $Name ?></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><?php echo $Gender; ?></td>
    </tr>
    <tr>
      <td>Marital Status</td>
      <td><?php echo $MaritalStatus; ?></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><?php echo $Department; ?></td>
    </tr>
    <tr>
      <td>Basic Salary</td>
      <td><?php echo $BasicSalary; ?></td>
    </tr>
    <tr>
      <td>TA</td>
      <td><?php echo $TA; ?></td>
    </tr>
    <tr>
      <td>DA</td>
      <td><?php echo $DA; ?></td>
    </tr>
    <tr>
      <td>HRA</td>
      <td><?php echo $HRA; ?></td>
    </tr>
    <tr>
      <td>LIC</td>
      <td><?php echo $LIC; ?></td>
    </tr>
    <tr>
      <td>PF</td>
      <td><?php echo $PF; ?></td>
    </tr>
    <tr>
      <td>Deduction</td>
      <td><?php echo $Deduction; ?></td>
    </tr>
    <tr>
      <td>NET</td>
      <td><?php echo $Net; ?></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>
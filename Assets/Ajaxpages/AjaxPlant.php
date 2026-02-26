 <option value="SELECT">SELECT</option>
        <?php 
		include("../Connection/Connection.php");
		$selQry="select * from tbl_information where plant_id='".$_GET['cid']."'";
		$row=$Con->query($selQry);
		while($data=$row->fetch_assoc())
			{
		?>
        <option value="<?php echo $data['information_id']?>"><?php echo $data['information_details']?></option>
         <?php } ?>
      </select>
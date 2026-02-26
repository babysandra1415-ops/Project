<?php
include("../Connection/Connection.php");

$name = isset($_GET['name']) ? $_GET['name'] : "";

$selQry = "SELECT i.*, p.plant_name, u.user_name
           FROM tbl_information i
           INNER JOIN tbl_plant p ON p.plant_id = i.plant_id
           LEFT JOIN tbl_user u ON u.user_id = i.user_id
           WHERE (i.information_status = 3 OR i.information_status = 1)";

if ($name != "") {
    $selQry .= " AND p.plant_name LIKE '%".$name."%'";
}

$selQry .= " ORDER BY i.information_date DESC";

$result = $Con->query($selQry);

while($data=$result->fetch_assoc()) { ?>
  <div class="card">
    <img src="../Assets/Files/Blogphoto/<?php echo $data['information_photo'];?>" alt="Plant Photo" />
    <div class="card-content">
      <h3><?php echo $data['plant_name']; ?></h3>
      <p><strong>User:</strong> <?php echo !empty($data['user_name']) ? $data['user_name'] : 'Oasis'; ?></p>
      <p class="info"><strong>Info:</strong> <?php echo $data['information_details'];?></p>
    </div>
  </div>
<?php } ?>

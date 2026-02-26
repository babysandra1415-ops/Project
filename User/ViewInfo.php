<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
include("Head.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>ViewInfo</title>
<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #fff;
    margin: 0;
    padding: 0px;
  }

  a.add-btn {
    display: inline-block;
    margin: 20px auto;
    padding: 12px 20px;
    background: #4CAF50;
    color: white;
    font-weight: bold;
    text-decoration: none;
    border-radius: 8px;
    transition: background 0.3s ease;
  }
  a.add-btn:hover {
    background: #388e3c;
  }

  .card-container {
    max-width: 900px;
    margin: 20px auto;
    display: flex;
    flex-direction: column;
    gap: 30px;
  }

  .card {
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0px 6px 14px rgba(0,0,0,0.1);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0px 10px 20px rgba(0,0,0,0.15);
  }

  .card img {
    width: 100%;
    height: 450px;     /* Bigger image */
    object-fit: cover;
    display: block;
    background: #eaeaea;
  }

  .card-content {
    padding: 20px;
  }

  .card h3 {
    margin: 0 0 10px;
    font-size: 24px;
    color: #2e7d32;
  }

  .card p {
    margin: 6px 0;
    color: #333;
    font-size: 16px;
    line-height: 1.5;
  }

  .card strong {
    color: #000;
  }

  /* --- Scrollable info text --- */
  .card .info {
    max-height: 150px;
    overflow-y: auto;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fafafa;
    margin-top: 10px;
  }

  /* Search box */
  .search-box {
    text-align: center;
    margin-bottom: 30px;
  }
  .search-box input {
    padding: 10px;
    width: 700px;
    border-radius: 8px;
    border: 1px solid #ccc;
  }
</style>
</head>

<body>
  <div style="text-align:center;">
    <a href="UInformation.php" class="add-btn">➕ ShareYourMind</a>
  </div>

  <!-- 🔍 Search -->
  <div class="search-box">
    <input type="text" id="txt_search" placeholder=" Search by Plant Name" onkeyup="getBlogs()" />
  </div>

  <form action="" method="post">
    <div class="card-container" id="blogResult">
      <?php
        $selQry="SELECT i.*, p.plant_name, u.user_name
FROM tbl_information i
INNER JOIN tbl_plant p ON p.plant_id = i.plant_id
LEFT JOIN tbl_user u ON u.user_id = i.user_id
WHERE i.information_status = 3   -- admin info
   OR i.information_status = 1   -- approved user info
ORDER BY i.information_date DESC;";
        $result=$Con->query($selQry);
        while($data=$result->fetch_assoc())
        { ?>
          <div class="card">
            <img src="../Assets/Files/Blogphoto/<?php echo $data['information_photo'];?>" alt="Plant Photo" />
            <div class="card-content">
              <h3><?php echo $data['plant_name']; ?></h3>
              <p><strong>User:</strong> <?php echo !empty($data['user_name']) ? $data['user_name'] : 'Oasis'; ?></p>
              <p class="info"><strong>Info:</strong> <?php echo $data['information_details'];?></p>
            </div>
          </div>
      <?php } ?>
    </div>
  </form>

  <!-- jQuery + AJAX -->
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getBlogs() {
      var name = document.getElementById("txt_search").value;
      $.ajax({
        url: "../Assets/Ajaxpages/AjaxSearchBlog.php?name=" + name,
        success: function(result) {
          $("#blogResult").html(result);
        }
      });
    }
  </script>
</body>
</html>

<?php include("Foot.php");?>

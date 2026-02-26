<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
include("Head.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Products</title>
 <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #fff;
    margin: 0;
    padding: 0;
  }
  h1 {
        text-align: center;
        margin-top: 100px; /* below navbar */
        font-size: 38px;
        color: #2e7d32;
    }
  a.cart-btn {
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
  a.cart-btn:hover {
    background: #388e3c;
  }

  .filter-box {
    max-width: 1000px;
    margin: 20px auto 40px auto;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    background: #fafafa;
  }
  .filter-box table td {
    padding: 8px 10px;
    font-weight: bold;
  }
  .filter-box select, .filter-box input {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 200px;
  }

  .card-container {
    max-width: 1200px;
    margin: 20px auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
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
    height: 250px;
    object-fit: cover;
    display: block;
    background: #eaeaea;
  }

  .card-content {
    padding: 18px;
  }

  .card h3 {
    margin: 0 0 10px;
    font-size: 22px;
    color: #2e7d32;
  }

  .card p {
    margin: 6px 0;
    color: #333;
    font-size: 15px;
  }

  .price {
    font-size: 18px;
    font-weight: bold;
    color: #000;
  }

  .action-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 14px;
    background: #4CAF50;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background 0.3s ease;
  }
  .action-btn:hover {
    background: #388e3c;
  }

  .out-stock {
    color: red;
    font-weight: bold;
  }

  .rating {
    margin: 8px 0;
    font-size: 18px;
    color: #fbc02d;
  }
</style>

  </head>

<body>
<div style="text-align:center;">
    <a href="Mycart.php" class="cart-btn">🛒 My Cart</a>
  </div>
 <div class="filter-box">
    <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
      <table align="center">
        <tr>
          <td>Category</td>
          <td>
            <select name="sel_category" id="sel_category" onChange="getsubcategory(this.value)">
              <option value="">SELECT</option>
              <?php
              $selQry="select * from tbl_category";
              $row=$Con->query($selQry);
              while($data=$row->fetch_assoc()) { ?>
                <option value="<?php echo $data['category_id']?>"><?php echo $data['category_name']?></option>
              <?php } ?>
            </select>
          </td>
          <td>Subcategory</td>
          <td>
            <select name="sel_subcategory" id="sel_subcategory" onChange="getproduct()">
              <option value="">SELECT</option>
            </select>
          </td>
          <td>Product Name</td>
          <td>
            <input type="text" name="txt_name" id="txt_name" onkeyup="getproduct()">
          </td>
        </tr>
      </table>
    </form>
  </div>
<h1 align="center">View Products</h1>
<div class="card-container" id="result">
    <?php
    $i=0;
    $selQry="select * from tbl_product p inner join tbl_subcategory s on p.subcategory_id=s.subcategory_id inner join tbl_category c on c.category_id=s.category_id"; 
    $result=$Con->query($selQry);
    while($data=$result->fetch_assoc()) {
      $i++;
      $selstock = "SELECT sum(stock_quantity) as stock FROM tbl_stock WHERE product_id='" . $data["product_id"] . "'";
      $selstock1 = "SELECT sum(cart_quantity) as cart_qty FROM tbl_cart WHERE product_id='" . $data["product_id"] . "' AND cart_status > 0";
      $stockRes = $Con->query($selstock)->fetch_assoc();
      $cartRes = $Con->query($selstock1)->fetch_assoc();

      $totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
      $totalCart = $cartRes['cart_qty'] ? $cartRes['cart_qty'] : 0;
      $remaining = $totalStock - $totalCart;
    ?>
      <div class="card">
        <img src="../Assets/Files/Seller/Product/<?php echo $data['product_photo'];?>" alt="Product" />
        <div class="card-content">
          <h3><?php echo $data['product_name'];?></h3>
          <p><strong>Category:</strong> <?php echo $data['category_name'];?></p>
          <p><strong>Subcategory:</strong> <?php echo $data['subcategory_name'];?></p>
          <p class="price">₹<?php echo $data['product_price'];?></p>
          <p><?php echo $data['product_details'];?></p>
          <div class="rating">
              <?php
              $average_rating = 0;
              $total_review = 0;
              $five_star_review = 0;
              $four_star_review = 0;
              $three_star_review = 0;
              $two_star_review = 0;
              $one_star_review = 0;
              $total_user_rating = 0;
               $query = "SELECT * FROM tbl_rating where product_id = '".$data["product_id"]."' ORDER BY rating_id DESC";
              $ratingresult = $Con->query($query);
              while($row = $ratingresult->fetch_assoc()) {
                if($row["rating_data"] == '5') { $five_star_review++; }
                if($row["rating_data"] == '4') { $four_star_review++; }
                if($row["rating_data"] == '3') { $three_star_review++; }
                if($row["rating_data"] == '2') { $two_star_review++; }
                if($row["rating_data"] == '1') { $one_star_review++; }
                $total_review++;
                $total_user_rating = $total_user_rating + $row["rating_data"];
              }
              if($total_review == 0 || $total_user_rating == 0) {
                $average_rating = 0;
              } else {
                $average_rating = $total_user_rating / $total_review;
              }
              ?>
              <p align="center" style="color:#F96;font-size:20px">
                <?php
                if($average_rating == 5 || $average_rating == 4.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                <?php
                } elseif($average_rating == 4 || $average_rating == 3.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 3 || $average_rating == 2.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 2 || $average_rating == 1.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 1) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } else {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                }
                ?>
              </p>
            </td>
    <td><?php echo $data['product_price'];?></td>
    <td><?php echo $data['product_details'];?></td>
              </br>
   <td><a href="Reviewdisplay.php?pid=<?php echo $data['product_id']; ?>" style="color: red;">Reviews</a></td>

              </div>
    <td> <?php if ($remaining > 0) { ?>
          <a href="" onclick="addCart(<?php echo $data['product_id'] ?>)" class="action-btn">Add to Cart</a>
        <?php } else { ?>
          <span style="color:red;">Out of Stock</span>
        <?php } ?>
        </div></div>
    </td>
  </tr>
  <?php
  }?>
</table>

</form>
</div>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
function addCart(id){
    $.ajax({
        url: '../Assets/Ajaxpages/AjaxAddCart.php?id=' + id,
        success: function(response) {
            alert(response);
        }
    });
}

  function getsubcategory(cid) {
    $.ajax({
      url: "../Assets/Ajaxpages/Ajaxsubcategory.php?cid=" + cid,
      success: function (result) {

        $("#sel_subcategory").html(result);
      }
    });
  }

  function getproduct() {
      var did=document.getElementById("sel_subcategory").value
      var name=document.getElementById("txt_name").value
    $.ajax({
      url: "../Assets/Ajaxpages/AjaxSearchProduct.php?did=" + did+"&name=" + name,
      success: function (result) {

        $("#result").html(result);
      }
    });
  }
</script>
<?php include("Foot.php");?>
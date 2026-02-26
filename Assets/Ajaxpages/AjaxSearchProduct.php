<?php
include("../Connection/Connection.php");

$i=0;
  $selQry="select * from tbl_product p inner join tbl_subcategory s on p.subcategory_id=s.subcategory_id inner join tbl_category c on c.category_id=s.category_id where true"; 
  
    if (!empty($_GET['did'])) {
    $selQry .= " AND s.subcategory_id = '" . $_GET['did'] . "'";
    }
    if (!empty($_GET['name'])) {
    $name = $_GET['name'];
    $selQry .= " AND (
                    p.product_name LIKE '%$name%' 
                    OR p.product_details LIKE '%$name%' 
                    OR c.category_name LIKE '%$name%' 
                    OR s.subcategory_name LIKE '%$name%'
                 )";
}

  $result=$Con->query($selQry);
  
    ?>
   <div class="card-container">
<?php
while($data=$result->fetch_assoc())
{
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

      <?php if ($remaining > 0) { ?>
        <a href="#" onclick="AddtoCart(<?php echo $data['product_id'] ?>)" class="action-btn">Add To Cart</a>
      <?php } else { ?>
        <span class="out-stock">Out of Stock</span>
      <?php } ?>
    </div>
  </div>
<?php
}
?>
</div>


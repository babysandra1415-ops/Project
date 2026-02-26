<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
session_start();
include("Head.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>User Reviews</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fff;
        margin: 0;
        padding: 0;
    }

    h2 {
        text-align: center;
        margin-top: 40px;
        color: #2e7d32;
    }

    .review-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .review-card {
        background-color: #ffffff;
        border: 1px solid #c8e6c9;
        border-left: 8px solid #43a047; /* green accent strip */
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 25px 30px;
        margin-bottom: 25px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .review-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .review-header {
        font-weight: 600;
        color: #1b5e20;
        font-size: 20px;
        margin-bottom: 10px;
    }

    .review-content {
        color: #333;
        font-size: 16px;
        line-height: 1.6;
        margin-bottom: 12px;
        white-space: pre-line; /* keeps line breaks */
    }

    .review-date {
        font-size: 14px;
        color: #777;
        text-align: right;
        font-style: italic;
    }

    .no-reviews {
        text-align: center;
        color: #555;
        font-size: 18px;
        margin-top: 50px;
    }
</style>
</head>
<body>
    <h2>User Reviews</h2>

    <div class="review-container">
        <?php 
        $i = 0;
        $Selquery = "select * from tbl_rating r 
             inner join tbl_user u on r.user_id = u.user_id 
             where r.product_id = '".$_GET['pid']."'";

        $result = $Con->query($Selquery);

        if ($result->num_rows > 0) {
            while ($data = $result->fetch_assoc()) { 
                $i++; 
        ?>
        <div class="review-card">
            <div class="review-header">
                <?php echo $i . ". " . htmlspecialchars($data['user_name']); ?>
            </div>
            <div class="review-content">
    <?php
    // Remove anything inside <!-- ... -->
    $cleanText = preg_replace('/<!--.*?-->/', '', $data['rating_content']);
    echo nl2br(htmlspecialchars(trim($cleanText)));
    ?>
</div>

            <div class="review-date">
                <?php echo htmlspecialchars($data['rating_datetime']); ?>
            </div>
        </div>
        <?php 
            }
        } else {
            echo '<div class="no-reviews">No reviews available yet.</div>';
        }
        ?>
    </div>
</body>
</html>
<?php include("Foot.php"); ?>

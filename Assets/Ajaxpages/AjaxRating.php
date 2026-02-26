
<?php
session_start();
//submit_rating.php
include("../Connection/Connection.php");

if(isset($_POST["rating_data"]))
{
	$user_id = $_SESSION["uid"];
	$rating  = $_POST["rating_data"];
	$review  = $_POST["user_review"];
	$product = $_POST["pid"];
	$booking = $_POST["bid"]; // This may not exist in DB

	// Generate a unique identifier to differentiate orders of the same product
	$uniqueKey = $user_id . "_" . $product . "_" . $booking;

	// Use that key only for internal check (no need for table column)
	// e.g. check if user already rated THIS booking
	$check = "SELECT * FROM tbl_rating 
	          WHERE user_id='$user_id' 
	          AND product_id='$product' 
	          AND rating_content LIKE '%".$uniqueKey."%'"; 

	$res = $Con->query($check);

	if($res && $res->num_rows > 0){
		echo "You already rated this order!";
	} else {
		// Append hidden unique marker at the end of content (not visible to user)
		$reviewWithMarker = $review . " <!--".$uniqueKey."-->";

		$ins = "INSERT INTO tbl_rating(user_id,rating_data,rating_content,rating_datetime,product_id)
		        VALUES('$user_id','$rating','$reviewWithMarker',NOW(),'$product')";

		if($Con->query($ins)){
			echo "Your Review & Rating Successfully Submitted";
		} else {
			echo "Your Review & Rating Insertion Failed";
		}
	}
}


if(isset($_POST["action"]))
{
	$average_rating = 0;
	$total_review = 0;
	$five_star_review = 0;
	$four_star_review = 0;
	$three_star_review = 0;
	$two_star_review = 0;
	$one_star_review = 0;
	$total_user_rating = 0;
	$review_content = array();

	$query = "
	SELECT * FROM tbl_rating r inner join tbl_user c on c.user_id=r.user_id where product_id = '".$_POST["pid"]."' ORDER BY rating_id DESC
	";

	$result = $Con->query($query);

	while($row = $result->fetch_assoc())
	{
		$review_content[] = array(
			'user_id'		=>	$row["user_id"],
			'user_name'		=>	$row["user_name"],
			'user_review'	=>	$row["rating_content"],
			'rating'		=>	$row["rating_data"],
			'datetime'		=>	$row["rating_datetime"]
		);

		if($row["rating_data"] == '5')
		{
			$five_star_review++;
		}

		if($row["rating_data"] == '4')
		{
			$four_star_review++;
		}

		if($row["rating_data"] == '3')
		{
			$three_star_review++;
		}

		if($row["rating_data"] == '2')
		{
			$two_star_review++;
		}

		if($row["rating_data"] == '1')
		{
			$one_star_review++;
		}

		$total_review++;

		$total_user_rating = $total_user_rating + $row["rating_data"];

	}

	$average_rating = $total_user_rating / $total_review;

	$output = array(
		'average_rating'	=>	number_format($average_rating, 1),
		'total_review'		=>	$total_review,
		'five_star_review'	=>	$five_star_review,
		'four_star_review'	=>	$four_star_review,
		'three_star_review'	=>	$three_star_review,
		'two_star_review'	=>	$two_star_review,
		'one_star_review'	=>	$one_star_review,
		'review_data'		=>	$review_content
	);

	echo json_encode($output);

}

?>
<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
    header('location: index.php');
    exit;
} else {
    $statement = $pdo->prepare("SELECT * FROM tbl_product WHERE p_id=?");
    $statement->execute([$_REQUEST['id']]);
    $total = $statement->rowCount();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if( $total == 0 ) {
        header('location: index.php');
        exit;
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1><?php echo $result[0]['p_name']; ?></h1>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="nav-tabs-custom">
				<ul class="nav nav-tabs">
					<li role="presentation" class="active">
						<a href="#description" aria-controls="description" role="tab" data-toggle="tab">
							<?php echo LANG_VALUE_61; ?>
						</a>
					</li>
					<li role="presentation">
						<a href="#return_policy" aria-controls="return_policy" role="tab" data-toggle="tab">
							<?php echo LANG_VALUE_62; ?>
						</a>
					</li>
					<li role="presentation">
						<a href="#review" aria-controls="review" role="tab" data-toggle="tab">
							<?php echo LANG_VALUE_63; ?>
						</a>
					</li>
				</ul>

				<div class="tab-content">
					<div role="tabpanel" class="tab-pane active" id="description">
						<p style="margin-top: -10px;">
							<?php echo $result[0]['p_description']; ?>
						</p>
					</div>

					<div role="tabpanel" class="tab-pane" id="return_policy">
						<p style="margin-top: -10px;">
							<?php echo $result[0]['p_return_policy']; ?>
						</p>
					</div>

					<div role="tabpanel" class="tab-pane" id="review" style="margin-top: -30px;">
						<h3>Write a Review</h3>
						<?php
						if(isset($_POST['form_review'])) {
							if(isset($_SESSION['customer'])) {
								$statement = $pdo->prepare("INSERT INTO tbl_rating (p_id, cust_id, comment, rating) VALUES (?,?,?,?,?)");
								$statement->execute([ 
									$result[0]['p_id'], 
									$_SESSION['customer']['cust_id'], 
									$_POST['comment'], 
									$_POST['rating'] 
								]);
								echo '<div class="alert alert-success">Thank you! Your review has been submitted.</div>';
							} else {
								echo '<div class="alert alert-danger">Please login to submit a review.</div>';
							}
						}
						?>
						<form action="" method="post">
							<div class="form-group">
								<label>Rating (1-10)</label>
								<input type="number" name="rating" min="1" max="10" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Comment</label>
								<textarea name="comment" class="form-control" required></textarea>
							</div>
							<input type="submit" class="btn btn-primary" value="Submit" name="form_review">
						</form>

						<hr>

						<h3>Customer Reviews</h3>
						<?php
						$statement = $pdo->prepare("SELECT * FROM tbl_rating WHERE p_id=? ORDER BY rt_id DESC");
						$statement->execute([$result[0]['p_id']]);
						$reviews = $statement->fetchAll(PDO::FETCH_ASSOC);
						if($statement->rowCount() > 0) {
							foreach ($reviews as $row) {
								echo '<div class="panel panel-default">';
								echo '<div class="panel-body">';
								echo '<strong>Rating: </strong>'.$row['rating'].'/10<br>';
								echo '<strong>Comment: </strong>'.$row['comment'];
								echo '</div>';
								echo '</div>';
							}
						} else {
							echo '<p>No reviews yet.</p>';
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php require_once('footer.php'); ?>

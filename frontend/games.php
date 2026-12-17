<?php require_once("auth.php") ?>
<!DOCTYPE HTML>
<html>
<head>
	<title>Game</title>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
</head>
<body>
	<a href="market/market.php">Marketplace</a> | <a href="library/library.php">Library</a> |
	<a href="forum/forum.php">Discussion Forum</a> | <a href="profile.php">My Profile</a>
	<h1></h1>
	<img src="" alt="cover" id="gameImg">
	<p id="gameDev">Developer: </p>
	<p id="gamePub">Publisher: </p>
	<p id="gameReleased">Released: </p> 
	<p id="gameRating">Metacritic: </p> <br> <br>
	<p id="gameAvg">Community rating: loading...</p>
	<h2>Prices</h2>
	<table border="1" id="pricesTable">
		<tr>
			<th>Store</th>
			<th>Sale</th>
			<th>Normal</th>
			<th></th>
		</tr>
	</table>

	<h2>Add To Your Library</h2>
	<form method="post" id="library_add">
		<select name="status" id=status>
			<option value="backlog">Plan on playing</option>
			<option value="playing">Playing</option>
			<option value="completed">Completed</option>
			<option value="dropped">Removed</option>
		</select>
		<button id="addGame">Add</button>
	</form>

	<h2>Watch Price</h2>
	<form method="post" id="price_watch">
		<input type="number" id="targetPrice" name="target_price"  step="0.01" placeholder="Target Price">
		<input type="submit" value="Watch">
	</form>

	<br>
	<h2>Reviews</h2>
	<button id="showReviews">Show Reviews</button>
	<div id="reviewList"></div>
	<form method="post" id="review">
		<select name="rating" id="rating">
			<option value=5>5</option><option value=4>4</option><option value=3>3</option><option value=2>2</option><option value=1>1</option>
		</select> <br>
		<textarea name="body" id="body" placeholder="Your review"></textarea> <br>
		<button id="submit_review">Submit Review</button>
	</form> <br>
	<button id="showReviews", value="Show Reviews"></button>
	<table id="reviews"></table>

    <div id="footer"></div>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
	<script src="gamePage.js" defer></script>
</body>	
</html>


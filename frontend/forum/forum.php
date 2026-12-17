<?php //require_once("../auth.php") ?>
<!DOCTYPE HTML>
<html>

<!-- <style>
td{
border: 2px solid black;
text-align:center;
}
table{
border-collapse:collapse;
margin-right:auto;
width:25%;
}
</style> -->

<head>
	<title>Discussion Forum</title>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
	<div id="banner"></div>
	<h1>Deal Digest Discussion Forum</h1>
	<!-- <ul> basically the threads from forum_threads table in db will be here (will be linked to thread.html I hope) </ul>--> 
	<h2>New Thread</h2>
	<form method="post" id="createThread">
		<input type="text" name="title" id="title" placeholder="Title">
		<select name="game_id" id="game_id">
			<option value=0>General</option>
			<!-- other options later I think-->
		</select> <br>
		<textarea name="body" id="body" placeholder="Message"></textarea> <br> <br>
		<input type="submit" value="Post">
	</form>
	<!--Im guessing we're going to display existing threads? -->
	<table id="Threads">
		<tbody>
			<tr>Current Threads</tr>
		</tbody>
	</table>

	<div id="footer"> </div>

	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
	<script src="../loadBanner.js"></script>
	<script src="forumHome.js" defer></script>
</body>
</html>

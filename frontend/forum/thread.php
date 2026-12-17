<?php //require_once("../auth.php") ?>
<!DOCTYPE HTML>
<html>
	<head>
		<title>Forum Threads</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

		<!--<style>
		td{
		border: 2px solid black;
		}
		table{
		border-collapse:collapse;
		margin-left:auto;
		margin-right:auto;
		width:50%;
		}
		</style> -->
	</head>
	<body>
		<div id="banner"></div>
		<a href="forum.php">Back to Forums</a>
		<!--posts from forum_posts will be within h1 element-->
		<h3>Reply?</h3>
		<form method="post" id="reply">
			<textarea name="body" id="body" placeholder="Message"></textarea> <br>
			<input type="submit" value="reply">
		</form> <br> <br>
		<table id="all_posts">
			<tbody>
				<tr id="Heading">
					<td><h1>User</h1></td>
					<td><h1>Post</h1></td>
				</tr>
			</tbody>
		</table>
		
        <div id="footer"></div>

		<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
		<script src="viewThreads.js"></script>
		<script src="../loadBanner.js"></script>
	</body>
</html>


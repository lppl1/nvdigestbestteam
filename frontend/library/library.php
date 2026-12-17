<?php //require_once("../auth.php") ?>
<!DOCTYPE HTML>
<html>
	<head>
		<title>Game Library</title>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	</head>
	<body>
		<div id="banner"></div>

		<h1>My Game Library</h1>
		<p id="libraryMsg"></p>
		<table border="1" id="libraryTable">
			<thead>
				<tr>
					<th>Cover</th>
					<th>Game</th>
					<th>Status</th>
					<th></th>
				</tr>
			</thead>
			<tbody></tbody>
		</table>

		<h2>Recommended for You</h2>
		<!--any recommended games-->

		<div id="footer"></div>

		<script src="libraryData.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
		<script src=../loadBanner.js></script>
	</body>
</html>

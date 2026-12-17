<!DOCTYPE HTML>
<head>
<!--
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<style>
/*a{
line-height:.5;
}

@media (min-width:1px){
	.banner{
	font-size:15px;
	}
	button {
padding: 5px 5px;
	font-size:15px;
}
	
}
@media (min-width:780px){
	.banner{
	font-size:20px;
	}
	button {
padding: 5px 10px;
	font-size:20px;
}
	
}

.navbar{
position: fixed;

}
.banner{
color:#696969;	
position: static;
width: 25%;
}
*/
</style>
 <meta name="viewport" content="width=device-width, initial-scale=1.0"> --> 
</head>

<body>

<?php require_once("nvdigestmq/rabbitMQLib.inc");
$request["type"]="get_pfp";
$request["session_key"] = $_COOKIE["session_key"] ?? "";

$client = new rabbitMQClient("nvdigestmq/nvRabbitMQ.ini", "nvdServer");
$pfp_nurl = $client->send_request($request);

$pfp_url=json_encode($pfp_nurl['pfp']);
if($pfp_url == NULL)
{
	$pfp_url="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.spriters-resource.com%2Fmedia%2Fassets%2F490%2F509772.png%3Fupdated%3D1768327639&f=1&nofb=1&ipt=98ab043a4256ceff6b1e12a38829ceadc0380a75cf9079fda426bb467efabeab&ipo=images";

?>
<nav class="navbar navbar-expand-lg navbar-dark flex-md-row bd-navbar p-2 bg-dark text-white">
<div class="container-fluid">
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
<!--	<form method="POST" action="../logout.php">-->
</button>
<div class="collapse navbar-collapse" id="navbarSupportedContent">
<ul class="navbar-nav me-auto mb-2 mb-lg-0">
	<li class="nav-item">
<a class="navbar-brand" href="../profile.php"><img src=<?php echo $pfp_url ?> alt="Logo" width="30" height="24" class="d-inline-block align-text-top" id="pfp"> Profile</a>
	<li class="nav-item">
<a class="nav-link active" aria-current="page" href="../market/market.php" class="banner w-25">Marketplace</a>
	</li>
	</li class="nav-item">
<a class="nav-link active" aria-current="page" href="../library/library.php" class="banner">My Library</a> 
	</li>
	<li class="nav-item">
<a class="nav-link active" aria-current="page" href="../forum/forum.php" class="banner">Discussion Forum</a>
	</li>
<!--	<li class="nav-item">  
<a class="nav-link active" aria-current="page" href="../profile.php" class="banner">My Profile</a>
	</li> -->
	<li class="nav-item">
<form method="POST" action="../logout.php">  
<button class="btn btn-outline-secondary me-2" id="logout" value="Log Out" type="submit">Log Out</button>
</form>
	</li>
<br>
<br>
<br>
</div>
</div>
</nav>


<script>
const button= document.getElementById("logout").onclick;

window.onload=function loadPFP(){
var pfp="<?php echo "$pfp_url" ?>";
console.log(pfp);
alert(pfp);

document.getElementById("pfp").src=pfp;
}
</script>
<!--
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script> -->
</body>

<!DOCTYPE HTML>
<head>


</head>

<body>
<h1>Settings</h1>
<form id="account_config" action="searchData.php" method="POST">
<input type="hidden" name="type" value="account_config"></input>
Change Username: <input name="username">
<br>
<br>
Change Password: <input name="new_pass" type="password">
<br>
Type in old password to confirm:  <input name="old_pass" type="password">
<br>
<br>	
Link new Profile Picture:
<br>
<input id="pfp" name="pfp">
<button type="button" onclick="updatePhoto()">Preview Pfp:</button>
<br>
<br>
<img id="new_Pfp" style="width:80px; height:80px;" src="https://global.discourse-cdn.com/freecodecamp/original/3X/1/0/10f151662a62f5411acce53beebbdb54aa160591.png"></img>
<br>
<br>
<button type="submit">Submit Changes</button>
</form>

<script>
function updatePhoto(){
pfp=document.getElementById("new_Pfp").value;

document.getElementById("new_Pfp").src=pfp;
}

</script>

</body>

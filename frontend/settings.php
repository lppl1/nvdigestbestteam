<!DOCTYPE HTML>
<head>


</head>

<body>
<h1>Settings</h1>
<form id="username_config" action="searchData.php" method="POST">
<input type="hidden" name="type" value="change_username"></input>
Change Username: <input name="new_name"> <button type="submit">Change Username</button>
</form>

<br>
<br>
<form id="password_config" action="searchData.php" method="POST">
<input type="hidden" name="type" value="change_pass">
<br>
Change Password: <input name="new_pass" type="password"><button type="submit">Change password</button>
<br>
<br>
Type in old password to confirm:  <input name="old_pass" type="password">
</form>
<br>
<br>	
<form id="pfp_config" action="searchData.php" method="POST">
<input type="hidden" name="type" value="update_pfp">
Link new Profile Picture:
<br>
<input id="pfp" name="pfp">
<button type="button" onclick="updatePhoto()">Preview Pfp:</button>
<br>
<br>
<img id="new_Pfp" style="width:80px; height:80px;" src="https://global.discourse-cdn.com/freecodecamp/original/3X/1/0/10f151662a62f5411acce53beebbdb54aa160591.png"></img>
<br>
<br>
<button type="submit">Submit Image</button>
</form>

<script>
function updatePhoto(){
pfp=document.getElementById("pfp").value;

document.getElementById("new_Pfp").src=pfp;
}

</script>

</body>

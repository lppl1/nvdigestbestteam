fetch("../banner.php")
.then(response =>response.text())
.then(data => {
document.getElementById("banner").innerHTML= data;
});

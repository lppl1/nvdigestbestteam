
//For login and registration
$("#info").on("submit",function(e)
{
e.preventDefault();
var loginData=$(this).serialize();

//Send form data without page reload
$.ajax({
	url:"login.php", 
	type:"POST", 
	data: loginData, 
	dataType:"json",
	success: function(data,status,jqXHR) 
	{
    //console.log("Data received:",data);
    testCredentials(data);

	
	},
	error: function(jqXHR,textStatus,error){
	console.log("ERROR: ",error);
	console.log("ERROR: ",textStatus);
	console.log("ERROR: ",jqXHR);
	}


});


});

//For verification

$("#verify_mfa").on("submit",function(e)
{
e.preventDefault();
var loginData=$(this).serialize();
loginData+="&username="+encodeURIComponent($("#username").val())
//Send form data without page reload
$.ajax({
        url:"login.php", 
        type:"POST", 
        data: loginData, 
        dataType:"json",
        success: function(data,status,jqXHR) 
        {
    console.log("Data received:",data);
	testCredentials(data);
	loadHome(data.validate);
        },
        error: function(jqXHR,textStatus,error){
        console.log("ERROR: ",error);
        console.log("ERROR: ",textStatus);
        console.log("ERROR: ",jqXHR);
        }


});


});


//POPUP RELATED

$("#closeError").on("click",function()
	{
	showErrorPopup();
	}

);

$("#closeMfa").on("click",function()
        {
        showMfaPopup();
        }

);

//Show warning
function showErrorPopup()
{
$(".popup-error").toggle();


}

//Show Mfa
function showMfaPopup()
{
$(".popup-mfa").toggle();


}


//END OF POPUPS

//Success
function testCredentials(data){
	
	if(data.type=="register")
	{
	if(data.validate==true){
	
	window.location.replace("login.html");

	}
	else if(data.validate==false){
	showErrorPopup();
	}
	
	}
	
	if(data.type=="login")
	{
		if(data.validate!=false){
		showMfaPopup();
	
	
	}
	else if(data.validate==false){
	showErrorPopup();
	}
	
	}

	if(data.type=="mfa"){
		if(data.validate==true){

	        	loadHome(data.validate);

        	}
       	 	else if(data.validate==false){
        		alert("Incorrect. Try again.");
       		}

	}
}



function loadHome(token){
	document.cookie = "session_key="+token;
	window.location.replace("home.php");
	


}

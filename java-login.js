 function login() {
  var username = document.getElementById("username").value;
  var password = document.getElementById("password").value;
  
  
  if (username == "taha00" && password == "tahataha") {
    alert("Login successful!");
  } else {
    alert("Incorrect username or password. Please try again.");
  }
}
//animation
$('.message a').click(function(){
  $('form').animate({height: "toggle", opacity: "toggle"}, "slow");
});

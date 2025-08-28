function login() {
  var username = document.getElementById("username").value;
  var password = document.getElementById("password").value;
  
  // Add your login authentication code here
  // For example, you can use if-else statements or switch-case statements
  if (username == "exampleuser" && password == "examplepassword") {
    alert("Login successful!");
  } else {
    alert("Incorrect username or password. Please try again.");
  }
}

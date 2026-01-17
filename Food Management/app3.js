document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var message = document.getElementById('message').value;
  
    var data = {
      name: name,
      email: email,
      message: message
    };
  
    // Simulate sending data to server
    setTimeout(function() {
      document.getElementById('response').innerHTML = "<p>Thank you for your message, " + name + "!</p>";
      document.getElementById('contact-form').reset();
    }, 1000);
  });
  
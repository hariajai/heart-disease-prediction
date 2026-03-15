// Function to validate the signup form
function validateSignupForm() {
    
    var username = document.getElementById('username').value;
    var email = document.getElementById('email').value;
    var pass = document.getElementById('pass').value;
    var confirmpassword = document.getElementById('confirmpassword').value;
    

    // Check if fields are empty
    if (username === '' || email === '' || pass === '' || confirmpassword === '') {
        alert('All fields are required.');
        return false;
    }

    // Check if passwords match
    if (pass !== confirmpassword) {
        alert('Passwords do not match.');
        return false;
    }

    return true;
}


function validateLoginForm() {
    var email = document.getElementById('email').value;
    var password = document.getElementById('password').value;
  
    if (email === '' || password === '') {
      alert('Please fill in all fields');
      return false;
    } else {
      login();
      return false; // Prevent form submission
    }
  }
  
  function login() {
    var formData = $('#loginForm').serialize();
  
    $.ajax({
      type: 'POST',
      url: 'login.php',
      data: formData,
      dataType: 'json', // Expect JSON response
      success: function(response) {
        if (response.status === 'success') {
          // Show success alert
          alert(response.message);
          // Redirect to homepage.html
          window.location.href = 'homepage.html';
        } else {
          // Show error alert
          alert(response.message);
        }
      },
      error: function(xhr, status, error) {
        // Handle AJAX error
        alert('Error: ' + error);
      }
    });
  }
  
  document.getElementById("login").addEventListener("change", function() {
    document.getElementById("login-link").click();
  });
  
  document.getElementById("signup").addEventListener("change", function() {
    document.getElementById("signup-link").click();
  });

  function resetForm(formId) {
    document.getElementById(formId).reset();
  }
  
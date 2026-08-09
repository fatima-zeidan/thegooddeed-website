//alert for forms
function handleSubmit(event) {
  event.preventDefault(); 
  alert("The form has been sent successfully!\nThank you for visiting us");
  document.getElementById('feedbackForm').reset();
  return false;
}

//menu button

    const navBtn=document.querySelector('.menu-btn')
    const navList=document.querySelector('.nav-list')

    navBtn.addEventListener('click', function (){
      navList.classList.toggle("active");
    })
    
//preloader
var loader = document.getElementById("preloader");

window.addEventListener("load", function(){
  loader.style.display="none";
})

//color thumbsup
function toggleThumbsUp() {
  const thumbsUpIcon = document.getElementById('thumbsUpIcon');
  thumbsUpIcon.classList.toggle('active');

}

//remember me js

const loginForm = document.getElementById('login-form');
if (loginForm) {
  loginForm.addEventListener('submit', function(event) {
    event.preventDefault();

    const rememberMeCheckbox = document.getElementById('remember-me');
    if (!rememberMeCheckbox) {
      this.submit();
      return;
    }

    const email = document.getElementById('txtEmail').value;
    const password = document.getElementById('txtPassword').value;
    const rememberMe = rememberMeCheckbox.checked;

    if (rememberMe) {
        localStorage.setItem('email', email);
        localStorage.setItem('password', password);
    } else {
        localStorage.removeItem('email');
        localStorage.removeItem('password');
    }

    this.submit();
  });

  window.addEventListener('load', function() {
    const rememberMeCheckbox = document.getElementById('remember-me');
    if (!rememberMeCheckbox) return;

    const storedUsername = localStorage.getItem('email');
    const storedPassword = localStorage.getItem('password');

    if (storedUsername) {
        document.getElementById('txtEmail').value = storedUsername;
        document.getElementById('txtPassword').value = storedPassword;
        rememberMeCheckbox.checked = true;
    }
  });
}


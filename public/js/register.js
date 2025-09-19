const container = document.querySelector(".container"),
  pwShowHide = document.querySelectorAll(".showHidePw"),
  pwFields = document.querySelectorAll(".password"),
  signUp = document.querySelector(".signup-link"),
  login = document.querySelector(".login-link");
// js code to show/hide password and change icon
pwShowHide.forEach((eyeIcon) => {
  eyeIcon.addEventListener("click", () => {
    pwFields.forEach((pwField) => {
      if (pwField.type === "password") {
        pwField.type = "text";
        pwShowHide.forEach((icon) => {
          icon.classList.replace("uil-eye-slash", "uil-eye");
        });
      } else {
        pwField.type = "password";
        pwShowHide.forEach((icon) => {
          icon.classList.replace("uil-eye", "uil-eye-slash");
        });
      }
    });
  });
});
// js code to appear signup and login form
signUp.addEventListener("click", (e) => {
  e.preventDefault();
  container.classList.add("active");
});
login.addEventListener("click", (e) => {
  e.preventDefault();
  container.classList.remove("active");
});

//error register

document.querySelectorAll('.input-field input').forEach(input => {
    if (input.classList.contains('error')) {
        input.classList.add('error');
    }
});
// Fixed register.js

// document.addEventListener("DOMContentLoaded", function () {
//     const container = document.querySelector(".container");
//     const pwShowHide = document.querySelectorAll(".showHidePw");
//     const pwFields = document.querySelectorAll(".password");
//     const signUp = document.querySelector(".signup-link");
//     const login = document.querySelector(".login-link");

//     if (!container || !signUp || !login) {
//         console.error("Some elements are missing in the DOM.");
//         return;
//     }

//     // Toggle password visibility
//     pwShowHide.forEach((eyeIcon) => {
//         eyeIcon.addEventListener("click", () => {
//             pwFields.forEach((pwField) => {
//                 pwField.type = pwField.type === "password" ? "text" : "password";
//             });
//         });
//     });

//     // Toggle between login and signup forms
//     signUp?.addEventListener("click", (e) => {
//         e.preventDefault();
//         container.classList.add("active");
//     });

//     login?.addEventListener("click", (e) => {
//         e.preventDefault();
//         container.classList.remove("active");
//     });
// });







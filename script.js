const signup_form = document.querySelector(".form");
const signin_form = document.querySelector(".form-container");
const signin = document.querySelector(".signin_submit");
const signup = document.querySelector(".sign-up-link");
signup_form.classList.add("hide");

signin.addEventListener("click", () => {
  signup_form.classList.add("hide");
  signin_form.classList.remove("hide");
});

signup.addEventListener("click", () => {
  signup_form.classList.remove("hide");
  signin_form.classList.add("hide");
});

window.addEventListener("DOMContentLoaded", () => {
  const loginErrorMsgElem = document.getElementById("loginErrorMsg");
  const registerErrorMsgElem = document.getElementById("registerErrorMsg");

  if (window.errors && window.errors.loginError) {
    loginErrorMsgElem.innerText = window.errors.loginError;
    loginErrorMsgElem.closest(".error").style.display = "flex";
  }
  if (window.errors && window.errors.registerError) {
    registerErrorMsgElem.innerText = window.errors.registerError;
    registerErrorMsgElem.closest(".error").style.display = "flex";
    signup_form.classList.remove("hide");
    signin_form.classList.add("hide");
  }
});




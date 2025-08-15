const switchCtn = document.querySelector("#switch-cnt");
const switchC1 = document.querySelector("#switch-container1");
const switchC2 = document.querySelector("#switch-container2");
const switchCircle = document.querySelectorAll(".switch__circle");
const switchBtn = document.querySelectorAll(".switch-btn");
const aContainer = document.querySelector("#formBox1");
const bContainer = document.querySelector("#formBox2");
const background = document.querySelector(".background");
const accountDiv = document.querySelector(".accountLogSign");
const logInButton = document.querySelector(".logIn");
const signInButton = document.querySelector(".signIn");
const popUpDiv = document.querySelector(".popUp");



function toggleMobileMenu() {
    const menu = document.getElementById("mobileSideMenu");
    menu.classList.toggle("show");
    menu.classList.toggle("hidden");
}

function openPopup(type) {
    if (window.innerWidth < 768) {
        document.getElementById("popupContainer").classList.remove("hidden");
        document.getElementById("popupLogin").style.display = (type === 'login') ? 'block' : 'none';
        document.getElementById("popupSignup").style.display = (type === 'signup') ? 'block' : 'none';
    }
}

function closePopup() {
    document.getElementById("popupContainer").classList.add("hidden");
    document.getElementById("popupLogin").style.display = "none";
    document.getElementById("popupSignup").style.display = "none";
}

// Close when clicking outside popup
document.addEventListener("click", function (e) {
    const container = document.getElementById("popupContainer");
    const loginBox = document.getElementById("popupLogin");
    const signupBox = document.getElementById("popupSignup");
    const signupBox2 = document.querySelector(".btn-primary");
    if (!container.classList.contains("hidden") &&
        !loginBox.contains(e.target) &&
        !signupBox.contains(e.target) &&
        !signupBox2.contains(e.target) &&
        !e.target.closest(".logIn") &&
        !e.target.closest(".signIn")) {
        closePopup();
    }
});

window.addEventListener("load", () => {
    const logOutButton = document.querySelector(".logOut");
    const logInButton = document.querySelector(".logIn");
    const signInButton = document.querySelector(".signIn");
    const signInButton2 = document.querySelector(".btn-primary");
    if (logOutButton) {
        logOutButton.addEventListener("click", logOut);
    }
    if (logInButton && signInButton) {
        logInButton.addEventListener("click", accountLogInAndSignUp);
        signInButton.addEventListener("click", accountLogInAndSignUp);
    }
    if (signInButton2) {
        if (window.innerWidth > 768) {
            signInButton2.addEventListener("click", accountLogInAndSignUp);
        } else {
            signInButton2.addEventListener("click", () => openPopup('signup'));
        }
    }
})

let changeForm = (e) => {

    switchCtn.classList.add("resized");
    setTimeout(function () {
        switchCtn.classList.remove("resized");
    }, 1500)

    switchCtn.classList.toggle("transformRight");
    switchCircle[0].classList.toggle("transformRight");
    switchCircle[1].classList.toggle("transformRight");

    switchC1.classList.toggle("is_hidden");
    switchC2.classList.toggle("is_hidden");
    aContainer.classList.toggle("transformLeft");
    bContainer.classList.toggle("transformLeft");
    bContainer.classList.toggle("set_z200");
}

let accountLogInAndSignUp = (e) => {
    // Open the modal and apply initial styles
    popUpDiv.style.zIndex = "10";
    background.classList.add("open");
    accountDiv.classList.add("open");
    setTimeout(() => accountDiv.classList.add("show"), 100);
    setTimeout(() => background.classList.add("show"), 100);

    // Attach form switch buttons
    for (let i = 0; i < switchBtn.length; i++) {
        switchBtn[i].addEventListener("click", changeForm);
    }

    // Set default form based on which button was clicked
    const clickedBtn = e.currentTarget;

    const isLogIn = clickedBtn.classList.contains("logIn");

    // If user clicked "Log In" but the sign-up form is currently showing
    const isLogInFormVisible = switchCtn.classList.contains("transformRight");

    if (isLogIn && !isLogInFormVisible) {
        changeForm(); // Already on Log In
    } else if (!isLogIn && isLogInFormVisible) {
        changeForm(); // Already on Sign Up
    }
};


let exitAccountLogInAndSignUp = (e) => {
    accountDiv.classList.remove("show")
    background.classList.remove("show");
    setTimeout(() => accountDiv.classList.remove("open"), 500);
    setTimeout(() => background.classList.remove("open"), 500);
    setTimeout(() => popUpDiv.style.zIndex = "-10", 500);
}

function logOut() {
    window.location.href = "logout.php";  // Redirect to logout page
}

background.addEventListener("click", exitAccountLogInAndSignUp);

function toggleProfileMenu() {
    const menu = document.getElementById('profile-menu');
    menu.classList.toggle('hidden');
}

// Fecha o menu se clicares fora
window.addEventListener('click', function (e) {
    const menu = document.getElementById('profile-menu');
    const avatar = document.querySelector('.profile-avatar');
    if (menu && avatar && !menu.contains(e.target) && !avatar.contains(e.target)) {
        menu.classList.add('hidden');
    }
});

document.getElementById("popupContainer").querySelector(".popup-overlay").onclick = closePopup;

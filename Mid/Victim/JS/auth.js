
"use strict";

const loginSection = document.getElementById("login-section");
const registerSection = document.getElementById("register-section");
const forgotSection = document.getElementById("forgot-section");

const showRegisterButton = document.getElementById("show-register");
const showLoginButton = document.getElementById("show-login");
const showForgotButton = document.getElementById("show-forgot");
const backToLoginButton = document.getElementById("back-to-login");

const loginForm = document.getElementById("login-form");
const registerForm = document.getElementById("register-form");
const forgotForm = document.getElementById("forgot-form");

const fullName = document.getElementById("full-name");
const age = document.getElementById("age");
const gender = document.getElementById("gender");
const dateOfBirth = document.getElementById("dob");
const address = document.getElementById("address");
const email = document.getElementById("register-email");
const phone = document.getElementById("register-phone");
const nid = document.getElementById("nid");
const password = document.getElementById("register-password");
const confirmPassword = document.getElementById("confirm-password");

function showSection(section) {
    loginSection.hidden = true;
    registerSection.hidden = true;
    forgotSection.hidden = true;

    section.hidden = false;
}

showRegisterButton.addEventListener("click", function () {
    showSection(registerSection);
});

showLoginButton.addEventListener("click", function () {
    showSection(loginSection);
});

showForgotButton.addEventListener("click", function () {
    showSection(forgotSection);
});

backToLoginButton.addEventListener("click", function () {
    showSection(loginSection);
});

function showError(message, element) {
    alert(message);

    if (element) {
        element.focus();
    }
}

function calculateAge(birthDate) {
    const today = new Date();

    let calculatedAge = today.getFullYear() - birthDate.getFullYear();

    const monthDifference = today.getMonth() - birthDate.getMonth();

    if (
        monthDifference < 0 ||
        (
            monthDifference === 0 &&
            today.getDate() < birthDate.getDate()
        )
    ) {
        calculatedAge--;
    }

    return calculatedAge;
}

function isValidEmail(emailValue) {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return emailPattern.test(emailValue);
}

function isValidPhone(phoneValue) {
    const phonePattern = /^(?:\+880|880|0)1[3-9]\d{8}$/;

    return phonePattern.test(phoneValue);
}

function isValidNID(nidValue) {
    const nidPattern = /^(?:\d{10}|\d{13}|\d{17})$/;

    return nidPattern.test(nidValue);
}

function isStrongPassword(passwordValue) {
    const hasLetter = /[A-Za-z]/.test(passwordValue);
    const hasNumber = /\d/.test(passwordValue);
    const hasMinimumLength = passwordValue.length >= 8;

    return hasLetter && hasNumber && hasMinimumLength;
}

registerForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const nameValue = fullName.value.trim();
    const ageValue = age.value.trim();
    const genderValue = gender.value;
    const dobValue = dateOfBirth.value;
    const addressValue = address.value.trim();
    const emailValue = email.value.trim();
    const phoneValue = phone.value.trim();
    const nidValue = nid.value.trim();
    const passwordValue = password.value;
    const confirmPasswordValue = confirmPassword.value;

    if (nameValue.length < 2) {
        showError(
            "Full Name must contain at least 2 characters.",
            fullName
        );
        return;
    }

    if (!/^[\p{L}\p{M}\s.'-]+$/u.test(nameValue)) {
        showError(
            "Please enter a valid full name.",
            fullName
        );
        return;
    }

    if (
        ageValue === "" ||
        !Number.isInteger(Number(ageValue)) ||
        Number(ageValue) < 1 ||
        Number(ageValue) > 120
    ) {
        showError(
            "Please enter a valid age between 1 and 120.",
            age
        );
        return;
    }

    if (genderValue === "") {
        showError(
            "Please select your gender.",
            gender
        );
        return;
    }

    if (dobValue === "") {
        showError(
            "Please select your Date of Birth.",
            dateOfBirth
        );
        return;
    }

    const dateParts = dobValue.split("-").map(Number);

    const birthDate = new Date(
        dateParts[0],
        dateParts[1] - 1,
        dateParts[2]
    );

    if (
        birthDate.getFullYear() !== dateParts[0] ||
        birthDate.getMonth() !== dateParts[1] - 1 ||
        birthDate.getDate() !== dateParts[2]
    ) {
        showError(
            "Please enter a valid Date of Birth.",
            dateOfBirth
        );
        return;
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (birthDate > today) {
        showError(
            "Date of Birth cannot be in the future.",
            dateOfBirth
        );
        return;
    }

    const actualAge = calculateAge(birthDate);

    if (Number(ageValue) !== actualAge) {
        showError(
            "Age does not match your Date of Birth.",
            age
        );
        return;
    }

    if (addressValue.length < 5) {
        showError(
            "Please enter a valid present address.",
            address
        );
        return;
    }

    if (!isValidEmail(emailValue)) {
        showError(
            "Please enter a valid email address.",
            email
        );
        return;
    }

    if (!isValidPhone(phoneValue)) {
        showError(
            "Please enter a valid Bangladesh phone number.",
            phone
        );
        return;
    }

    if (nidValue !== "" && !isValidNID(nidValue)) {
        showError(
            "NID must contain 10, 13, or 17 digits.",
            nid
        );
        return;
    }

    if (!isStrongPassword(passwordValue)) {
        showError(
            "Password must contain at least 8 characters, including letters and numbers.",
            password
        );
        return;
    }

    if (passwordValue !== confirmPasswordValue) {
        showError(
            "Password and Confirm Password do not match.",
            confirmPassword
        );
        return;
    }

    alert(
        "All registration fields are valid! Backend registration is not connected yet."
    );
});

loginForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const identity = document.getElementById("login-identity");
    const loginPassword = document.getElementById("login-password");

    const identityValue = identity.value.trim();

    if (
        !isValidEmail(identityValue) &&
        !isValidPhone(identityValue)
    ) {
        showError(
            "Please enter a valid email or phone number.",
            identity
        );
        return;
    }

    if (loginPassword.value === "") {
        showError(
            "Please enter your password.",
            loginPassword
        );
        return;
    }

    alert(
        "Login validation passed. Authentication will be available after backend integration."
    );
});

forgotForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const forgotIdentity = document.getElementById("forgot-identity");

    const identityValue = forgotIdentity.value.trim();

    if (
        !isValidEmail(identityValue) &&
        !isValidPhone(identityValue)
    ) {
        showError(
            "Please enter a valid registered email or phone number.",
            forgotIdentity
        );
        return;
    }

    alert(
        "Password reset functionality will be available after backend integration."
    );
});

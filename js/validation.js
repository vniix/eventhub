document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registerForm");
    if (!form) return;

    const fullNameInput = document.getElementById("full_name");
    const emailInput    = document.getElementById("email");
    const eventSelect   = document.getElementById("event_id");

    const fullNameError = document.getElementById("fullNameError");
    const emailError    = document.getElementById("emailError");
    const eventError    = document.getElementById("eventError");
    const formAlert     = document.getElementById("formAlert");
    const resetBtn      = document.getElementById("resetBtn");

    function clearErrors() {
        [fullNameInput, emailInput, eventSelect].forEach(function (el) {
            if (el) el.classList.remove("input-error");
        });
        if (fullNameError) fullNameError.textContent = "";
        if (emailError)    emailError.textContent = "";
        if (eventError)    eventError.textContent = "";
        if (formAlert)     formAlert.style.display = "none";
    }

    form.addEventListener("submit", function (e) {
        clearErrors();
        let errorCount = 0;

        // 1. التحقق من الاسم
        if (fullNameInput.value.trim() === "") {
            fullNameInput.classList.add("input-error");
            fullNameError.textContent = "Full name is required.";
            errorCount++;
        }

        // 2. التحقق من صيغة الإيميل
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value.trim())) {
            emailInput.classList.add("input-error");
            emailError.textContent = "Enter a valid email, e.g. name@mail.com";
            errorCount++;
        }

        // 3. التحقق من اختيار الفعالية
        if (eventSelect.value === "") {
            eventSelect.classList.add("input-error");
            eventError.textContent = "Please select an event.";
            errorCount++;
        }

        if (errorCount > 0) {
            e.preventDefault();
            formAlert.textContent = "Please fix the " + errorCount + " error(s) below.";
            formAlert.style.display = "block";
        }
    });

    if (resetBtn) {
        resetBtn.addEventListener("click", function () {
            clearErrors();
        });
    }
});
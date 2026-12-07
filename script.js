$(document).ready(function () {
    // Smooth fade-in for the form card
    $(".card").hide().fadeIn(500);

    // Show / hide password
    $("#showPw").change(function () {
        $(".pw").attr("type", this.checked ? "text" : "password");
    });

    // Highlight a style chip when it is ticked
    $(".chip input").change(function () {
        $(this).parent().toggleClass("on", this.checked);
    }).trigger("change");

    // Shows a list of error messages above the form
    function showErrors(errors) {
        const box = $("#jsErrors");
        box.html(errors.map(err => "<p>" + err + "</p>").join(""));
        box.hide().slideDown(300);
        $("html, body").animate({ scrollTop: box.offset().top - 90 }, 300);
    }

    // Check the registration form in the browser before sending it to PHP
    $("#registerForm").submit(function (event) {
        const errors = [];
        const val = name => $.trim($("[name='" + name + "']").val());

        if (val("name") === "") errors.push("Please enter your full name.");
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val("email"))) errors.push("Please enter a valid email address.");
        if (!/^[6-9][0-9]{9}$/.test(val("phone"))) errors.push("Phone number must be 10 digits starting with 6-9.");
        if ($("[name='password']").val().length < 6) errors.push("Password must be at least 6 characters.");
        if ($("[name='password']").val() !== $("[name='confirm']").val()) errors.push("Passwords do not match.");
        if (val("gender") === "") errors.push("Please select your gender.");
        if (val("size") === "") errors.push("Please select your shoe size.");
        if (val("brand") === "") errors.push("Please select your favourite brand.");
        if (val("address") === "") errors.push("Please enter your delivery address.");
        if (!$("[name='terms']").is(":checked")) errors.push("You must accept the terms and conditions.");

        if (errors.length > 0) {
            event.preventDefault();
            showErrors(errors);
        }
    });

    // Check the login form is filled in
    $("#loginForm").submit(function (event) {
        if ($.trim($("[name='email']").val()) === "" || $("[name='password']").val() === "") {
            event.preventDefault();
            showErrors(["Please enter your email and password."]);
        }
    });
});

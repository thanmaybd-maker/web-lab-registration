$(document).ready(function() {

    // count the letters in the address box

    $("#address").on("input", function() {
        $("#count").text($(this).val().length);
    });


    // check the form before submitting

    $("#regForm").submit(function(event) {

        var name = $("#name").val().trim();
        var usn = $("#usn").val().trim().toUpperCase();
        var email = $("#email").val().trim();
        var phone = $("#phone").val().trim();
        var dob = $("#dob").val();
        var today = new Date().toISOString().substring(0, 10);
        var ok = true;

        $(".error").text("");

        if (name == "") {
            $("#nameError").text("Enter your name");
            ok = false;
        }

        if (!/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/.test(usn)) {
            $("#usnError").text("Enter a correct USN");
            ok = false;
        }

        if (!/^[^ @]+@[^ @]+\.[^ @]+$/.test(email)) {
            $("#emailError").text("Enter a correct email");
            ok = false;
        }

        if (!/^[6-9][0-9]{9}$/.test(phone)) {
            $("#phoneError").text("Enter a 10 digit phone number");
            ok = false;
        }

        if (dob == "" || dob >= today) {
            $("#dobError").text("Select a correct date of birth");
            ok = false;
        }

        if ($("input[name='gender']:checked").length == 0) {
            $("#genderError").text("Select gender");
            ok = false;
        }

        if ($("#semester").val() == "") {
            $("#semesterError").text("Select semester");
            ok = false;
        }

        if ($("#workshop").val() == "") {
            $("#workshopError").text("Select a workshop");
            ok = false;
        }

        if ($("#address").val().trim() == "") {
            $("#addressError").text("Enter your address");
            ok = false;
        }

        if (!$("#agree").is(":checked")) {
            $("#agreeError").text("Tick the box to confirm your details");
            ok = false;
        }

        // stop the form if there is any mistake
        if (!ok) {
            event.preventDefault();
        }
    });


    // clear button

    $("#regForm").on("reset", function() {
        $(".error").text("");
        $("#count").text("0");
    });


    // search in the view page

    $("#search").on("input", function() {

        var word = $(this).val().toLowerCase();

        $("#list .row").each(function() {
            var text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(word));
        });
    });

});

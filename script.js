
$(document).ready(function() {

    $("#registrationForm").submit(function(e) {

        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "index.php",
            type: "POST",
            data: formData,
            dataType: "json",

            success: function(data) {

                $("#result").text(data.message);

                if (data.status == "success") {
                    $("#registrationForm")[0].reset();
                }
            },

            error: function() {
                $("#result").text("Registration failed!");
            }
        });

    });

});

$(document).ready(function () {
    $("#review").keyup(function () {
        var num_char = 1000 - $("#review").val().length;
        console.log(num_char)
        $("#charLeft").html(num_char.toString() + " characters remaining");
    });

});
$(document).ready(function(){
    var curr_time = "";
    var timer;

    $(".otpCell")[0].focus();
    $(".otpCell").keyup(function(event){
        if($(this).val().length === 2){
            $(this).val($(this).val().substring(0, 1));
        }

        if(event.which >= 48 && event.which <= 57){
            if($(this).next(".otpCell").length){
                $(this).next(".otpCell").focus();
            } else {
                $(this).blur();
            }
        } else if(event.which === 37){
            if($(this).prev(".otpCell").length){
                $(this).prev(".otpCell").focus();
            }
        } else if(event.which === 39){
            if($(this).next(".otpCell").length){
                $(this).next(".otpCell").focus();
            }
        }
    })

    timer = setInterval(function(){
        curr_time = $("#timer_value").children("b").html();
        curr_time = curr_time.split(":");
        if(curr_time[0] === "00" && curr_time[1] === "00"){
            stopTimer();
        } else if(curr_time[1] === "00"){
            curr_time[0] = (parseInt(curr_time[0]) - 1).toString().padStart(2, "0");
            curr_time[1] = "59";
        } else {
            curr_time[1] = (parseInt(curr_time[1]) - 1).toString().padStart(2, "0");
        }
        $("#timer_value").children("b").html(curr_time.join(":"));
    }, 1000)

    function stopTimer(){
        clearInterval(timer);
        $("#timer_text").html("<a id=\"refreshOTP\">OTP has expired. Click to generate a new OTP</a>");
        $("#timer_text").click(function(){
            window.location.reload();
        })
    }
})
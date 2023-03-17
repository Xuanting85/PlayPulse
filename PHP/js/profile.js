$(document).ready(function(){

    var profile_arr = [];

    $("#editBtn").click(enableEdit);
    $("#cancelBtn").click(enableEdit);

    function save_currval(){
        profile_arr = [$("#username").val(), $("#email").val(), $("#contact").val(), $("#address").val()];
    }

    function enableEdit(){
        if($("#changeBtnDiv").css("opacity") === "0"){
            save_currval();
            $("#changeBtnDiv").css("opacity", "1");
            $("#cancelBtn").css("pointer-events", "all");

            $(".form-control-plaintext").each(function(){
                $(this).removeClass("form-control-plaintext");
                $(this).addClass("form-control");
                $(this).removeAttr("readonly");
            })

        } else {

            $("#changeBtnDiv").css("opacity", "0");
            $("#cancelBtn").css("pointer-events", "none");

            $(".form-control").each(function(){
                $(this).removeClass("form-control");
                $(this).addClass("form-control-plaintext");
                $(this).attr("readonly", true);
            })

            $("#username").val(profile_arr[0]);
            $("#email").val(profile_arr[1]);
            $("#contact").val(profile_arr[2]);
            $("#address").val(profile_arr[3]);

        }
    }

})

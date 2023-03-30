$(document).ready(function(){
    var price = 0;
    var curr_qty = 0;
    var subtotal = 0;
    var gst = 0;
    var total = 0;
    
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    const successMsg = urlParams.get("success");
    
    if(successMsg === 1 || successMsg === "1"){
        $("#successModal").modal();
    }
    
    function setPrice(isAdd, element){
        curr_qty = parseInt(element.prev().val());
        price = element.closest(".qty").siblings(".itemHeader").children(".itemPrice").html();
        price = price.substring(1);
        price = parseFloat(price)/curr_qty;
        if(isAdd){
            curr_qty += 1;
            element.closest(".qty").siblings(".itemHeader").children(".itemPrice").html("$" + (price*(curr_qty)).toFixed(2).toString());
        } else {
            if(curr_qty !== 1){
                curr_qty -= 1;
                element.closest(".qty").siblings(".itemHeader").children(".itemPrice").html("$" + (price*(curr_qty)).toFixed(2).toString());
            }
        }
    }
    
    function getSubtotal(){
        if($(".itemPrice").length){
            subtotal = 0;
            $(".itemPrice").each(function(){
                subtotal += parseFloat($(this).html().substring(1));
            });
            subtotal = subtotal.toFixed(2);
            $("#subtotal").html("$" + subtotal.toString());
        }
    }
    
    function getGST(){
        gst = parseFloat($("#subtotal").html().substring(1))*0.08;
        gst = gst.toFixed(2);
        $("#gst").html("$" + gst.toString());
    }
    
    function getTotal(){
        total = parseFloat($("#subtotal").html().substring(1)) + parseFloat($("#gst").html().substring(1)) + parseFloat($("#shippingCost").html().substring(1));
        total = total.toFixed(2);
        $("#totalPrice").html("$" + total.toString());
    }
    
    getSubtotal();
    getGST();
    getTotal();
    
    $(".addBtn").click(function(){
        setPrice(true, $(this));
        $(this).prev().val((parseInt($(this).prev().val()) + 1).toString());
        getSubtotal();
        getGST();
        getTotal();
    });

    $(".reduceBtn").click(function(){
        setPrice(false, $(".addBtn"));
        if(parseInt($(this).next().val()) > 1){
            $(this).next().val((parseInt($(this).next().val()) - 1).toString());
        }
        getSubtotal();
        getGST();
        getTotal();
    });

    $(".shippingInput").click(function(){
        $(".shippingInput").each(function(){
            $(this).prop("checked", false);
        });
        $(this).prop("checked", true);

        $("#shippingType").html("Shipping (" + $(this).next().html().trim() + ")");
        $("#shippingCost").html("$" + parseFloat($(this).val()).toFixed(2));
        getSubtotal();
        getGST();
        getTotal();
    });

    $(".paymentInput").click(function(){
        $(".paymentInput").each(function(){
            $(this).prop("checked", false);
        });
        $(this).prop("checked", true);
    });
});
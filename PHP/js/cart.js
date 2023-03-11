$(document).ready(function(){

    $(".addBtn").click(function(){
        $(this).prev().val((parseInt($(this).prev().val()) + 1).toString());
    })

    $(".reduceBtn").click(function(){
        if(parseInt($(this).next().val()) > 1){
            $(this).next().val((parseInt($(this).next().val()) - 1).toString());
        }
    })

    $(".removeBtn").click(function(){
        $(this).parent().parent().remove();
    })
})
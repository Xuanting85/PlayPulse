$(document).ready(function () {
    $("#review").keyup(function () {
        var num_char = 1000 - $("#review").val().length;
        console.log(num_char);
        $(".charLeft").html(num_char.toString() + " characters remaining");
    });

    $("#editReview").keyup(function () {
        var num_char = 1000 - $("#editReview").val().length;
        console.log(num_char);
        $(".characterLeft").html(num_char.toString() + " characters remaining");
    });
    
    $('#editReviewModal').on('shown.bs.modal', function (e) {
        var reviewText = $(e.relatedTarget).data('review');
        $('#editReview').val(reviewText);
        var reviewRating = $(e.relatedTarget).data('rating');
        $('input[name="editrating"][value="' + reviewRating + '"]').prop('checked', true);
        var reviewId = $(e.relatedTarget).data('reviewid');
        $('#reviewID').val(reviewId);

    });

    $('#deleteReviewModal').on('shown.bs.modal', function (e) {
        var deleteReviewId = $(e.relatedTarget).data('deletereviewid');
        $('#deleteReviewID').val(deleteReviewId);

    });    

});
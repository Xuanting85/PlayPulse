$(document).ready(function () {
    $('.editBtn').click(function () {
        // Show the edit form
        $('#modalEditForm').modal('show');

        // Get the row data
        $tr = $(this).closest('tr');
        var data = $tr.children("td").map(function () {
            return $(this).text();
        }).get();

        // Populate the edit form with the row data
        $('#updateId').val(data[0]);
        $('#updateName').val(data[1]);
        $('#updateDev').val(data[2]);
        $('#updatePrice').val(data[3]);
        $('#updateVid').val(data[4]);
        $('#updateDesc').val(data[5]);
        $('#updateSumm').val(data[6]);
        $('#updateImg').attr('src' + data[7]);
        $('#updateDt').val(data[8]);
    });
});

//function updateProduct() {
//    var formData = newFormData(document.getElementById("updateForm"));
//
//    $.ajax({
//        url: "update_product.php",
//        type: "post",
//        processData = false,
//        contentType = false,
//        success = function (response) {
//            // Update the table with the new data
//            $('#pdTable').load(document.URL + ' #pdTable');
//            // Hide the modal dialog
//            $('#modalEditForm').modal('hide');
//        },
//        error: function (xhr, status, error) {
//            console.log(xhr.responseText);
//        }
//    });
//}

$(document).ready(function () {
    $('.editBtn').click(function () {
        // Show the edit form
        $('#modalEditForm').modal('show');

        // Get the row data
        $tr = $(this).closest('tr');
        var data = $tr.children("td").map(function () {
            return $(this).text();
        }).get();

        // Populate the edit form with existing data retrieved from row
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

$(document).ready(function () {
    $('.delBtn').click(function () {
        // Show the delete form
        $('#modalDeleteForm').modal('show');

        // Get the row data
        $tr = $(this).closest('tr');
        var data = $tr.children("td").map(function () {
            return $(this).text();
        }).get();

        // Populate the delete form with existing data retrieved from row
        $('#deleteId').val(data[0]);
    });
});

// Search function
// Get the search input element
var searchInput = $('#find');

// Handle the change event of the search input
searchInput.on('input', function () {
    // Get the search query
    var query = searchInput.val().toLowerCase();

    // Loop through all the rows of the table
    $('#pdTable tbody tr').each(function () {
        // Get the name of the current row's product name and developer
        var productName = $(this).find('td:eq(1)').text().toLowerCase();
        var productDeveloper = $(this).find('td:eq(2)').text().toLowerCase();

        // If the search query is empty or matches the row's product name or developer, show the row
        if (query === '' || productName.indexOf(query) !== -1 || productDeveloper.indexOf(query) !== -1) {
            $(this).show();
        }
        // Otherwise, hide the row
        else {
            $(this).hide();
        }
    });
});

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

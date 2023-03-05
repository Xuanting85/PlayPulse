$(".addBtn").click(function () {
    var name = $(this).siblings(".itemName").html();
    alert(name + " added to cart successfully!!")
})

$(".addBtn").click(function () {
    var name = $(this).siblings(".itemName").html();
    alert(name + " added to cart successfully!!")
})

// Search function
// Get the search input element
var searchInput = $('#find');

// Handle the change event of the search input
searchInput.on('input', function () {
    // Get the search query
    var query = searchInput.val().toLowerCase();

    // Loop through all the product cards
    $('.card').each(function () {
        // Get the name of the current product card
        var cardName = $(this).find('.itemName').text().toLowerCase();

        // If the search query is empty or matches the card name, show the card
        if (query === '' || cardName.indexOf(query) !== -1) {
            $(this).show();
        }
        // Otherwise, hide the card
        else {
            $(this).hide();
        }
    });
});

// Get the dropdown menu elements
var brandFilter = $('#brand');
var priceDropdown = document.getElementById("price");
var ratingDropdown = document.getElementById("rating");

// Handle the change event of the brand filter dropdown
brandFilter.change(function () {
    // Reset the other filters
    priceDropdown.value = "";
    ratingDropdown.value = "";

    // Get the selected value of the brand filter
    var selectedBrand = brandFilter.val();

    // Loop through all the product cards
    $('.card').each(function () {
        // Get the brand of the current product card
        var cardBrand = $(this).find('.itemBrand').text().toLowerCase();

        // If the selected brand is empty or matches the card brand, show the card
        if (selectedBrand === '' || cardBrand === selectedBrand) {
            $(this).show();
        }
        // Otherwise, hide the card
        else {
            $(this).hide();
        }
    });
});

// Add an event listener to the price dropdown
priceDropdown.addEventListener("change", function () {
    // Reset the other filters
    brandFilter.val("");
    ratingDropdown.value = "";

    // Get the selected price range
    var selectedPrice = priceDropdown.value;

    // Filter the products based on the selected price range
    filterProductsByPrice(selectedPrice);
});

// Function to filter the products by price
function filterProductsByPrice(price) {
    // Get all the product cards
    var productCards = document.querySelectorAll(".card");

    // Loop through the product cards and hide/show them based on the selected price range
    for (var i = 0; i < productCards.length; i++) {
        var card = productCards[i];
        var cardPrice = parseFloat(card.getAttribute("data-price"));

        if (price === "" || (price === "0-20" && cardPrice >= 0 && cardPrice <= 20) || (price === "20-40" && cardPrice > 20 && cardPrice <= 40) || (price === "40-60" && cardPrice > 40 && cardPrice <= 60) || (price === "60-80" && cardPrice > 60 && cardPrice <= 80) || (price === "80-100" && cardPrice > 80 && cardPrice <= 100)) {
            // Show the card if the price is empty or the card price is within selected price range
            card.style.display = "block";
        } else {
            // Hide the card if the card price is not within the selected price range
            card.style.display = "none";
        }
    }
}

// Add an event listener to the rating dropdown
ratingDropdown.addEventListener("change", function () {
    // Reset the other filters
    brandFilter.val("");
    priceDropdown.value = "";

    // Get the selected rating
    var selectedRating = ratingDropdown.value;

    // Filter the products based on the selected rating
    filterProductsByRating(selectedRating);
});

// Function to filter the products by rating
function filterProductsByRating(rating) {
    // Get all the product cards
    var productCards = document.querySelectorAll(".card");

    // Loop through the product cards and hide/show them based on the selected rating
    for (var i = 0; i < productCards.length; i++) {
        var card = productCards[i];
        var cardRating = card.getAttribute("data-rating");

        if (rating === "" || (parseFloat(cardRating) >= 1 && parseFloat(cardRating) < 2 && rating === "1") || (parseFloat(cardRating) >= 2 && parseFloat(cardRating) < 3 && rating === "2") || (parseFloat(cardRating) >= 3 && parseFloat(cardRating) < 4 && rating === "3") || (parseFloat(cardRating) >= 4 && parseFloat(cardRating) < 5 && rating === "4") || (parseFloat(cardRating) === 5 && rating === "5")) {
            // Show the card if the rating is empty or the card rating is within selected rating range
            card.style.display = "block";
        } else {
            // Hide the card if the card rating is less than the selected rating
            card.style.display = "none";
        }
    }
}

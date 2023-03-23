$(document).ready(function(){
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    const successMsg = urlParams.get("success");
    console.log(successMsg);
    if(successMsg === 1 || successMsg === "1"){
        $("#successModal").modal();
    }

    $(".itemImg").mouseenter(function(){
        $(this).next().css("display", "block");
    });

    $(".itemImg").mouseout(function(){
        $(this).next().css("display", "none");
    });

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

    const productsPerPage = 3; // Set the number of products to show per page
    const productList = document.getElementById("productContainer"); // Get the product list element
    const products = productList.children; // Get the child elements of the product list
    const numPages = Math.ceil(products.length / productsPerPage); // Calculate the number of pages needed

    // Generate pagination links based on number of pages
    const pagination = document.querySelector(".pagination");
    for (let i = 1; i <= numPages; i++) {
        const li = document.createElement("li");
        const link = document.createElement("a");
        link.classList.add("page-link");
        link.setAttribute("href", "#");
        link.textContent = i;
        li.classList.add("page-item");
        if (i === 1) {
            li.classList.add("active");
        }
        li.appendChild(link);
        pagination.insertBefore(li, pagination.lastElementChild);
    }

    // Show the first page of products and hide the rest
    for (let i = productsPerPage; i < products.length; i++) {
        products[i].classList.add("d-none");
    }

    // Add click event listeners to pagination links
    const pageLinks = document.querySelectorAll(".page-link");
    for (let i = 0; i < pageLinks.length; i++) {
        // A pagination link is clicked
        pageLinks[i].addEventListener("click", function (event) {
            event.preventDefault();

            // Determine the page number
            const pageNum = parseInt(this.textContent);

            // Calculate the range of products to show
            const start = (pageNum - 1) * productsPerPage;
            const end = start + productsPerPage;

            // Iterates over each product and shows or hides depending if products are in specified range
            for (let i = 0; i < products.length; i++) {
                if (i >= start && i < end) {
                    products[i].classList.remove("d-none");
                } else {
                    products[i].classList.add("d-none");
                }
            }
            // Update active link by removing active class from previous active link and add it to the clicked link's parent node
            const activeLink = document.querySelector(".page-item.active");
            activeLink.classList.remove("active");
            this.parentNode.classList.add("active");
        });
    }

})
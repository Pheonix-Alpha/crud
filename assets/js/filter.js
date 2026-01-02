$(document).ready(function () {

    function fetchProducts(page = 1) {

        let categories = [];
        let brands = [];
        let sizes = [];
        let price = $("#priceRange").val();

        $(".filter-category:checked").each(function () {
            categories.push($(this).val());
        });

        $(".filter-brand:checked").each(function () {
            brands.push($(this).val());
        });

        $(".filter-size:checked").each(function () {
            sizes.push($(this).val());
        });

        $.ajax({
            url: "../backend/fetch_products.php",
            method: "POST",
            data: {
                category: categories,
                brand: brands,
                size: sizes,
                price: price,
                page: page
            },
            success: function (response) {
                const data = JSON.parse(response);
                $("#product-container").html(data.products);
                $("#pagination").html(data.pagination);
            }
        });
    }

    $("#priceRange").on("input", function () {
        $("#priceValue").text("₹" + $(this).val());
        fetchProducts();
    });

    $(".filter-category, .filter-brand, .filter-size").on("change", function () {
        fetchProducts(1);
    });

    $(document).on("click", ".page-btn", function (e) {
        e.preventDefault();
        fetchProducts($(this).data("page"));
    });

    fetchProducts();
});

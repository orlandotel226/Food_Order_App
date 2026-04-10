$(document).ready(function(){

    function viewInformation(products){

        let meals = $("#meals");
        let total_products = $("#total");
        let total = 0;
        
        meals.empty();

        if(!Array.isArray(products)){
            console.log("Invalid data", products);
            return;
        }

        if(products.length === 0){
            meals.html(`
                <tr>
                    <td colspan="4" class="text-center">Cart is empty</td>
                </tr>
                `);
            total_products.text("0.00");

            //Disable button
            $("#placeOrder").addClass("disabled");
            return;
        }

        $("#placeOrder").removeClass("disabled");

        products.forEach(function(product){

            let price = parseFloat(product.price) || 0;
            let photo = product.photo ? `../${product.photo}` : "../img/default.jpg";
            let name = product.name_product || "Unknown";
            let category = product.category || "N/A";

            total += price;

            meals.append(`
                <tr>
                <td><img src="${photo}" class="cart-img"></td>
                <td>${name}</td>
                <td>$${price.toFixed(2)}</td>
                <td>${category}</td>
                <td><button class='btn btn-danger btn-sm delete-product' data-id="${product.product_id}">Delete</button></td>
                </tr>
                `);
        });


        total_products.text(total.toFixed(2));
    }

$.ajax({
    url: "../php/cart.php",
    method: "GET",
    dataType: "json",
    success: function(response){
        if(response.status === "success" && Array.isArray(response.data)){
            viewInformation(response.data);
        }
        else{
            console.log("Invalid response", response);
            alert("Error loading cart");
        }
    },
    error: function(xhr){
        console.log("AJAX Error:", xhr.responseText);
    }

});

    $("#placeOrder").click(function(e){
        if($(this).hasClass("disabled")){
            e.preventDefault();
        }
    });


    $(document).on("click", ".delete-product", function(){

        let button = $(this);
        let id_product = button.data("id");

        if(!id_product){
            alert("Invalid product");
            return;
        }

        if(!confirm("Are you sure you want to delete this product?")){
            return;
        }

        $.ajax({
            url: "../php/delete_product.php",
            method: "POST",
            data: {
                id_product: id_product
            },
            dataType: "json",
            success: function(response){
                console.log(response);

                if(response.status === "success"){
                    alert("Product removed");

                    //Recargar carrito
                    location.reload();
                } else{
                    alert(response.message || "Error deleting product");
                }
            },
            error: function(xhr){
                console.log("AJAX Error:", xhr.responseText);
            }
        });
    });

});
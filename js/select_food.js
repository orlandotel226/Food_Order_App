$(document).ready(function(){



    $(".select_food").click(function(){

            let button = $(this);

            let food = button.data("food");
            let price = button.data("price");
            let photo = button.data("photo");

            //Disable button
            button.prop("disabled", true);
        
            $.ajax({
                url: "php/insert_product.php",
                type: "POST",
                data: {
                    foodRestaurant: food,
                    priceFood: price,
                    photoFood: photo
                },
                dataType: "json",
                success: function(response){
                    console.log(response);
                    
                    if(response && response.status === "success"){
                        alert(food + " added to cart");
                    }else{
                        alert("Error adding product");
                    }
                    button.prop("disabled", false);
            },

            error: function(xhr){
                console.log("AJAX Error:", xhr.responseText);
                button.prop("disabled", false);
            } 
    });
});
});

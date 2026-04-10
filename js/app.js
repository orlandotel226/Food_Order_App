$(document).ready(function(){

    $(".address-container").hide();

    $(".order_type").change(function(){
        if($(this).val() === "Home Delivery"){
            $(".address-container").show();
        } else{
            $(".address-container").hide();
            $(".address").val("");
        }
    });

    $(".order_type").trigger("change");

    function resetButton(){
        $(".send_order").prop("disabled", false).text("Send order");
    }

    $(".send_order").click(function(e){

        e.preventDefault();

        let order_name = $(".order_name").val().trim();
        let phone = $(".phone_number").val().trim().replace(/\s/g, "");
        let order_type = $(".order_type").val();
        let address = $(".address").val().trim();

        // Basic validation
        if(order_name === "" || phone === ""){
            alert("Complete required fields");
            return;
        }

        // Phone validation
        if(!/^[0-9]+$/.test(phone)){
            alert("Phone must contain only numbers");
            return;
        }

        // Length validation
        if(phone.length !== 10){
            alert("Phone must have at least 10 digits");
            return;
        }

        // Address validation
        if(order_type === "Home Delivery" && address === ""){
            alert("Address is required for delivery");
            return;
        }

        $(".send_order").prop("disabled", true).text("Sending...");

        $.ajax({

            url: "../php/order.php",
            method: "POST",

            data:{
                orderName: order_name,
                phoneNumber: phone,
                orderType: order_type,
                locationAddress: address
            },

            dataType: "json",

            success: function(response){

                console.log(response);

                if(response.status === "success"){

                    alert("Order sent successfully 🎉");

                    // Clear form
                    $(".order_name").val("");
                    $(".phone_number").val("");
                    $(".address").val("");
                    $(".order_type").val("Pick up at store").trigger("change");

                } else {

                    alert(response.message || "Error creating order");

                }

                resetButton();

            },

            error: function(xhr){

                console.log("AJAX Error:", xhr.responseText);
                resetButton();

            }

        });

    });

});
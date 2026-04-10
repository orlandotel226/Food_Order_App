$(document).ready(function(){
    
    function viewClients(clients){
        let data_information = $("#order-controller");
        data_information.empty();

        if(!Array.isArray(clients) || clients.length === 0){
            data_information.html(`
                <tr>
                    <td colspan="5" class="text-center">No orders yet</td>
                </tr>
                `)
                return;
        }

        clients.forEach(function(client){

            let status = client.status || "Pending order";
            
            data_information.append(`
                <tr>
                <td>${client.order_number || "N/A"}</td>
                <td>${client.client_name || "N/A"}</td>
                <td>${client.type_order || "N/A"}</td>
                <td class="status-text">${status}</td>

                <td>
                    <select class="form-select status-change" data-id="${client.order_number || 0}">
                    <option ${status === "Pending order" ? "selected" : ""}>Pending order</option>
                    <option ${status === "Order preparing" ? "selected" : ""}>Order preparing</option>
                    <option ${status === "Order ready" ? "selected" : ""}>Order ready</option>
                    <option ${status === "Order delivered" ? "selected" : ""}>Order delivered</option>
                    </select>
                </td>
                <td>${client.name_product || "N/A"}</td>
                <td>${client.price || 0.00}</td>
                </tr>
                `);

        });
    }

    // Loading state
    $("#order-controller").html(`
            <tr>
                <td colspan="5" class="text-center">Loading orders...</td>
            </tr>
        `);

    $.ajax({
        url: "../php/panel.php",
        method: "GET",
        dataType: "json",
        success: function(response){
            
            console.log(response);

            if(response.status === "success"){
                viewClients(response.data);
            } else {
                console.log("Invalid response", response);
            }
        },
        error: function(xhr){
            console.log("AJAX error", xhr.responseText);
        }
    });
});
$(document).ready(function(){

    $("#loginForm").submit(function(e){
        e.preventDefault();

        let button = $(".login");
        button.prop("disabled", true).text("Logging in...");

        let user_identifier = $(".user-identifier").val().trim().replace(/\s+/g, "");
        let password = $(".password-identifier").val().trim();

        function resetButton(){
            button.prop("disabled", false).text("Log in");
        }
        

        //Validation
        if(user_identifier === "" || password === ""){
            alert("Complete all fields");
            resetButton();
            return;
        }

        if(user_identifier.length < 3){
            alert("Invalid user");
            resetButton();
            return;
        }
        

        $.ajax({
            url: "../php/login.php",
            method: "POST",
            data:{
                userID: user_identifier,
                passwordID: password
            },
            dataType: "json",
            success: function(response){
                console.log(response);
                if(response && response.status === "success"){
                    alert(response.message);
                    window.location.href="panel.html";

                } else {
                    alert(response.message || "Invalid credentials");
                    resetButton();
                }
                
                
            },
            error: function(xhr){
                console.log("AJAX Error:", xhr.responseText);
                alert("Connection error");
                resetButton();
            }
        });

        
});

});
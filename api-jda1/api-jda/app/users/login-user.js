$(document).ready(function(){
    showLogForm();

    $(document).on('submit', '#log-user-form', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "login.php",
            type: "POST",
            contentType: 'application/json',
            data: form_data,
            success: function(result){
                window.location.href = "home.html";
            },
            error: function(xhr, resp, text){
                console.log(xhr, resp, text);
                alert("Invalid User Name and Password!");
            }
        });
        return false;
    });
});

function showLogForm(){
    var login_user_html = `
        <div class='container bgContainer'>
            <div>
                <form class='form-signin' id='log-user-form' name="frmLogIn" action='#' method='post' border='0'>
                    <h3 class='form-signin-heading fontDark'>USER LOG-IN</h3>
                    <br>
                    <label for='User_Name' class='fontDark'>User Name:</label>
                    <input type='text' name='User_Name' id='User_Name' class='form-control' placeholder='User Name' required autofocus>
                    <br>
                    <label for='Password' class='fontDark'>Password:</label>
                    <input type='password' name='Password' id='Password' class='form-control' placeholder='Password' required>
                    <br>
                    <button class='btn btn-lg btn-primary btn-block' type='submit'>Sign in</button>
                    <br>
                    <p class='fontDark'>Please login using your valid User Name and Password!</p>
                </form>
            </div>
        </div>`;
    $("#page-content").html(login_user_html);
}
$(document).ready(function(){
    $(document).on('click', '.create-user-button-JDA', function(){
        $.getJSON(getUrl() + "user-type/read-all-usertype-jda.php", function(data){
            var user_type_options_html = "<select name='User_Type_Id' class='form-control' required>";
            $.each(data.records, function(key, val){
                user_type_options_html += "<option value='" + val.id + "'>" + val.Name + "</option>";
            });
            user_type_options_html += "</select>";

            var create_user_html = `
                <div id='read-users-JDA' class='btn btn-primary pull-right m-b-15px read-user-button-JDA'>
                    <span class='glyphicon glyphicon-list'></span> Read Users
                </div>

                <form id='create-user-form-JDA' action='#' method='post' border='0'>
                    <table class='table table-hover table-responsive table-bordered'>
                        <tr>
                            <td class='w-25-pct'>User Name</td>
                            <td class='w-75-pct'><input type='text' name='User_Name' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>Last Name</td>
                            <td><input type='text' name='Last_Name' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>First Name</td>
                            <td><input type='text' name='First_Name' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>Middle Name</td>
                            <td><input type='text' name='Middle_Name' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>Gender</td>
                            <td>
                                <select name='Gender' class='form-control' required>
                                    <option value='Male'>Male</option>
                                    <option value='Female'>Female</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Email Address</td>
                            <td><input type='email' name='Email_Address' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>User Type</td>
                            <td>` + user_type_options_html + `</td>
                        </tr>
                        <tr>
                            <td>Password</td>
                            <td><input type='password' name='Password' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <button type='submit' class='btn btn-primary'>
                                    <span class='glyphicon glyphicon-plus'></span> Create User
                                </button>
                            </td>
                        </tr>
                    </table>
                </form>`;

            $("#page-content").html(create_user_html);
            changePageTitle("JDA Create User");
        });
    });

    $(document).on('submit', '#create-user-form-JDA', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "users/create-rec-user-jda.php",
            type: "POST",
            contentType: 'application/json',
            data: form_data,
            success: function(result){
                showUsersFirstPageJDA();
            },
            error: function(xhr, resp, text){
                console.log(xhr, resp, text);
            }
        });
        return false;
    });
});
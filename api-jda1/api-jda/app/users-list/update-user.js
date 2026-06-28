$(document).ready(function(){
    $(document).on('click', '.update-user-button-JDA', function(){
        var id = $(this).attr('data-id');

        $.getJSON(getUrl() + "users/read-one-user-jda.php?id=" + id, function(data){
            var User_Name = data.User_Name;
            var Last_Name = data.Last_Name;
            var First_Name = data.First_Name;
            var Middle_Name = data.Middle_Name;
            var Gender = data.Gender;
            var Email_Address = data.Email_Address;
            var User_Type_Id = data.User_Type_Id;

            $.getJSON(getUrl() + "user-type/read-all-usertype-jda.php", function(typedata){
                var user_type_options_html = "<select name='User_Type_Id' class='form-control' required>";
                $.each(typedata.records, function(key, val){
                    if(val.id == User_Type_Id){
                        user_type_options_html += "<option value='" + val.id + "' selected>" + val.Name + "</option>";
                    } else {
                        user_type_options_html += "<option value='" + val.id + "'>" + val.Name + "</option>";
                    }
                });
                user_type_options_html += "</select>";

                var update_user_html = `
                    <div id='read-users-JDA' class='btn btn-primary pull-right m-b-15px read-user-button-JDA'>
                        <span class='glyphicon glyphicon-list'></span> Read Users
                    </div>

                    <form id='update-user-form-JDA' action='#' method='post' border='0'>
                        <table class='table table-hover table-responsive table-bordered'>
                            <tr><td>User Name</td><td><input value="` + User_Name + `" type='text' name='User_Name' class='form-control' required /></td></tr>
                            <tr><td>Last Name</td><td><input value="` + Last_Name + `" type='text' name='Last_Name' class='form-control' required /></td></tr>
                            <tr><td>First Name</td><td><input value="` + First_Name + `" type='text' name='First_Name' class='form-control' required /></td></tr>
                            <tr><td>Middle Name</td><td><input value="` + Middle_Name + `" type='text' name='Middle_Name' class='form-control' required /></td></tr>
                            <tr><td>Gender</td><td>
                                <select name='Gender' class='form-control' required>
                                    <option value='Male' ` + (Gender == 'Male' ? 'selected' : '') + `>Male</option>
                                    <option value='Female' ` + (Gender == 'Female' ? 'selected' : '') + `>Female</option>
                                </select>
                            </td></tr>
                            <tr><td>Email Address</td><td><input value="` + Email_Address + `" type='email' name='Email_Address' class='form-control' required /></td></tr>
                            <tr><td>User Type</td><td>` + user_type_options_html + `</td></tr>
                            <tr>
                                <td><input value="` + id + `" name='id' type='hidden' /></td>
                                <td>
                                    <button type='submit' class='btn btn-info'>
                                        <span class='glyphicon glyphicon-edit'></span> Update User
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </form>`;

                $("#page-content").html(update_user_html);
                changePageTitle("JDA Update User");
            });
        });
    });

    $(document).on('submit', '#update-user-form-JDA', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "users/update-rec-user-jda.php",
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
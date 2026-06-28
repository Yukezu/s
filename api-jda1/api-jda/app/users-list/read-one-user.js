$(document).ready(function(){
    $(document).on('click', '.read-one-user-button-JDA', function(){
        var id = $(this).attr('data-id');

        $.getJSON(getUrl() + "users/read-one-user-jda.php?id=" + id, function(data){
            var read_one_user_html = `
                <div id='read-users-JDA' class='btn btn-primary pull-right m-b-15px read-user-button-JDA'>
                    <span class='glyphicon glyphicon-list'></span> Read Users
                </div>

                <table class='table table-bordered table-hover'>
                    <tr><td class='w-30-pct'>User Name</td><td>` + data.User_Name + `</td></tr>
                    <tr><td>Last Name</td><td>` + data.Last_Name + `</td></tr>
                    <tr><td>First Name</td><td>` + data.First_Name + `</td></tr>
                    <tr><td>Middle Name</td><td>` + data.Middle_Name + `</td></tr>
                    <tr><td>Gender</td><td>` + data.Gender + `</td></tr>
                    <tr><td>Email Address</td><td>` + data.Email_Address + `</td></tr>
                    <tr><td>User Type</td><td>` + data.User_Type_Name + `</td></tr>
                </table>`;

            $("#page-content").html(read_one_user_html);
            changePageTitle("JDA Read One User");
        });
    });
});
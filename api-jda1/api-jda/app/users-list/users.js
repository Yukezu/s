// Users list html template
function readUsersTemplateJDA(data, keywordsJDA){
    var read_users_html = `
        <form id='search-user-form-JDA' action='#' method='post'>
            <div class='input-group pull-left w-30-pct'>
                <input type='text' value='` + keywordsJDA + `' name='keywords' class='form-control user-search-keywords-JDA' placeholder='Search users...' />
                <span class='input-group-btn'>
                    <button type='submit' class='btn btn-default' type='button'>
                        <span class='glyphicon glyphicon-search'></span>
                    </button>
                </span>
            </div>
        </form>

        <div id='create-user-jda' class='btn btn-primary pull-right m-b-15px create-user-button-JDA'>
            <span class='glyphicon glyphicon-plus'></span> Create User
        </div>

        <table class='table table-bordered table-hover'>
            <tr>
                <th class='w-15-pct'>User Name</th>
                <th class='w-15-pct'>Last Name</th>
                <th class='w-15-pct'>First Name</th>
                <th class='w-15-pct'>User Type</th>
                <th class='w-25-pct text-align-center'>Action</th>
            </tr>`;

    $.each(data.records, function(key, val){
        read_users_html += `
            <tr>
                <td>` + val.User_Name + `</td>
                <td>` + val.Last_Name + `</td>
                <td>` + val.First_Name + `</td>
                <td>` + val.User_Type_Name + `</td>
                <td style='text-align:center'>
                    <button class='btn btn-primary m-r-10px read-one-user-button-JDA' data-id='` + val.id + `'>
                        <span class='glyphicon glyphicon-eye-open'></span> Read
                    </button>
                    <button class='btn btn-info m-r-10px update-user-button-JDA' data-id='` + val.id + `'>
                        <span class='glyphicon glyphicon-edit'></span> Edit
                    </button>
                    <button class='btn btn-danger delete-user-button-JDA' data-id='` + val.id + `'>
                        <span class='glyphicon glyphicon-remove'></span> Delete
                    </button>
                </td>
            </tr>`;
    });

    read_users_html += `</table>`;

    if(data.paging){
        read_users_html += "<ul class='pagination pull-left margin-zero padding-bottom-2em'>";
        if(data.paging.first != ""){
            read_users_html += "<li><a data-page-user-jda='" + data.paging.first + "'>First Page</a></li>";
        }
        $.each(data.paging.pages || [], function(key, val){
            var active_page = val.current_page == "yes" ? "class='active'" : "";
            read_users_html += "<li " + active_page + "><a data-page-user-jda='" + val.url + "'>" + val.page + "</a></li>";
        });
        if(data.paging.last != ""){
            read_users_html += "<li><a data-page-user-jda='" + data.paging.last + "'>Last Page</a></li>";
        }
        read_users_html += "</ul>";
    }

    $("#page-content").html(read_users_html);
}
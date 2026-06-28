$(document).ready(function(){
    $(document).on('click', '.update-category-button', function(){
        var id = $(this).attr('data-id');

        $.getJSON(getUrl() + "categories/read-one-cat-jda.php?id=" + id, function(data){
            var name = data.name;
            var description = data.description;

            var update_category_html = `
                <div id='read-categories' class='btn btn-primary pull-right m-b-15px read-category-button'>
                    <span class='glyphicon glyphicon-list'></span> Read Categories
                </div>

                <form id='update-category-form' action='#' method='post' border='0'>
                    <table class='table table-hover table-responsive table-bordered'>
                        <tr>
                            <td>Name</td>
                            <td><input value="` + name + `" type='text' name='name' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td><textarea name='description' class='form-control' required>` + description + `</textarea></td>
                        </tr>
                        <tr>
                            <td><input value="` + id + `" name='id' type='hidden' /></td>
                            <td>
                                <button type='submit' class='btn btn-info'>
                                    <span class='glyphicon glyphicon-edit'></span> Update Category
                                </button>
                            </td>
                        </tr>
                    </table>
                </form>`;

            $("#page-content").html(update_category_html);
            changePageTitle("Update Category");
        });
    });

    $(document).on('submit', '#update-category-form', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "categories/update-rec-cat-jda.php",
            type: "POST",
            contentType: 'application/json',
            data: form_data,
            success: function(result){
                showCategoriesFirstPage();
            },
            error: function(xhr, resp, text){
                console.log(xhr, resp, text);
            }
        });
        return false;
    });
});
$(document).ready(function(){
    $(document).on('click', '.create-category-button', function(){
        var create_category_html = `
            <div id='read-categories' class='btn btn-primary pull-right m-b-15px read-category-button'>
                <span class='glyphicon glyphicon-list'></span> Read Categories
            </div>

            <form id='create-category-form' action='#' method='post' border='0'>
                <table class='table table-hover table-responsive table-bordered'>
                    <tr>
                        <td class='w-25-pct'>Name</td>
                        <td class='w-75-pct'><input type='text' name='name' class='form-control' required /></td>
                    </tr>
                    <tr>
                        <td>Description</td>
                        <td><textarea name='description' class='form-control' required></textarea></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <button type='submit' class='btn btn-primary'>
                                <span class='glyphicon glyphicon-plus'></span> Create Category
                            </button>
                        </td>
                    </tr>
                </table>
            </form>`;

        $("#page-content").html(create_category_html);
        changePageTitle("Create Category");
    });

    $(document).on('submit', '#create-category-form', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "categories/create-rec-cat-jda.php",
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
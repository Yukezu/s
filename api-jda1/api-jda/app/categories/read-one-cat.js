$(document).ready(function(){
    $(document).on('click', '.read-one-category-button', function(){
        var id = $(this).attr('data-id');

        $.getJSON(getUrl() + "categories/read-one-cat-jda.php?id=" + id, function(data){
            var read_one_category_html = `
                <div id='read-categories' class='btn btn-primary pull-right m-b-15px read-category-button'>
                    <span class='glyphicon glyphicon-list'></span> Read Categories
                </div>

                <table class='table table-bordered table-hover'>
                    <tr>
                        <td class='w-30-pct'>Name</td>
                        <td class='w-70-pct'>` + data.name + `</td>
                    </tr>
                    <tr>
                        <td>Description</td>
                        <td>` + data.description + `</td>
                    </tr>
                </table>`;

            $("#page-content").html(read_one_category_html);
            changePageTitle("Read One Category");
        });
    });
});
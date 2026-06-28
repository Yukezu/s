$(document).ready(function(){
    $(document).on('click', '.create-product-button', function(){
        $.getJSON(getUrl() + "categories/read-all-cat-jda.php", function(data){
            var categories_options_html = "<select name='category_id' class='form-control'>";
            $.each(data.records, function(key, val){
                categories_options_html += "<option value='" + val.id + "'>" + val.name + "</option>";
            });
            categories_options_html += "</select>";

            var create_product_html = `
                <div id='read-products' class='btn btn-primary pull-right m-b-15px read-product-button'>
                    <span class='glyphicon glyphicon-list'></span> Read Products
                </div>

                <form id='create-product-form' action='#' method='post' border='0'>
                    <table class='table table-hover table-responsive table-bordered'>
                        <tr>
                            <td class='w-25-pct'>Name</td>
                            <td class='w-75-pct'><input type='text' name='name' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>Price</td>
                            <td><input type='number' min='1' name='price' class='form-control' required /></td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td><textarea name='description' class='form-control' required></textarea></td>
                        </tr>
                        <tr>
                            <td>Category</td>
                            <td>` + categories_options_html + `</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <button type='submit' class='btn btn-primary'>
                                    <span class='glyphicon glyphicon-plus'></span> Create Product
                                </button>
                            </td>
                        </tr>
                    </table>
                </form>`;

            $("#page-content").html(create_product_html);
            changePageTitle("Create Product");
        });
    });

    $(document).on('submit', '#create-product-form', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "products/create-rec-prod.php",
            type: "POST",
            contentType: 'application/json',
            data: form_data,
            success: function(result){
                showProductsFirstPage();
            },
            error: function(xhr, resp, text){
                console.log(xhr, resp, text);
            }
        });
        return false;
    });
});
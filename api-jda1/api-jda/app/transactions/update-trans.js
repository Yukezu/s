$(document).ready(function(){
    $(document).on('click', '.update-transaction-button', function(){
        var id = $(this).attr('data-id');

        $.getJSON(getUrl() + "transactions/read-one-trans.php?id=" + id, function(data){
            var Transaction_No = data.Transaction_No;
            var Customer_No    = data.Customer_No;
            var Product_ID     = data.Product_ID;
            var Quantity       = data.Quantity;
            var Total_Amount   = data.Total_Amount;

            $.getJSON(getUrl() + "products/read-all-prod.php", function(proddata){
                var products_options_html = "<select name='Product_ID' class='form-control search-product-button' required>";
                $.each(proddata.records, function(key, val){
                    if(val.id == Product_ID){
                        products_options_html += "<option value='" + val.id + "' selected>" + val.name + "</option>";
                    } else {
                        products_options_html += "<option value='" + val.id + "'>" + val.name + "</option>";
                    }
                });
                products_options_html += "</select>";

                var update_trans_html = `
                    <div id='read-transactions' class='btn btn-primary pull-right m-b-15px read-transaction-button'>
                        <span class='glyphicon glyphicon-list'></span> Read Transactions
                    </div>

                    <form id='update-transaction-form' action='#' method='post' border='0'>
                        <table class='table table-hover table-responsive table-bordered'>
                            <tr>
                                <td>Transaction No</td>
                                <td><input value="` + Transaction_No + `" type='text' name='Transaction_No' class='form-control' required /></td>
                            </tr>
                            <tr>
                                <td>Customer No</td>
                                <td><input value="` + Customer_No + `" type='text' name='Customer_No' class='form-control' required /></td>
                            </tr>
                            <tr>
                                <td>Product</td>
                                <td>` + products_options_html + `</td>
                            </tr>
                            <tr>
                                <td>Quantity</td>
                                <td><input value="` + Quantity + `" type='number' min='1' name='Quantity' class='form-control' required /></td>
                            </tr>
                            <tr>
                                <td>Total Amount</td>
                                <td><input value="` + Total_Amount + `" type='number' min='1' name='Total_Amount' class='form-control' required /></td>
                            </tr>
                            <tr>
                                <td><input value="` + id + `" name='Transaction_ID' type='hidden' /></td>
                                <td>
                                    <button type='submit' class='btn btn-info'>
                                        <span class='glyphicon glyphicon-edit'></span> Update Transaction
                                    </button>
                                </td>
                            </tr>
                        </table>
                    </form>`;

                $("#page-content").html(update_trans_html);
                changePageTitle("JDA Update Transaction");
            });
        });
    });

    $(document).on('submit', '#update-transaction-form', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "transactions/update-rec-trans.php",
            type: "POST",
            contentType: 'application/json',
            data: form_data,
            success: function(result){
                showTransactionFirstPage();
            },
            error: function(xhr, resp, text){
                console.log(xhr, resp, text);
            }
        });
        return false;
    });
});
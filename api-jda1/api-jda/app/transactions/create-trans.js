$(document).ready(function(){
    $(document).on('click', '.create-transaction-button', function(){
        var strYear = new Date().getFullYear();
        var intRand1 = parseInt(Math.random() * (9 - 0) + 1);
        var intRand2 = parseInt(Math.random() * (9 - 0) + 1);
        var intRand3 = parseInt(Math.random() * (9 - 0) + 1);
        var intRand4 = parseInt(Math.random() * (9 - 0) + 1);
        var transNo = "TRS-" + strYear + "-" + intRand1 + intRand2 + intRand3 + intRand4;

        $.getJSON(getUrl() + "products/read-all-prod.php", function(data){
            var products_options_html = `<select id="Product_ID" name='Product_ID' class='form-control search-product-button'>`;
            $.each(data.records, function(key, val){
                products_options_html += `<option value='` + val.id + `'>` + val.name + `</option>`;
            });
            products_options_html += `</select>`;

            var create_transaction_html = `
                <div id='read-transactions' class='btn btn-primary pull-right m-b-15px read-transaction-button'>
                    <span class='glyphicon glyphicon-list'></span> Read transactions
                </div>

                <form id='create-transaction-form' action='#' method='post' border='0'>
                    <table class='table table-hover table-responsive table-bordered'>

                        <tr>
                            <td class='w-25-pct'>Transaction No:</td>
                            <td class='w-75-pct'><input type='text' id="Transaction_No" name='Transaction_No' value="` + transNo + `" class='form-control' required readonly/></td>
                        </tr>

                        <tr>
                            <td>Transaction Date:</td>
                            <td><input type='date' id="Transaction_Date" name='Transaction_Date' class='form-control' value="` + getAldo() + `" required/></td>
                        </tr>

                        <tr>
                            <td>Transaction Time:</td>
                            <td><input type='time' id="Transaction_Time" name='Transaction_Time' class='form-control' value="` + getOras() + `" required/></td>
                        </tr>

                        <tr>
                            <td>Customer No:</td>
                            <td>
                                <input type='text' id="Customer_No" name='Customer_No' class='form-control' required />
                            </td>
                            <td>
                                <div id='search-customer' class='btn btn-primary pull-right m-b-15px search-customer-button'>
                                    <span class='glyphicon glyphicon-search'></span>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>Last Name:</td>
                            <td><input type='text' id="Last_Name" name='Last_Name' class='form-control' required /></td>
                        </tr>

                        <tr>
                            <td>First Name</td>
                            <td><input type='text' id="First_Name" name='First_Name' class='form-control' required /></td>
                        </tr>

                        <tr>
                            <td>Middle Name</td>
                            <td><input type='text' id="Middle_Name" name='Middle_Name' class='form-control' required /></td>
                        </tr>

                        <tr>
                            <td>Category</td>
                            <td>` + products_options_html + `</td>
                        </tr>

                        <tr>
                            <td>Unit Price:</td>
                            <td><input type='number' id="Price" min='1' name='Price' class='form-control' required /></td>
                        </tr>

                        <tr>
                            <td>Quantity:</td>
                            <td><input type='number' id="Quantity" min='1' name='Quantity' class='form-control' required /></td>
                        </tr>

                        <tr>
                            <td>Total Amount:</td>
                            <td><input type='number' id="Total_Amount" min='1' name='Total_Amount' class='form-control' required /></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>
                                <div id='compute-transactions' class='btn btn-primary compute-transaction-button'>
                                    <span class='glyphicon glyphicon-list'></span> Compute Amount
                                </div>
                                <button type='submit' class='btn btn-primary'>
                                    <span class='glyphicon glyphicon-plus'></span> Create Transaction
                                </button>
                            </td>
                        </tr>
                    </table>
                </form>`;

            $("#page-content").html(create_transaction_html);
            changePageTitle("Create Transaction");
        });
    });

    // submit form
    $(document).on('submit', '#create-transaction-form', function(){
        var form_data = JSON.stringify($(this).serializeObject());

        $.ajax({
            url: getUrl() + "transactions/create-rec-trans.php",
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

    // search customer
    $(document).on('click', '.search-customer-button', function(){
        var id = document.getElementById("Customer_No").value;
        $.getJSON(getUrl() + "customers/read-one-cust.php?id=" + id, function(data){
            document.getElementById("Last_Name").value   = data.Last_Name;
            document.getElementById("First_Name").value  = data.First_Name;
            document.getElementById("Middle_Name").value = data.Middle_Name;
        });
    });

    // change product - get price
    $(document).on('change', '.search-product-button', function(){
        var id = document.getElementById("Product_ID").value;
        $.getJSON(getUrl() + "products/read-one-prod.php?id=" + id, function(data){
            document.getElementById("Price").value = data.price;
        });
    });

    // compute total amount
    $(document).on('click', '.compute-transaction-button', function(){
        var dblPrice  = document.getElementById("Price").value;
        var intQty    = document.getElementById("Quantity").value;
        var dblAmount = dblPrice * intQty;
        document.getElementById("Total_Amount").value = dblAmount;
    });
});
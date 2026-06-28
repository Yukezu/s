$(document).ready(function(){
    $(document).on('click', '.read-one-transaction-button', function(){
        var id = $(this).attr('data-id');

        $.getJSON(getUrl() + "transactions/read-one-trans.php?id=" + id, function(data){
            var read_one_trans_html = `
                <div id='read-transactions' class='btn btn-primary pull-right m-b-15px read-transaction-button'>
                    <span class='glyphicon glyphicon-list'></span> Read Transactions
                </div>

                <table class='table table-bordered table-hover'>
                    <tr><td class='w-30-pct'>Transaction No</td><td>` + data.Transaction_No + `</td></tr>
                    <tr><td>Customer No</td><td>` + data.Customer_No + `</td></tr>
                    <tr><td>Customer Name</td><td>` + data.Last_Name + ", " + data.First_Name + " " + data.Middle_Name + `</td></tr>
                    <tr><td>Product</td><td>` + data.Product_Name + `</td></tr>
                    <tr><td>Quantity</td><td>` + data.Quantity + `</td></tr>
                    <tr><td>Total Amount</td><td>₱` + data.Total_Amount + `</td></tr>
                </table>`;

            $("#page-content").html(read_one_trans_html);
            changePageTitle("JDA Read One Transaction");
        });
    });
});
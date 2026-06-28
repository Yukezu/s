$(document).ready(function(){
    $(document).on('click', '.read-transaction-button', function(){
        showTransactionFirstPage();
    });

    $(document).on('click', '.pagination li', function(){
        var json_url = $(this).find('a').attr('data-page-transaction');
        showTransaction(json_url);
    });
});

function showTransactionFirstPage(){
    var json_url = getUrl() + "transactions/read-paging-trans.php";
    showTransaction(json_url);
}

function showTransaction(json_url){
    $.getJSON(json_url, function(data){
        readTransactionTemplate(data, "");
        changePageTitle("Read Transactions");
    });
}
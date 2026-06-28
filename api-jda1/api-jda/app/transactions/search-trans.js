$(document).ready(function(){
    $(document).on('submit', '#search-transaction-form', function(){
        var keywords = $(this).find(":input[name='keywords']").val();

        $.getJSON(getUrl() + "transactions/search-rec-trans.php?s=" + keywords, function(data){
            readTransactionTemplate(data, keywords);
            changePageTitle("Search transactions: " + keywords);
        });

        return false;
    });
});
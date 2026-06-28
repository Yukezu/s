$(document).ready(function(){
    $(document).on('click', '.delete-transaction-button', function(){
        var transaction_id = $(this).attr('data-id');

        bootbox.confirm({
            message: "<h4>Are you sure you want to delete this transaction?</h4>",
            buttons: {
                confirm: {
                    label: '<span class="glyphicon glyphicon-ok"></span> Yes',
                    className: 'btn-danger'
                },
                cancel: {
                    label: '<span class="glyphicon glyphicon-remove"></span> No',
                    className: 'btn-primary'
                }
            },
            callback: function (result) {
                if(result == true){
                    $.ajax({
                        url: getUrl() + "transactions/delete-rec-trans.php",
                        type: "POST",
                        dataType: 'json',
                        data: JSON.stringify({ id: transaction_id }),
                        success: function(result){
                            showTransactionFirstPage();
                        },
                        error: function(xhr, resp, text){
                            console.log(xhr, resp, text);
                        }
                    });
                }
            }
        });
    });
});
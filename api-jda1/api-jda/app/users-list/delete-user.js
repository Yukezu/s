$(document).ready(function(){
    $(document).on('click', '.delete-user-button-JDA', function(){
        var user_id = $(this).attr('data-id');

        bootbox.confirm({
            message: "<h4>Are you sure you want to delete this user?</h4>",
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
                        url: getUrl() + "users/delete-rec-user-jda.php",
                        type: "POST",
                        dataType: 'json',
                        data: JSON.stringify({ id: user_id }),
                        success: function(result){
                            showUsersFirstPageJDA();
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
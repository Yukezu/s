$(document).ready(function(){
    $(document).on('click', '.read-user-button-JDA', function(){
        showUsersFirstPageJDA();
    });

    $(document).on('click', '.pagination li', function(){
        var json_url = $(this).find('a').attr('data-page-user-jda');
        if(json_url){
            showUsersJDA(json_url);
        }
    });
});

function showUsersFirstPageJDA(){
    var json_url = getUrl() + "users/read-paging-user-jda.php";
    showUsersJDA(json_url);
}

function showUsersJDA(json_url){
    $.getJSON(json_url, function(data){
        readUsersTemplateJDA(data, "");
        changePageTitle("JDA Read Users");
    });
}
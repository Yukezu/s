$(document).ready(function(){
    $(document).on('submit', '#search-user-form-JDA', function(){
        var keywords = $(this).find(":input[name='keywords']").val();

        $.getJSON(getUrl() + "users/search-rec-user-jda.php?s=" + keywords, function(data){
            readUsersTemplateJDA(data, keywords);
            changePageTitle("JDA Search users: " + keywords);
        });

        return false;
    });
});
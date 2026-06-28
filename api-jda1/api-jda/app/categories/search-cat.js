$(document).ready(function(){
    $(document).on('submit', '#search-category-form', function(){
        var keywords = $(this).find(":input[name='keywords']").val();

        $.getJSON(getUrl() + "categories/search-rec-cat-jda.php?keywords=" + keywords, function(data){
            readCategoriesTemplate(data, keywords);
            changePageTitle("Search categories: " + keywords);
        });

        return false;
    });
});
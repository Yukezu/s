$(document).ready(function(){
    $(document).on('click', '.read-category-button', function(){
        showCategoriesFirstPage();
    });

    $(document).on('click', '.pagination li', function(){
        var json_url = $(this).find('a').attr('data-page-category');
        showCategories(json_url);
    });
});

function showCategoriesFirstPage(){
    var json_url = getUrl() + "categories/read-paging-cat-jda.php";
    showCategories(json_url);
}

function showCategories(json_url){
    $.getJSON(json_url, function(data){
        readCategoriesTemplate(data, "");
        changePageTitle("Read Categories");
    });
}
$(document).ready(function(){
    $(document).on('click', '.read-product-button', function(){
        showProductsFirstPage();
    });

    $(document).on('click', '.pagination li', function(){
        var json_url = $(this).find('a').attr('data-page-product');
        showProducts(json_url);
    });
});

function showProductsFirstPage(){
    var json_url = getUrl() + "products/read-paging-prod.php";
    showProducts(json_url);
}

function showProducts(json_url){
    $.getJSON(json_url, function(data){
        readProductsTemplate(data, "");
        changePageTitle("Read Products");
    });
}
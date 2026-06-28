$(document).ready(function(){
    var app_html=`
        <div class='container'>
            <h1 id='page-title'></h1>
            <div id='page-content'></div>
        </div>`;

    $("#app").html(app_html);
});

// change page title
function changePageTitle(page_title){
    $('#page-title').text(page_title);
    document.title = page_title;
}

// function to make form values to json format
$.fn.serializeObject = function()
{
    var o = {};
    var a = this.serializeArray();
    $.each(a, function() {
        if (o[this.name] !== undefined) {
            if (!o[this.name].push) {
                o[this.name] = [o[this.name]];
            }
            o[this.name].push(this.value || '');
        } else {
            o[this.name] = this.value || '';
        }
    });
    return o;
};

// GET URL helper - JDA
// SMARTERASP CLOUD (deployment) — jerome123-001-site1.btempurl.com
function getUrl(){
    return "http://jerome123-001-site1.btempurl.com/";
}

// LOCALHOST (PC/Laptop)
// function getUrl(){
//     return "http://localhost/module5-files/api-jda/";
// }

//GET SYSTEM DATE - JDA
function getAldo(){
    var date = new Date();
    var day = ("0" + date.getDate()).slice(-2);
    var month = ("0" + (date.getMonth() + 1)).slice(-2);
    var strDate = date.getFullYear() + "-" + month + "-" + day;
    return strDate;
}

//GET SYSTEM TIME - JDA
function getOras(){
    var date = new Date();
    var hours = date.getHours();
    hours = ("0" + hours).slice(-2);
    var minutes = date.getMinutes();
    minutes = ("0" + minutes).slice(-2);
    var seconds = date.getSeconds();
    seconds = ("0" + seconds).slice(-2);
    var strTime = hours + ':' + minutes + ':' + seconds;
    return strTime;
}
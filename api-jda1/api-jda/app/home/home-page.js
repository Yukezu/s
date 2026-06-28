$(document).ready(function(){
    showHomePage();
});

function showHomePage(){
    var home_page_html = `
        <main role='main'>
            <div class="container">
    <h1 class="display-3">Welcome to Our Online Shopping Website!</h1>
    <p class="lead">Your one-stop destination for convenient, fast, and secure online shopping.</p>
    <p style="text-align:justify">
        Browse a wide selection of products, explore different categories, and enjoy a smooth shopping experience. Our website allows customers to search for products, add items to their cart, and complete transactions with ease. Shop anytime, anywhere, with just a few clicks.
    </p>
    <p><strong>Developer:</strong> Jerome | <strong>Course:</strong> Integrative Programming and Technologies</p>
</div>
        </main>
        <footer class='container'>
            <p>&copy; 2026 Online Transaction Management System</p>
        </footer>`;

    $("#page-content").html(home_page_html);
    changePageTitle("OTMS - Home");
}
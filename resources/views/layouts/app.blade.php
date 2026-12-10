
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/blogs.svg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:700,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="{{ asset('css/blog.css') }}" rel="stylesheet">
</head>
<body id="top">
    
<div class="container-fluid">

    <div class="{{ request()->is('posts/*') ? 'border-0' : '' }}">
    <x-header />
</div>

    <x-navbar />

    @if (!request()->is('posts/*'))
    <x-featured />
@endif

    <main>
        @yield('content')
    </main>

    <x-footer />

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function updateHeaderCartCount() {
        let cartItems = JSON.parse(localStorage.getItem('shopCart')) || [];

        let totalItems = cartItems.reduce((total, item) => {
            return total + Number(item.quantity);
        }, 0);

        let headerCount = document.getElementById('headerCartCount');

        if (headerCount) {
            headerCount.innerText = totalItems;
        }
    }

    updateHeaderCartCount();

    window.addEventListener('storage', updateHeaderCartCount);
window.addEventListener('cartUpdated', updateHeaderCartCount);

});
</script>

</body>
</html>

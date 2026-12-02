<!-- 
<header class="blog-header py-3">
    <div class="d-flex align-items-center">

    
        <a class="blog-header-logo text-dark me-5 ms-3" href="/">
            <img src="{{ asset('images/blogs.svg') }}" alt="TechNotes Logo" height="60">
        </a>


        <nav class="d-flex align-items-center gap-3">
            <a href="/" class="header-link">Home</a>
            <a href="/about" class="header-link">About</a>
            <a href="/contact" class="header-link">Contact</a>
        </nav>

        

    </div>
</header> -->

<header class="py-3 {{ request()->is('posts/*') ? '' : 'border-bottom' }}">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between">

            <!-- Logo -->
            <a href="/" class="d-flex align-items-center text-decoration-none  ms-0">
                <img src="{{ asset('images/blogs.svg') }}"
                     alt="TechNotes Logo"
                     height="65">
            </a>

            <!-- Navigation -->
            <nav class="d-flex align-items-center gap-4">
                <a href="/" class="header-link text-decoration-none fw-semibold">
                    Home
                </a>

                <a href="/about" class="header-link text-decoration-none fw-semibold">
                    About
                </a>

                <a href="/contact" class="header-link text-decoration-none fw-semibold">
                    Contact
                </a>
            </nav>

        </div>
    </div>
</header>

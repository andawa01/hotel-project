<!DOCTYPE html>
<html lang="en">
<head>
    @include('home.css')
</head>

<body class="main-layout">

    <!-- loader -->
    <div class="loader_bg">
        <div class="loader">
            <img src="{{ asset('images/loading.gif') }}" alt="#">
        </div>
    </div>

    <!-- header -->
    <header>
        @include('home.header')
    </header>

    <!-- banner -->
    @include('home.slider')

    <!-- about -->
    @include('home.about')

    <!-- rooms -->
    @include('home.room')

    <!-- gallery -->
    @include('home.gallery')

    <!-- blog -->
    @include('home.blog')

    <!-- contact -->
    @include('home.contact')

    <!-- footer -->
    @include('home.footer')

</body>
</html>
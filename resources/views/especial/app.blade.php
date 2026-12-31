<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('partials.seo')
    <link rel="stylesheet" href="{{ url('css/cerinter-theme.css') }}">
    <link rel="icon" type="image/gif" href="{{ url('favicon.gif') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ url('favicon.ico') }}">

</head>


    <!-- Left side column. contains the logo and sidebar -->

<!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content">
            @yield('content')
        </section>
    </div>

</div>



@yield('third_party_scripts')

@stack('page_scripts')
</body>
</html>
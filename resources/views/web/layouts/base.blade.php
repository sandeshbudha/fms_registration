<!DOCTYPE html>
<html lang="en">
<head>
   @include('web.layouts.includes.head')
</head>

<body>

<!-- ====================== NAVBAR ====================== -->

@include('web.layouts.includes.navbar')

@yield('content')
<!-- ====================== FOOTER ====================== -->

@include('web.layouts.includes.footer')
</body>
</html>


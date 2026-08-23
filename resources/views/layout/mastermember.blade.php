<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'FAR KOPI')
    </title>

    <!-- Font Awesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}"
          rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}"
          rel="stylesheet">

    <style>

        html,
        body {
            margin: 0;
            padding: 0;
            background: #f8f9fc;
        }

        body {
            padding-bottom: 75px;
        }

        /* =========================
           HEADER MEMBER
        ========================= */

        .member-header {
            height: 65px;
            background: #ffffff;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 18px;

            box-shadow: 0 2px 10px rgba(0,0,0,.08);

            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand-member {
            display: flex;
            align-items: center;
        }

        .brand-member img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            margin-right: 8px;
        }

        .brand-member span {
            font-size: 19px;
            font-weight: 700;
            color: #222;
        }

        .header-icon {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #f1f3f9;

            color: #333;

            margin-left: 6px;
        }


        /* =========================
           CONTENT
        ========================= */

        .member-content {
            width: 100%;
            max-width: 900px;

            margin: auto;

            padding: 20px 15px;
        }


        /* =========================
           BOTTOM NAVIGATION
        ========================= */

        .member-bottom-nav {

            position: fixed;

            bottom: 0;
            left: 0;
            right: 0;

            height: 68px;

            background: #ffffff;

            display: flex;

            justify-content: space-around;
            align-items: center;

            box-shadow: 0 -3px 15px rgba(0,0,0,.10);

            z-index: 1050;
        }

        .member-bottom-nav a {

            flex: 1;

            text-align: center;

            color: #858796;

            text-decoration: none;

            font-size: 11px;

            padding-top: 7px;
        }

        .member-bottom-nav i {

            display: block;

            font-size: 19px;

            margin-bottom: 3px;
        }

        .member-bottom-nav a.active {

            color: #4e73df;

            font-weight: 600;
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 576px) {

            .member-content {
                padding: 15px 12px;
            }

            .member-header {
                padding: 0 12px;
            }

            .brand-member span {
                font-size: 17px;
            }

        }


        /* =========================
           DESKTOP
        ========================= */

        @media (min-width: 768px) {

            .member-content {
                padding-top: 30px;
            }

            .member-bottom-nav {

                max-width: 600px;

                left: 50%;

                transform: translateX(-50%);

                border-radius: 20px 20px 0 0;
            }

        }

    </style>

    @stack('styles')

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header class="member-header">

    <div class="brand-member">

<img 
    src="{{ asset('img/far-kopi-logo.png') }}" 
    alt="FAR KOPI"
    class="rounded-circle"
    width="60"
    height="60"
>
        <span>
            FAR KOPI
        </span>

    </div>


    <div class="d-flex">

        <a href="#"
           class="header-icon">

            <i class="fas fa-bell"></i>

        </a>


 <div class="dropdown">

    <a href="#"
       class="header-icon"
       id="userDropdown"
       role="button"
       data-toggle="dropdown"
       aria-haspopup="true"
       aria-expanded="false">

        <i class="fas fa-user"></i>

    </a>


    <div class="dropdown-menu dropdown-menu-right shadow"
         aria-labelledby="userDropdown">

        <!-- Profil -->

        <a class="dropdown-item"
           href="{{ route('profil') }}">

            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>

            Profil

        </a>


        <div class="dropdown-divider"></div>


        <!-- Logout -->

        <a class="dropdown-item"
           href="{{ route('login') }}"
          >

            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>

            Logout

        </a>

    </div>

</div>
    </div>

</header>


<!-- =========================
     CONTENT
========================= -->

<main class="member-content">

    @yield('content')

</main>


<!-- =========================
     BOTTOM NAVIGATION
========================= -->

<nav class="member-bottom-nav">

    <a href="{{ route('member2') }}"
       class="{{ request()->routeIs('member2') ? 'active' : '' }}">

        <i class="fas fa-home"></i>

        Home

    </a>


    <a href="{{route('reward')}}">

        <i class="fas fa-gift"></i>

        Reward

    </a>


    <a href="{{route('card')}}">

        <i class="fas fa-id-card"></i>

        Member Card

    </a>


    <a href="{{route('profil')}}">

        <i class="fas fa-user"></i>

        Akun

    </a>

</nav>


<!-- Bootstrap JS -->

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>

</html>
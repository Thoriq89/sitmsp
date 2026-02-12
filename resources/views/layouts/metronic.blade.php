<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('metronic/assets/media/logos/favicon.ico') }}"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700"/>
    <link href="{{ asset('metronic/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('metronic/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css"/>
    @stack('styles')
</head>
<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-toolbar-enabled="true" class="app-default">
<script>var defaultThemeMode="light";var themeMode;if(document.documentElement){if(document.documentElement.hasAttribute("data-theme-mode")){themeMode=document.documentElement.getAttribute("data-theme-mode")}else{if(localStorage.getItem("data-theme")!==null){themeMode=localStorage.getItem("data-theme")}else{themeMode=defaultThemeMode}}if(themeMode==="system"){themeMode=window.matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light"}document.documentElement.setAttribute("data-theme",themeMode)}</script>
<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
    <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
        <div id="kt_app_header" class="app-header">
            <div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
                <div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2">
                    <div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
                        <span class="svg-icon svg-icon-2 svg-icon-md-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z" fill="currentColor"/><path opacity="0.3" d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                </div>
                <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                    <a href="{{ url('/') }}" class="d-lg-none">
                        <img alt="Logo" src="{{ asset('metronic/assets/media/logos/default-small.svg') }}" class="h-30px"/>
                    </a>
                </div>
                <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper"></div>
            </div>
        </div>
        <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
            <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
                <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
                    <a href="{{ route('dashboard') }}">
                        <img alt="Logo" src="{{ asset('metronic/assets/media/logos/default-dark.svg') }}" class="h-25px app-sidebar-logo-default"/>
                        <img alt="Logo" src="{{ asset('metronic/assets/media/logos/default-small.svg') }}" class="h-20px app-sidebar-logo-minimize"/>
                    </a>
                    <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary body-bg h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
                        <span class="svg-icon svg-icon-2 rotate-180">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.5" d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z" fill="currentColor"/><path d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                </div>
                <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
                    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px">
                        <div class="menu menu-column menu-rounded menu-sub-indention px-3" id="kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
                            <div class="menu-item {{ request()->routeIs('dashboard') ? 'here' : '' }}">
                                <a class="menu-link" href="{{ route('dashboard') }}">
                                    <span class="menu-icon"><span class="svg-icon svg-icon-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/><rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/><rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/><rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/></svg></span></span>
                                    <span class="menu-title">Dashboard</span>
                                </a>
                            </div>
                            <div class="menu-item {{ request()->routeIs('departments.*') ? 'here' : '' }}">
                                <a class="menu-link" href="{{ route('departments.index') }}">
                                    <span class="menu-icon"><span class="svg-icon svg-icon-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.28548 15.0861C7.34303 15.0861 8.20548 14.2236 8.20548 13.1661C8.20548 12.1085 7.34303 11.2461 6.28548 11.2461C5.22793 11.2461 4.36548 12.1085 4.36548 13.1661C4.36548 14.2236 5.22793 15.0861 6.28548 15.0861Z" fill="currentColor"/><path opacity="0.3" d="M16.2855 15.0861C17.343 15.0861 18.2055 14.2236 18.2055 13.1661C18.2055 12.1085 17.343 11.2461 16.2855 11.2461C15.2279 11.2461 14.3655 12.1085 14.3655 13.1661C14.3655 14.2236 15.2279 15.0861 16.2855 15.0861Z" fill="currentColor"/><path opacity="0.3" d="M21 3H3C2.4 3 2 3.4 2 4V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 20V4C22 3.4 21.6 3 21 3ZM8 18C7.4 18 7 17.6 7 17V13C7 12.4 7.4 12 8 12C8.6 12 9 12.4 9 13V17C9 17.6 8.6 18 8 18ZM13 18C12.4 18 12 17.6 12 17V7C12 6.4 12.4 6 13 6C13.6 6 14 6.4 14 7V17C14 17.6 13.6 18 13 18ZM18 18C17.4 18 17 17.6 17 17V10C17 9.4 17.4 9 18 9C18.6 9 19 9.4 19 10V17C19 17.6 18.6 18 18 18Z" fill="currentColor"/></svg></span></span>
                                    <span class="menu-title">Departemen</span>
                                </a>
                            </div>
                            <div class="menu-item {{ request()->routeIs('employees.*') ? 'here' : '' }}">
                                <a class="menu-link" href="{{ route('employees.index') }}">
                                    <span class="menu-icon"><span class="svg-icon svg-icon-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 4C10.9 4 10 4.9 10 6C10 7.1 10.9 8 12 8C13.1 8 14 7.1 14 6C14 4.9 13.1 4 12 4ZM21 19V20H3V19C3 16.1 7 14 12 14C17 14 21 16.1 21 19Z" fill="currentColor"/></svg></span></span>
                                    <span class="menu-title">Karyawan</span>
                                </a>
                            </div>
                            <div class="menu-item {{ request()->routeIs('attendances.*') ? 'here' : '' }}">
                                <a class="menu-link" href="{{ route('attendances.index') }}">
                                    <span class="menu-icon"><span class="svg-icon svg-icon-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor"/><path d="M12 10C10.9 10 10 10.9 10 12C10 13.1 10.9 14 12 14C13.1 14 14 13.1 14 12C14 10.9 13.1 10 12 10Z" fill="currentColor"/><path d="M19 2H5C3.9 2 3 2.9 3 4V20C3 21.1 3.9 22 5 22H19C20.1 22 21 21.1 21 20V4C21 2.9 20.1 2 19 2ZM12 18C8.7 18 6 15.3 6 12C6 8.7 8.7 6 12 6C15.3 6 18 8.7 18 12C18 15.3 15.3 18 12 18Z" fill="currentColor"/></svg></span></span>
                                    <span class="menu-title">Absensi</span>
                                </a>
                            </div>
                            <div class="menu-item {{ request()->routeIs('leaves.*') ? 'here' : '' }}">
                                <a class="menu-link" href="{{ route('leaves.index') }}">
                                    <span class="menu-icon"><span class="svg-icon svg-icon-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor"/><path d="M12 18C11.4 18 11 17.6 11 17V13C11 12.4 11.4 12 12 12C12.6 12 13 12.4 13 13V17C13 17.6 12.6 18 12 18Z" fill="currentColor"/></svg></span></span>
                                    <span class="menu-title">Cuti</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="app-sidebar-footer flex-column-auto pt-2 pb-6 px-6" id="kt_app_sidebar_footer">
                    <span class="text-gray-600 fs-7 fw-semibold">SITMS HC</span>
                </div>
            </div>
            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                <div class="d-flex flex-column flex-column-fluid">
                    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">@yield('page_heading', 'Dashboard')</h1>
                                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                    <li class="breadcrumb-item text-muted"><a href="{{ route('dashboard') }}" class="text-muted text-hover-primary">Home</a></li>
                                    @hasSection('breadcrumb')
                                        <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
                                        @yield('breadcrumb')
                                    @endif
                                </ul>
                            </div>
                            <div class="d-flex align-items-center gap-2 gap-lg-3">
                                @yield('toolbar_actions')
                            </div>
                        </div>
                    </div>
                    <div id="kt_app_content" class="app-content flex-column-fluid">
                        <div id="kt_app_content_container" class="app-container container-fluid">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                                    <span class="svg-icon svg-icon-2hx text-success me-4"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.3" d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" fill="currentColor"/><path d="M16.768 9.43961C17.2068 8.99799 17.2068 8.30201 16.768 7.86039C16.3292 7.41877 15.6378 7.41877 15.199 7.86039L10.658 12.4396L8.801 10.5596C8.36219 10.118 7.67081 10.118 7.232 10.5596C6.79319 11.0012 6.79319 11.6972 7.232 12.1388L9.932 14.9396C10.3708 15.3812 11.0622 15.3812 11.501 14.9396L16.768 9.43961Z" fill="currentColor"/></svg></span>
                                    <span>{{ session('success') }}</span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                                    <span class="svg-icon svg-icon-2hx text-danger me-4"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.3" d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" fill="currentColor"/><path d="M12 10C11.4477 10 11 10.4477 11 11V17C11 17.5523 11.4477 18 12 18C12.5523 18 13 17.5523 13 17V11C13 10.4477 12.5523 10 12 10Z" fill="currentColor"/><path d="M12 8C12.5523 8 13 7.55228 13 7C13 6.44772 12.5523 6 12 6C11.4477 6 11 6.44772 11 7C11 7.55228 11.4477 8 12 8Z" fill="currentColor"/></svg></span>
                                    <span>{{ session('error') }}</span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('metronic/assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('metronic/assets/js/scripts.bundle.js') }}"></script>
@stack('scripts')
</body>
</html>

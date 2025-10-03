<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/public">
    <meta charset="utf-8">
    <title>Dashboard | Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
        content="A fully featured admin theme which can be used to build CRM, CMS, etc., Tailwind, TailwindCSS, Tailwind CSS 3"
        name="description">
    <meta content="Coderthemes" name="author">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('dashboard_assets/images/favicon.ico') }}">

    <!-- plugin css -->
    <link href="{{ asset('dashboard_assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet"
        type="text/css">

    <!-- App css -->
    <link href="{{ asset('dashboard_assets/css/app.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Icons css -->
    <link href="{{ asset('dashboard_assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Theme Config Js -->
    <script src="{{ asset('dashboard_assets/js/config.js') }}"></script>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>

<body>

    <div class="flex wrapper">

        <!-- Sidenav Menu -->
       @include('partials.user.sidebar')
        <!-- Sidenav Menu End  -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="page-content">

            <!-- Topbar Start -->
           @include('partials.user.topbar')
            <!-- Topbar End -->

            <main class="p-4">
                @yield('content')

               

                <div class="grid 2xl:grid-cols-5 lg:grid-cols-6 md:grid-cols-2 gap-6 mb-6">
                    <div class="2xl:col-span-1 lg:col-span-2">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex justify-between">
                                    <div class="grow overflow-hidden">
                                        <h5 class="text-base/3 text-gray-400 font-normal mt-0"
                                            title="Number of Customers">Customers</h5>
                                        <h3 class="text-2xl my-6">54,214</h3>
                                        <p class="text-gray-400 truncate">
                                            <span
                                                class="bg-success rounded-md text-xs px-1.5 py-0.5 text-white me-1"><i
                                                    class="ri-arrow-up-line"></i> 2,541</span>
                                            <span>Since last month</span>
                                        </p>
                                    </div>
                                    <div class="shrink">
                                        <div id="widget-customers" class="apex-charts" data-colors="#47ad77,#e3e9ee">
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end p-6-->
                        </div> <!-- end card-->
                    </div>

                    <div class="2xl:col-span-1 lg:col-span-2">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex justify-between">
                                    <div class="grow overflow-hidden">
                                        <h5 class="text-base/3 text-gray-400 font-normal mt-0"
                                            title="Number of Orders">Orders</h5>
                                        <h3 class="text-2xl my-6">7,543</h3>
                                        <p class="text-gray-400 truncate">
                                            <span class="bg-danger rounded-md text-xs px-1.5 py-0.5 text-white me-1"><i
                                                    class="ri-arrow-down-line"></i> 1.08%</span>
                                            <span>Since last month</span>
                                        </p>
                                    </div>
                                    <div id="widget-orders" class="apex-charts" data-colors="#3e60d5,#e3e9ee"></div>
                                </div>
                            </div> <!-- end p-6-->
                        </div> <!-- end card-->
                    </div>

                    <div class="2xl:col-span-1 lg:col-span-2">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex justify-between">
                                    <div class="grow overflow-hidden">
                                        <h5 class="text-base/3 text-gray-400 font-normal mt-0"
                                            title="Average Revenue">Revenue</h5>
                                        <h3 class="text-2xl my-6">$9,254</h3>
                                        <p class="text-gray-400 truncate">
                                            <span class="bg-danger rounded-md text-xs px-1.5 py-0.5 text-white me-1"><i
                                                    class="ri-arrow-down-line"></i> 7.00%</span>
                                            <span>Since last month</span>
                                        </p>
                                    </div>
                                    <div id="widget-revenue" class="apex-charts" data-colors="#16a7e9,#e3e9ee"></div>
                                </div>

                            </div> <!-- end p-6-->
                        </div> <!-- end card-->
                    </div>

                    <div class="2xl:col-span-1 lg:col-span-3">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex justify-between">
                                    <div class="grow overflow-hidden">
                                        <h5 class="text-base/3 text-gray-400 font-normal mt-0" title="Growth">Growth
                                        </h5>
                                        <h3 class="text-2xl my-6">+ 20.6%</h3>
                                        <p class="text-gray-400 truncate">
                                            <span
                                                class="bg-success rounded-md text-xs px-1.5 py-0.5 text-white me-1"><i
                                                    class="ri-arrow-up-line"></i> 4.87%</span>
                                            <span>Since last month</span>
                                        </p>
                                    </div>
                                    <div id="widget-growth" class="apex-charts" data-colors="#ffc35a,#e3e9ee"></div>
                                </div>

                            </div> <!-- end p-6-->
                        </div> <!-- end card-->
                    </div>

                    <div class="2xl:col-span-1 lg:col-span-3 md:col-span-2">
                        <div class="card">
                            <div class="p-6">
                                <div class="flex justify-between">
                                    <div class="grow overflow-hidden">
                                        <h5 class="text-base/3 text-gray-400 font-normal mt-0"
                                            title="Conversation Ration">Conversation</h5>
                                        <h3 class="text-2xl my-6">9.62%</h3>
                                        <p class="text-gray-400 truncate">
                                            <span
                                                class="bg-success rounded-md text-xs px-1.5 py-0.5 text-white me-1"><i
                                                    class="ri-arrow-up-line"></i> 3.07%</span>
                                            <span>Since last month</span>
                                        </p>
                                    </div>
                                    <div id="widget-conversation" class="apex-charts" data-colors="#f15776,#e3e9ee">
                                    </div>
                                </div>

                            </div> <!-- end p-6-->
                        </div> <!-- end card-->
                    </div>
                </div>

           

            <!-- Footer Start -->
            @include('partials.user.footer')
            <!-- Footer End -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>



    <!-- Plugin Js -->
    <script src="{{ asset('dashboard_assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/lucide/umd/lucide.min.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/%40frostui/tailwindcss/frostui.js') }}"></script>

    <!-- App Js -->
    <script src="{{ asset('dashboard_assets/js/app.js') }}"></script>

    <!-- Apex Charts js -->
    <script src="{{ asset('dashboard_assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <!-- Vector Map Js -->
    <script src="{{ asset('dashboard_assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ asset('dashboard_assets/libs/jsvectormap/maps/world.js') }}"></script>

    <!-- Dashboard App js -->
    <script src="{{ asset('dashboard_assets/js/pages/dashboard.js') }}"></script>

</body>

</html>
@php
    $menu_items = [
        [
            'title' => __('Dashboard'),
            'route' => route('dashboard'),
            'icon' => 'fa fa-fire',
            'child_items' => [],
        ], 
        [
            'title' => __('Booking'),
            'route' => '#',
            'icon' => 'fa fa-calendar',
            'child_items' => [
                [
                    'title' => __('Create booking'),
                    'route' => route('booking.create'),
                    'icon' => 'fa fa-glass'
                ], [
                    'title' => __('Booking listing'),
                    'route' => route('booking_management.index'),
                    'icon' => 'fa fa-glass'
                ]
            ],
        ], 
        [
            'title' => __('Bus driver management'),
            'route' => '#',
            'icon' => 'gi gi-old_man',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('bus-driver.index'),
                    'icon' => 'fa fa-glass'
                ], 
                [
                    'title' => __('Create bus type'),
                    'route' => route('bus-driver.create'),
                    'icon' => 'fa fa-glass'
                ]
            ],
        ], 
        [
            'title' => __('Location management'),
            'route' => route('locations.index'),
            'icon' => 'fa fa-location-arrow',
            'child_items' => [],
        ], [
            'title' => __('Bus type management'),
            'route' => '#',
            'icon' => 'fa fa-car',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('bus-types.index'),
                    'icon' => 'fa fa-glass'
                ], [
                    'title' => __('Create bus type'),
                    'route' => route('bus-types.create'),
                    'icon' => 'fa fa-glass'
                ]
            ],
        ], 
        [
            'title' => __('Buses managemet'),
            'route' => '#',
            'icon' => 'fa fa-car',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('bus.index'),
                    'icon' => 'fa fa-glass'
                ], [
                    'title' => __('Create bus type'),
                    'route' => route('bus.create'),
                    'icon' => 'fa fa-glass'
                ]
            ],
        ],
        [
            'title' => __('Holiday management'),
            'route' => '#',
            'icon' => 'fa fa-gamepad',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('holidays.index'),
                    'icon' => 'fa fa-glass'
                ], [
                    'title' => __('Create holiday'),
                    'route' => route('holidays.create'),
                    'icon' => 'fa fa-glass'
                ]
            ],
        ], [
            'title' => __('Route management'),
            'route' => '#',
            'icon' => 'fa fa-road',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('routes.index'),
                    'icon' => 'fa fa-glass'
                ], [
                    'title' => __('Create route'),
                    'route' => route('routes.create'),
                    'icon' => 'fa fa-glass'
                ], [
                    'title' => __('Route hours'),
                    'route' => route('route_hours.index'),
                    'icon' => 'fa fa-glass'
                ]
            ],
        ], [
            'title' => __('Customer management'),
            'route' => '#',
            'icon' => 'fa fa-user',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('customers.index'),
                    'icon' => 'fa fa-file-text'
                ], [
                    'title' => __('Create customer'),
                    'route' => route('customers.create'),
                    'icon' => 'fa fa-exclamation-triangle'
                ]
            ],
        ], [
            'title' => __('User management'),
            'route' => '#',
            'icon' => 'gi gi-old_man',
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('users.index'),
                    'icon' => 'fa fa-file-text'
                ], [
                    'title' => __('Create user'),
                    'route' => route('users.create'),
                    'icon' => 'fa fa-exclamation-triangle'
                ]
            ],
        ]
    ];
@endphp
<!-- Sidebar -->
<aside id="page-sidebar" class="collapse navbar-collapse navbar-main-collapse">
    <!-- Sidebar search -->
    <form id="sidebar-search" action="page_search_results.html" method="post">
        <div class="input-group">
            <input type="text" id="sidebar-search-term" name="sidebar-search-term" placeholder="Search..">
            <button><i class="fa fa-search"></i></button>
        </div>
    </form>
    <!-- END Sidebar search -->

    <!-- Primary Navigation -->
    <nav id="primary-nav">
        <ul>
            @foreach($menu_items as $menu_item)
                <li>
                    <a href="{{ $menu_item['route'] }}"><i class="{{ $menu_item['icon'] }}"></i>{{ $menu_item['title'] }}</a>
                    @if(!empty($menu_item['child_items']))
                        <ul>
                            @foreach($menu_item['child_items'] as $child_item)
                                <li>
                                    <a href="{{ $child_item['route'] }}"><i class="{{ $child_item['icon'] }}"></i>{{ $child_item['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
    <!-- END Primary Navigation -->

    <!-- Demo Theme Options -->
    <div id="theme-options" class="text-left visible-md visible-lg">
        <a href="javascript:void(0)" class="btn btn-theme-options"><i class="fa fa-cog"></i> Theme Options</a>
        <div id="theme-options-content">
            <h5>Color Themes</h5>
            <ul class="theme-colors clearfix">
                <li class="active">
                    <a href="javascript:void(0)" class="themed-background-default themed-border-default" data-theme="default" data-toggle="tooltip" title="Default"></a>
                </li>
                <li>
                    <a href="javascript:void(0)" class="themed-background-deepblue themed-border-deepblue" data-theme="css/themes/deepblue.css" data-toggle="tooltip" title="DeepBlue"></a>
                </li>
                <li>
                    <a href="javascript:void(0)" class="themed-background-deepwood themed-border-deepwood" data-theme="css/themes/deepwood.css" data-toggle="tooltip" title="DeepWood"></a>
                </li>
                <li>
                    <a href="javascript:void(0)" class="themed-background-deeppurple themed-border-deeppurple" data-theme="css/themes/deeppurple.css" data-toggle="tooltip" title="DeepPurple"></a>
                </li>
                <li>
                    <a href="javascript:void(0)" class="themed-background-deepgreen themed-border-deepgreen" data-theme="css/themes/deepgreen.css" data-toggle="tooltip" title="DeepGreen"></a>
                </li>
            </ul>
            <h5>Header</h5>
            <label id="topt-fixed-header-top" class="switch switch-success" data-toggle="tooltip" title="Top fixed header"><input type="checkbox"><span></span></label>
            <label id="topt-fixed-header-bottom" class="switch switch-success" data-toggle="tooltip" title="Bottom fixed header"><input type="checkbox"><span></span></label>
            <label id="topt-fixed-layout" class="switch switch-success" data-toggle="tooltip" title="Fixed layout (for large resolutions)"><input type="checkbox"><span></span></label>
        </div>
    </div>
    <!-- END Demo Theme Options -->
</aside>
<!-- END Sidebar -->

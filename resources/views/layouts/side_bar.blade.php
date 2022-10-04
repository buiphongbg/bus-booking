@php
    $menu_items =
    [
        [
            'title' => __('Dashboard'),
            'route' => route('dashboard'),
            'icon' => 'fa fa-fire',
            'section' => ['booking'],
            'child_items' => [],
        ],
        [
            'title' => __('Booking'),
            'route' => '#',
            'icon' => 'fa fa-calendar',
            'section' => ['booking', 'booking_management'],
            'child_items' => [
                [
                    'title' => __('Create booking'),
                    'route' => route('booking.create'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'booking'
                ],
                [
                    'title' => __('View/Print Form'),
                    'route' => route('booking'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'booking'
                ],
                [
                    'title' => __('Booking listing'),
                    'route' => route('booking_management.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'booking'
                ]
            ],
        ],
        [
            'title' => __('Invoices'),
            'route' => route('invoices.index'),
            'icon' => 'fa fa-fire',
            'section' => ['invoices'],
            'child_items' => [],
        ],
        [
            'title' => __('Bus Management'),
            'route' => '#',
            'icon' => 'gi gi-old_man',
            'section' => ['bus-driver', 'bus', 'bus-types', 'bus-orders'],
            'child_items' => [
                [
                    'title' => __('Bus Assign Management'),
                    'route' => route('booking.assign'),
                    'icon' => 'fa fa-first-order',
                    'routeName' => 'bus-driver'
                ],
                [
                    'title' => __('Bus Driver Listing'),
                    'route' => route('bus-driver.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus-driver'
                ],
                [
                    'title' => __('Lock/Unlock Bus'),
                    'route' => route('bus_orders.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus-orders'
                ],
                [
                    'title' => __('Bus Listing'),
                    'route' => route('bus.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus'
                ],
                [
                    'title' => __('Bus Type'),
                    'route' => route('bus-types.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus-types'
                ],

            ],
        ],

        [
            'title' => __('Routing & Location'),
            'route' => '#',
            'icon' => 'fa fa-road',
            'section' => ['route_hours','locations','routes'],
            'child_items' => [
                [
                    'title' => __('Route hours'),
                    'route' => route('route_hours.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'customers'
                ],
                [
                    'title' => __('Location Management'),
                    'route' => route('locations.index'),
                    'icon' => 'fa fa-location-arrow',
                    'routeName' => 'customers'
                ],
                [
                    'title' => __('Route Listing'),
                    'route' => route('routes.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'customers'
                ]

            ],
        ],

        [
            'title' => __('Holiday management'),
            'route' => '#',
            'icon' => 'fa fa-gamepad',
            'section' => ['holidays'],
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('holidays.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'holidays'
                ],
                [
                    'title' => __('Create holiday'),
                    'route' => route('holidays.create'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'holidays'
                ]
            ],
        ],

        [
            'title' => __('Customer management'),
            'route' => '#',
            'icon' => 'fa fa-user',
            'section' => ['customers'],
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('customers.index'),
                    'icon' => 'fa fa-file-text',
                    'routeName' => 'customers'
                ],
                [
                    'title' => __('Create customer'),
                    'route' => route('customers.create'),
                    'icon' => 'fa fa-exclamation-triangle',
                    'routeName' => 'customers'
                ]
            ],
        ],
        [
            'title' => __('User management'),
            'route' => '#',
            'icon' => 'gi gi-old_man',
            'section' => ['users'],
            'child_items' => [
                [
                    'title'     => __('Listing'),
                    'route'     => route('users.index'),
                    'icon'      => 'fa fa-file-text',
                    'routeName' => 'users'
                ], [
                    'title'     => __('Create user'),
                    'route'     => route('users.create'),
                    'icon'  => 'fa fa-exclamation-triangle',
                    'routeName' => 'users'
                ]
            ],
        ],
        [
            'title' => __('Report'),
            'route' => route('reports.index'),
            'icon' => 'gi gi-pie_chart',
            'section' => ['reports'],
            'child_items' => [],
        ],
        [
            'title' => __('Agent Report'),
            'route' => route('reports.by_agents'),
            'icon' => 'gi gi-pie_chart',
            'section' => ['reports'],
            'child_items' => [],
        ],
        [
            'title' => __('Roles Management'),
            'route' => route('roles.index'),
            'icon' => 'gi gi-group',
            'section' => ['roles'],
            'child_items' => [],
        ],
        [
            'title' => __('Employees Management'),
            'route' => route('agents.index'),
            'icon' => 'gi gi-user',
            'section' => ['agents'],
            'child_items' => [],
        ],
        [
            'title' => __('Settings'),
            'route' => route('settings.index'),
            'icon' => 'gi gi-settings',
            'section' => ['settings'],
            'child_items' => [],
        ],
        [
            'title' => __('Restrictions'),
            'route' => route('settings.restrictions'),
            'icon' => 'gi gi-ban',
            'section' => ['restrictions'],
            'child_items' => [],
        ],
        [
            'title' => __('Security & Access Limit'),
            'route' => route('settings.access_limit'),
            'icon' => 'gi gi-ban',
            'section' => ['access_limit'],
            'child_items' => [],
        ]
    ];
    $currentRoute = explode(".", Request::route()->getName());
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
                <li class="{{ in_array($currentRoute[0], $menu_item['section']) ? 'active' : '' }}">
                    <a href="{{ $menu_item['route'] }}"><i class="{{ $menu_item['icon'] }}"></i>{{ $menu_item['title'] }}</a>
                    @if(!empty($menu_item['child_items']))
                        <ul>
                            @foreach($menu_item['child_items'] as $child_item)
                                <li>
                                    <a href="{{ $child_item['route'] }}" class="{{ ($currentRoute[0] == $child_item['routeName']) ? 'active' : '' }}"><i class="{{ $child_item['icon'] }}"></i>{{ $child_item['title'] }}</a>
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

@php
    $menu_items =
    [
        [
            'title' => __('Dashboard'),
            'route' => route('dashboard'),
            'icon' => 'fa fa-fire',
            'section' => ['booking'],
            'permissions' => '',
            'child_items' => [],
        ],
        [
            'title' => __('Booking'),
            'route' => '#',
            'icon' => 'fa fa-calendar',
            'section' => ['booking', 'booking_management'],
            'permissions' => ['booking.create', 'booking_management.index', 'booking.index'],
            'child_items' => [
                [
                    'title' => __('Create booking'),
                    'route' => route('booking.create'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'booking',
                    'permissions' => 'booking.create'
                ],
                [
                    'title' => __('View/Print Form'),
                    'route' => route('booking'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'booking',
                    'permissions' => 'booking.index'
                ],
                [
                    'title' => __('Booking listing'),
                    'route' => route('booking_management.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'booking',
                    'permissions' => 'booking_management.index'
                ]
            ],
        ],
        [
            'title' => __('Invoices'),
            'route' => route('invoices.index'),
            'icon' => 'fa fa-fire',
            'section' => ['invoices'],
            'permissions' => 'invoices.index',
            'child_items' => [],
        ],
        [
            'title' => __('Bus Management'),
            'route' => '#',
            'icon' => 'gi gi-old_man',
            'section' => ['bus-driver', 'bus', 'bus-types', 'bus-orders'],
            'permissions' => ['booking.assign', 'bus-driver', 'bus-listing', 'bus_orders.index', 'bus-types'],
            'child_items' => [
                [
                    'title' => __('Bus Assignment'),
                    'route' => route('booking.bus_assign'),
                    'icon' => 'fa fa-first-order',
                    'routeName' => 'bus-driver',
                    'permissions' => 'booking.assign',
                ],
                [
                    'title' => __('Bus Driver Listing'),
                    'route' => route('bus-driver.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus-driver',
                    'permissions' => 'bus-driver',
                ],
                [
                    'title' => __('Lock/Unlock Bus'),
                    'route' => route('bus_orders.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus-orders',
                    'permissions' => 'bus_orders.index',
                ],
                [
                    'title' => __('Bus Listing'),
                    'route' => route('bus.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus',
                    'permissions' => 'bus-listing',
                ],
                [
                    'title' => __('Bus Type'),
                    'route' => route('bus-types.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'bus-types',
                    'permissions' => 'bus-types',
                ],

            ],
        ],

        [
            'title' => __('Routing & Location'),
            'route' => '#',
            'icon' => 'fa fa-road',
            'section' => ['route_hours','locations','routes'],
            'permissions' => ['route_hours', 'locations|routes'],
            'child_items' => [
                [
                    'title' => __('Route hours'),
                    'route' => route('route_hours.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'route_hours',
                    'permissions' => 'route_hours',
                ],
                [
                    'title' => __('Location Management'),
                    'route' => route('locations.index'),
                    'icon' => 'fa fa-location-arrow',
                    'routeName' => 'locations',
                    'permissions' => 'locations',
                ],
                [
                    'title' => __('Route Listing'),
                    'route' => route('routes.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'routes',
                    'permissions' => 'routes',
                ]

            ],
        ],

        [
            'title' => __('Holiday management'),
            'route' => '#',
            'icon' => 'fa fa-gamepad',
            'section' => ['holidays'],
            'permissions' => ['holidays.create', 'holidays.index'],
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('holidays.index'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'holidays',
                    'permissions' => 'holidays.index'
                ],
                [
                    'title' => __('Create holiday'),
                    'route' => route('holidays.create'),
                    'icon' => 'fa fa-glass',
                    'routeName' => 'holidays',
                    'permissions' => 'holidays.create'
                ]
            ],
        ],

        [
            'title' => __('Customer management'),
            'route' => '#',
            'icon' => 'fa fa-user',
            'section' => ['customers'],
            'permissions' => ['customers.create', 'customers.index'],
            'child_items' => [
                [
                    'title' => __('Listing'),
                    'route' => route('customers.index'),
                    'icon' => 'fa fa-file-text',
                    'routeName' => 'customers',
                    'permissions' => 'customers.index'
                ],
                [
                    'title' => __('Create customer'),
                    'route' => route('customers.create'),
                    'icon' => 'fa fa-exclamation-triangle',
                    'routeName' => 'customers',
                    'permissions' => 'customers.create'
                ]
            ],
        ],
        [
            'title' => __('User management'),
            'route' => '#',
            'icon' => 'gi gi-old_man',
            'section' => ['users'],
            'permissions' => ['users.index', 'users.create'],
            'child_items' => [
                [
                    'title'     => __('Listing'),
                    'route'     => route('users.index'),
                    'icon'      => 'fa fa-file-text',
                    'routeName' => 'users',
                    'permissions' => 'users.index'
                ], [
                    'title'     => __('Create user'),
                    'route'     => route('users.create'),
                    'icon'  => 'fa fa-exclamation-triangle',
                    'routeName' => 'users',
                    'permissions' => 'users.create'
                ]
            ],
        ],
        [
            'title' => __('Report'),
            'route' => route('reports.index'),
            'icon' => 'gi gi-pie_chart',
            'section' => ['reports'],
            'permissions' => 'reports.index',
            'child_items' => [
                [
                    'title'     => __('Report'),
                    'route'     => route('reports.index'),
                    'icon'      => 'gi gi-pie_chart',
                    'routeName' => 'reports',
                    'permissions' => 'reports.index'
                ], [
                    'title'     => __('Agent Report'),
                    'route'     => route('reports.by_agents'),
                    'icon'  => 'gi gi-pie_chart',
                    'routeName' => 'reports',
                    'permissions' => 'reports.agent'
                ]
            ],
        ],
        [
            'title' => __('Roles Management'),
            'route' => route('roles.index'),
            'icon' => 'gi gi-group',
            'section' => ['roles'],
            'permissions' => ['roles.create', 'roles.index'],
            'child_items' => [
                [
                    'title'     => __('Roles'),
                    'route'     => route('roles.index'),
                    'icon'      => 'gi gi-group',
                    'routeName' => 'roles',
                    'permissions' => 'roles.index'
                ], [
                    'title'     => __('Permissions'),
                    'route'     => route('roles.permissions'),
                    'icon'  => 'gi gi-group',
                    'routeName' => 'roles',
                    'permissions' => 'roles.index'
                ]
],
        ],
        [
            'title' => __('Employees Management'),
            'route' => route('agents.index'),
            'icon' => 'gi gi-user',
            'section' => ['agents'],
            'permissions' => ['agents.create', 'agents.index'],
            'child_items' => [],
        ],
        [
            'title' => __('Settings'),
            'route' => route('settings.index'),
            'icon' => 'gi gi-settings',
            'section' => ['settings'],
            'permissions' => 'settings.index',
            'child_items' => [
                [
                    'title'     => __('Settings'),
                    'route'     => route('settings.index'),
                    'icon'  => 'gi gi-settings',
                    'routeName' => 'settings',
                    'permissions' => 'settings.index'
                ],
                [
                    'title'     => __('Email template'),
                    'route'     => route('settings.email_template'),
                    'icon'  => 'gi gi-envelope',
                    'routeName' => 'settings',
                    'permissions' => 'settings.index'
                ],
                [
                    'title'     => __('Invoice template'),
                    'route'     => route('settings.invoice_template'),
                    'icon'  => 'gi gi-envelope',
                    'routeName' => 'settings',
                    'permissions' => 'settings.index'
                ]
            ],
        ],
        [
            'title' => __('Restrictions'),
            'route' => route('settings.restrictions'),
            'icon' => 'gi gi-ban',
            'section' => ['restrictions'],
            'permissions' => 'settings.restrictions',
            'child_items' => [],
        ],
        [
            'title' => __('Security & Access Limit'),
            'route' => route('settings.access_limit'),
            'icon' => 'gi gi-ban',
            'section' => ['access_limit'],
            'permissions' => 'settings.restrictions',
            'child_items' => [],
        ]
    ];
    $currentRoute = explode(".", Request::route()->getName());
@endphp
<!-- Sidebar -->
<aside id="page-sidebar" class="collapse navbar-collapse navbar-main-collapse">
    <!-- Primary Navigation -->
    @if(auth()->user())
        <nav id="primary-nav">
            <ul>
                @foreach($menu_items as $menu_item)
                    @if(empty($menu_item['permissions']) || auth()->user()->canany($menu_item['permissions']))
                        <li class="{{ in_array($currentRoute[0], $menu_item['section']) ? 'active' : '' }}">
                            <a href="{{ $menu_item['route'] }}"><i class="{{ $menu_item['icon'] }}"></i>{{ $menu_item['title'] }}</a>
                            @if(!empty($menu_item['child_items']))
                                <ul>
                                    @foreach($menu_item['child_items'] as $child_item)
                                        @if(empty($child_item['permissions']) || auth()->user()->canany($child_item['permissions']))
                                            <li>
                                                <a href="{{ $child_item['route'] }}" class="{{ ($currentRoute[0] == $child_item['routeName']) ? 'active' : '' }}"><i class="{{ $child_item['icon'] }}"></i>{{ $child_item['title'] }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    @endif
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

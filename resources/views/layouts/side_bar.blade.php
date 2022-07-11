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
            <li>
                <a href="{{ route('dashboard') }}" class="active"><i class="fa fa-fire"></i>Dashboard</a>
            </li>

            <li>
                <a href="{{ route('booking.create') }}"><i class="fa fa-glass"></i>Dat ve</a>
                <a href="{{ route('booking.index') }}"><i class="fa fa-glass"></i>Listing All</a>
            </li>

            @can('can bus_drivers')
            <li>
                <a href="page_ui_elements.html"><i class="fa fa-glass"></i>Bus Driver Management</a>
            </li>
            @endcan

            @can('can locations')
            <li>
                <a href="#"><i class="fa fa-th-list"></i>Location Management</a>
                <ul>
                    <li>
                        <a href="{{ route('locations.index') }}"><i class="fa fa-file-text"></i>Listing</a>
                    </li>
                    <li>
                        <a href="{{ route('locations.create') }}"><i class="fa fa-exclamation-triangle"></i>Create Location</a>
                    </li>
                </ul>
            </li>
            @endcan

            @can('can users')
            <li>
                <a href="#"><i class="fa fa-th-list"></i>User Management</a>
                <ul>
                    <li>
                        <a href="{{ route('users.index') }}"><i class="fa fa-file-text"></i>Listing</a>
                    </li>
                    <li>
                        <a href="{{ route('users.create') }}"><i class="fa fa-exclamation-triangle"></i>Create User</a>
                    </li>
                </ul>
            </li>
            @endcan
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

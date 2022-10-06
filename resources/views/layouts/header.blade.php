<header class="navbar navbar-inverse">
    <ul class="navbar-nav-custom pull-right hidden-md hidden-lg">
        <li class="divider-vertical"></li>
        <li>
            <a href="javascript:void(0)" data-toggle="collapse" data-target=".navbar-main-collapse">
                <i class="fa fa-bars"></i>
            </a>
        </li>
    </ul>

    <a href="/" class="navbar-brand"><img src="{{ asset('img/logo.png') }}" alt=" Travel" height="30"></a>

    <div id="loading" class="pull-left"><i class="fa fa-certificate fa-spin"></i></div>
    <ul id="widgets" class="navbar-nav-custom pull-right">
        <li class="divider-vertical"></li>
        <li id="rss-widget" class="dropdown dropdown-left-responsive">
            <a href="javascript:">v2.3.10</a>
        </li>
        <li class="divider-vertical"></li>
        <li class="dropdown dropdown-left-responsive">
            <a href="javascript:">{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }} ({{ config('app.timezone') }}</a>
        </li>
        <li class="divider-vertical"></li>
        <li id="twitter-widget" class="dropdown dropdown-left-responsive">
            <a>Hello, {{ \Illuminate\Support\Facades\Auth::user()->name ?? '' }}</a>
        </li>
        <li class="divider-vertical"></li>
        <li class="dropdown pull-right dropdown-user">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-lock"></i> Log out</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  @csrf
            </form>
        </li>
    </ul>
</header>

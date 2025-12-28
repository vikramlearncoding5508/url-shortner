<div class="col-md-2 bg-dark text-white min-vh-100 p-3">
    <ul class="nav flex-column">
        <li class="nav-item mb-2 {{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="nav-link text-white ">@lang('cruds.menus.dashboard')</a>
        </li>

        @if(auth('web')->user()->is_super_admin)
        <li class="nav-item mb-2 {{ request()->is('clients*') ? 'active' : '' }}">
            <a href="{{ route('clients.index') }}" class="nav-link text-white ">@lang('cruds.menus.client')</a>
        </li>
        @endif
        @if(auth()->user()->is_admin)
        <li class="nav-item mb-2 {{ request()->is('members*') ? 'active' : '' }}">
            <a href="{{ route('members.index') }}" class="nav-link text-white ">@lang('cruds.menus.member')</a>
        </li>
        @endif

        <li class="nav-item mb-2 {{ request()->is('short-urls*') ? 'active' : '' }}">
            <a href="{{ route('short-urls.index') }}" class="nav-link text-white ">@lang('cruds.menus.short_url')</a>
        </li>
        
        <li class="nav-item">
            <a href="{{ route('logout') }}" class="nav-link text-danger">@lang('cruds.menus.logout')</a>
        </li>
    </ul>
</div>
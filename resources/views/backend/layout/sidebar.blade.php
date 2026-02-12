<div class="sidebar-container">
    <div class="global-search">
        <div class="search-container">
            <input type="text" class="search-input" disabled placeholder="Search registrations...">
        </div>
    </div>
    <div><b>{{ get_option('app_name', 'ClickAttend') }}</b></div>
    <div class="sidebar-menu-wrapper">
    
        <ul class="sidebar-menu">
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-section-title">Overview</div>
                <div class="sidebar-menu-section-items">
                    <li class="{{ Route::is('backend.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('backend.dashboard') }}">
                            <span class="menu-icon">
                                <i class="fa-solid fa-house-user"></i>
                            </span>
                            <span class="menu-title">
                                Dashboard
                            </span>
                        </a>
                    </li>
                    @if (Auth::user()->hasPermission('registrations'))
                        <li
                            class="{{ Route::currentRouteName() &&
                            (Route::currentRouteName() == 'backend.registrations.index' ||
                                Route::currentRouteName() == 'backend.registrations.create' ||
                                Route::currentRouteName() == 'backend.registrations.edit')
                                ? 'active'
                                : '' }}">
                            <a href="{{ route('backend.registrations.index') }}">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-file-pen"></i>
                                </span>
                                <span class="menu-title">
                                    Registrations
                                </span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->hasPermission('registrations'))
                        <li
                            class="{{ Route::currentRouteName() &&
                            (Route::currentRouteName() == 'backend.memberships.index' ||
                                Route::currentRouteName() == 'backend.memberships.create' ||
                                Route::currentRouteName() == 'backend.memberships.edit')
                                ? 'active'
                                : '' }}">
                            <a href="{{ route('backend.memberships.index') }}">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-id-card-clip"></i>
                                </span>
                                <span class="menu-title">
                                    Memberships
                                </span>
                            </a>
                        </li>
                    @endif
                </div>
            </div>
            @if (Auth::user()->hasPermission('registrations-setup') ||
                    Auth::user()->hasPermission('registration-fees') ||
                    Auth::user()->hasPermission('registration-workshops') ||
                    Auth::user()->hasPermission('registration-emails') ||
                    Auth::user()->hasPermission('registration-settings'))
                <div class="sidebar-menu-section">
                    <div class="sidebar-menu-section-title">Registration Setup</div>
                    <div class="sidebar-menu-section-items">
                        @if (Auth::user()->hasPermission('registrations-setup'))
                            <li
                                class="{{ Route::currentRouteName() &&
                                (Route::currentRouteName() == 'backend.registrations.setup.index' ||
                                    Route::currentRouteName() == 'backend.registrations.setup.sections.create' ||
                                    Route::currentRouteName() == 'backend.registrations.setup.sections.edit' ||
                                    Route::currentRouteName() == 'backend.registrations.setup.sections.fields.create' ||
                                    Route::currentRouteName() == 'backend.registrations.setup.sections.fields.edit')
                                    ? 'active'
                                    : '' }}">
                                <a href="{{ route('backend.registrations.setup.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </span>
                                    <span class="menu-title">
                                        Registrations Setup
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('registrations-fees'))
                            <li
                                class="{{ Route::currentRouteName() &&
                                (Route::currentRouteName() == 'backend.registrations.fees.index' ||
                                    Route::currentRouteName() == 'backend.registrations.fees.create' ||
                                    Route::currentRouteName() == 'backend.registrations.fees.edit')
                                    ? 'active'
                                    : '' }}">
                                <a href="{{ route('backend.registrations.fees.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-filter-circle-dollar"></i>
                                    </span>
                                    <span class="menu-title">
                                        Registrations Fees
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('registrations-emails'))
                            <li
                                class="{{ Route::currentRouteName() && Route::currentRouteName() == 'backend.registrations.emails.index' ? 'active' : '' }}">
                                <a href="{{ route('backend.registrations.emails.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <span class="menu-title">
                                        Registrations Emails
                                    </span>
                                </a>
                            </li>
                            <li
                                class="{{ Route::currentRouteName() && Route::currentRouteName() == 'backend.memberships.emails.index' ? 'active' : '' }}">
                                <a href="{{ route('backend.memberships.emails.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <span class="menu-title">
                                        Memberships Emails
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('payment-methods'))
                            <li
                                class="{{ Route::currentRouteName() && Route::currentRouteName() == 'backend.paymentmethods.index' ? 'active' : '' }}">
                                <a href="{{ route('backend.paymentmethods.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-money-check-dollar"></i>
                                    </span>
                                    <span class="menu-title">
                                        Payment Methods
                                    </span>
                                </a>
                            </li>
                        @endif
                    </div>
                </div>
            @endif

            @if (Auth::user()->hasPermission('permissions') ||
                    Auth::user()->hasPermission('roles') ||
                    Auth::user()->hasPermission('user-view'))
                <div class="sidebar-menu-section">
                    <div class="sidebar-menu-section-title">Manage</div>
                    <div class="sidebar-menu-section-items">
                        @if (Auth::user()->hasPermission('permissions'))
                            <li
                                class="{{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.permissions') !== false ? 'active' : '' }}">
                                <a href="{{ route('backend.permissions.index') }}">
                                    <span class="menu-icon">
                                        <i class="fas fa-user-secret"></i>
                                    </span>
                                    <span class="menu-title">
                                        Permissions
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('roles'))
                            <li
                                class="{{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.roles') !== false ? 'active' : '' }}">
                                <a href="{{ route('backend.roles.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-users"></i>
                                    </span>
                                    <span class="menu-title">
                                        Roles
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('user-view'))
                            <li
                                class="{{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.user') !== false ? 'active' : '' }}">
                                <a href="{{ route('backend.users.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-user"></i>
                                    </span>
                                    <span class="menu-title">
                                        Users
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('settings-view'))
                            <li
                                class="{{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.settings') !== false ? 'active' : '' }}">
                                <a href="{{ route('backend.settings.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-gear"></i>
                                    </span>
                                    <span class="menu-title">
                                        Settings
                                    </span>
                                </a>
                            </li>
                        @endif
                    </div>
                </div>
            @endif
        </ul>
    </div>
</div>

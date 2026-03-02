<div class="sidebar-container">
    <div class="sidebar-header">
        <div class="sidebar-branding">
            <img class="sidebar-brand-logo sidebar-brand-logo-mf" src="/assets/images/all-logo-mf.png" alt="Minute Form">
        </div>
    </div>
    <div class="sidebar-menu-wrapper">
        <ul class="sidebar-menu">
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-section-title">Overview</div>
                <div class="sidebar-menu-section-items">
                    <li class="menu-item-dashboard {{ Route::is('backend.dashboard') ? 'active' : '' }}">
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
                        <li class="menu-item-registrations {{ Route::currentRouteName() &&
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
                    @if (Auth::user()->hasPermission('registrations') && module_active('membership'))
                        <li class="menu-item-memberships {{ Route::currentRouteName() &&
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
            @if (Auth::user()->hasPermission('permissions') ||
                    Auth::user()->hasPermission('roles') ||
                    Auth::user()->hasPermission('user-view') ||
                    Auth::user()->hasPermission('manage-modules') ||
                    Auth::user()->hasPermission('settings-view') ||
                    Auth::user()->hasPermission('payment-methods') ||
                    Auth::user()->hasPermission('registrations-setup') ||
                    Auth::user()->hasPermission('registrations-fees') ||
                    Auth::user()->hasPermission('registrations-emails') ||
                    Auth::user()->hasPermission('registration-settings'))
                @php
                    $registrationsManageVisible = Auth::user()->hasPermission('registrations-setup') ||
                        Auth::user()->hasPermission('registrations-fees') ||
                        Auth::user()->hasPermission('registrations-emails') ||
                        Auth::user()->hasPermission('registration-settings');

                    $registrationsManageActive = Route::currentRouteName() &&
                        (strpos(Route::currentRouteName(), 'backend.registrations.setup') !== false ||
                            strpos(Route::currentRouteName(), 'backend.registrations.fees') !== false ||
                            strpos(Route::currentRouteName(), 'backend.registrations.emails') !== false ||
                            strpos(Route::currentRouteName(), 'backend.registrations.settings') !== false);

                    $usersSectionActive = Route::currentRouteName() &&
                        (strpos(Route::currentRouteName(), 'backend.users') !== false ||
                            strpos(Route::currentRouteName(), 'backend.permissions') !== false ||
                            strpos(Route::currentRouteName(), 'backend.roles') !== false);
                @endphp
                <div class="sidebar-menu-section">
                    <div class="sidebar-menu-section-title">Manage</div>
                    <div class="sidebar-menu-section-items">
                        @if ($registrationsManageVisible)
                            <li class="sidebar-expandable menu-item-registration-tools">
                                <a class="{{ $registrationsManageActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                                    href="#registrationsManageSubmenu" role="button"
                                    aria-expanded="{{ $registrationsManageActive ? 'true' : 'false' }}"
                                    aria-controls="registrationsManageSubmenu">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </span>
                                    <span class="menu-title">
                                        Registrations
                                    </span>
                                    <span class="submenu-caret">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </span>
                                </a>
                                <ul class="sidebar-submenu collapse {{ $registrationsManageActive ? 'show' : '' }}"
                                    id="registrationsManageSubmenu">
                                    @if (Auth::user()->hasPermission('registrations-setup'))
                                        <li class="menu-item-registration-setup {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.registrations.setup') !== false ? 'active' : '' }}">
                                            <a href="{{ route('backend.registrations.setup.index') }}">
                                                <span class="menu-title">Registration Setup</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasPermission('registrations-fees'))
                                        <li class="menu-item-registration-fees {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.registrations.fees') !== false ? 'active' : '' }}">
                                            <a href="{{ route('backend.registrations.fees.index') }}">
                                                <span class="menu-title">Registration Fees</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasPermission('registration-settings'))
                                        <li class="menu-item-registration-settings {{ Route::currentRouteName() && Route::currentRouteName() == 'backend.registrations.settings' ? 'active' : '' }}">
                                            <a href="{{ route('backend.registrations.settings') }}">
                                                <span class="menu-title">Registration Settings</span>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('payment-methods'))
                            <li class="menu-item-payment-methods {{ Route::currentRouteName() && Route::currentRouteName() == 'backend.paymentmethods.index' ? 'active' : '' }}">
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
                        <li class="sidebar-expandable menu-item-users-root">
                            <a class="{{ $usersSectionActive ? '' : 'collapsed' }}" data-bs-toggle="collapse"
                                href="#usersManageSubmenu" role="button" aria-expanded="{{ $usersSectionActive ? 'true' : 'false' }}"
                                aria-controls="usersManageSubmenu">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                <span class="menu-title">
                                    Users
                                </span>
                                <span class="submenu-caret">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </a>
                            <ul class="sidebar-submenu collapse {{ $usersSectionActive ? 'show' : '' }}" id="usersManageSubmenu">
                                @if (Auth::user()->hasPermission('user-view'))
                                    <li class="menu-item-users {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.users') !== false ? 'active' : '' }}">
                                        <a href="{{ route('backend.users.index') }}">
                                            <span class="menu-title">Users</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Auth::user()->hasPermission('permissions'))
                                    <li class="menu-item-permissions {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.permissions') !== false ? 'active' : '' }}">
                                        <a href="{{ route('backend.permissions.index') }}">
                                            <span class="menu-title">Permissions</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Auth::user()->hasPermission('roles'))
                                    <li class="menu-item-roles {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.roles') !== false ? 'active' : '' }}">
                                        <a href="{{ route('backend.roles.index') }}">
                                            <span class="menu-title">Roles</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        @if (Auth::user()->hasPermission('manage-modules'))
                            <li class="menu-item-modules {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.modules') !== false ? 'active' : '' }}">
                                <a href="{{ route('backend.modules.index') }}">
                                    <span class="menu-icon">
                                        <i class="fa-solid fa-puzzle-piece"></i>
                                    </span>
                                    <span class="menu-title">
                                        Modules
                                    </span>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasPermission('settings-view'))
                            <li class="menu-item-settings {{ Route::currentRouteName() && strpos(Route::currentRouteName(), 'backend.settings') !== false ? 'active' : '' }}">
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
    <div class="sidebar-footer">
        <img class="sidebar-footer-logo" src="/assets/images/all-logo.png" alt="Allinclusive Just Work It">
    </div>
</div>
<button class="btn sidebar-toggle-btn" id="sidebarToggleBtn" type="button" aria-label="Toggle sidebar">
    <i class="fa-solid fa-angle-left"></i>
</button>

<div class="topbar-container">
    <div class="d-flex">
        <div class="branding">
        <img src="/assets/images/all-logo-mf.png" width="250" alt="">
        </div>
        <button class="btn" id="sidebarToggleBtn"><i class="fa-solid fa-bars"></i></button>
    </div>
    <div>
        <span>{{ Auth::user()->name }}</span>
        <form action="{{ route('backend.logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn"><i class="fa-solid fa-door-open"></i></button>
        </form>
    </div>

</div>

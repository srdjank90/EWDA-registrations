<div class="topbar-container">
    <div>
        <span>{{ Auth::user()->name }}</span>
        <form action="{{ route('backend.logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn"><i class="fa-solid fa-door-open"></i></button>
        </form>
    </div>

</div>

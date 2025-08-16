<header>
    <div class="dashboard-header">
        <nav class="navbar navbar-expand-lg bg-white fixed-top">
            <div class="d-flex justify-content-between w-100 align-items-center">
                <a class="h5 m-l-15 -bold p-2 pr-4 pt-3" href="{{ route("show.profile") }}" style="color: #0e095f;">{{ auth()->user()->name }}</a>

                <a class="h3 m-l-15 -bold p-2 pr-4" style="color: #0e095f;">سیستم رزرو</a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </div>
</header>

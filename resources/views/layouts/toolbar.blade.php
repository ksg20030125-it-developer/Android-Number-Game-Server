@if(Auth::check())
    <nav id="toolbar" class="bg-white">
        <div class="row no-gutters align-items-center flex-nowrap">

            <div class="col">

                <div class="row no-gutters align-items-center flex-nowrap">

                    <button type="button" class="toggle-aside-button btn btn-icon d-block d-lg-none" data-fuse-bar-toggle="aside">
                        <i class="icon icon-menu"></i>
                    </button>

                    <div class="toolbar-separator d-block d-lg-none"></div>

                </div>
            </div>

            <div class="col-auto">

                <div class="row no-gutters align-items-center justify-content-end">

                    <div class="user-menu-button dropdown">

                        <div class="dropdown-toggle ripple row align-items-center no-gutters px-2 px-sm-4" role="button" id="dropdownUserMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <div class="avatar-wrapper">
                                <img class="avatar" src="../assets/images/avatars/profile.jpg">
                                <i class="status text-green icon-checkbox-marked-circle s-4"></i>
                            </div>
                            <span class="username mx-3 d-none d-md-block">{{ strstr(Auth::user()->name, ' ', true) }}</span>
                        </div>

                        <div class="dropdown-menu" aria-labelledby="dropdownUserMenu">

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="row no-gutters align-items-center flex-nowrap">
                                    <i class="icon-logout"></i>
                                    <span class="px-3">Sair</span>
                                </div>
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
@endif
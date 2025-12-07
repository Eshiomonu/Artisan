<div class="sidemenu-body">
    <ul class="sidemenu-nav metisMenu h-100" id="sidemenu-nav" data-simplebar>
        <li class="nav-item {{Request::segment(2)  === "dashboard" ? "active" : ""}}">
            <a href="{{route('agent.dashboard')}}" class="nav-link">
                <span class="icon"><i class="ri-home-line"></i></span>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        {{--        @if(\App\Models\AgentLinks::where("agent_id", Auth::user()->id)->value("partnership") == "Recruitment Agency")--}}
        {{--            <li class="nav-item {{Request::segment(2)  === "jobx" ? "active" : ""}}">--}}
        {{--                <a href="{{route('agent.jobs')}}" class="nav-link">--}}
        {{--                    <span class="icon"><i class="ri-briefcase-line"></i></span>--}}
        {{--                    <span class="menu-title">Jobs</span>--}}
        {{--                </a>--}}
        {{--            </li>--}}
        {{--        @endif--}}

        <li class="nav-item {{Request::segment(2)  === "candidates" ? "active" : ""}}">
            <a href="{{route('agent.candidates')}}" class="nav-link">
                <span class="icon"><i class="ri-group-fill"></i></span>
                <span class="menu-title">Candidates</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(2)  === "profile" ? "active" : ""}}">
            <a href="{{route('agent.profile')}}" class="nav-link">
                <span class="icon"><i class="ri-user-settings-line"></i></span>
                <span class="menu-title">Update Profile </span>
            </a>
        </li>


        <li class="nav-item">
            <a href="{{route('account.logout')}}" class="nav-link">
                <span class="icon"><i class="ri-logout-circle-r-line"></i></span>
                <span class="menu-title">Logout</span>
            </a>
        </li>

    </ul>
</div>

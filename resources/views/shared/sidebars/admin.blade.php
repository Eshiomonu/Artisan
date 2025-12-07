<div class="sidemenu-body">
    <ul class="sidemenu-nav metisMenu h-100" id="sidemenu-nav" data-simplebar>
        <li class="nav-item {{Request::segment(3)  === "dashboard" ? "active" : ""}}">

            <a href="{{route('admin.home')}}" class="nav-link">
                <span class="icon"><i class="ri-home-line"></i></span>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(3)  === "partnerships" ? "active" : ""}}">
            <a href="{{route('admin.agents')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Partnerships</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "candidates/all" ? "active" : ""}}">
            <a href="{{route('screened-candidate.field-recruiters')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">FR Candidate Job Update</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "candidates/all" ? "active" : ""}}">
            <a href="{{route('screened-candidate.all')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Candidates Job Update</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "candidates-by-referral" ? "active" : ""}}">
            <a href="{{route('admin.candidate-by-referral')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Artisan Reg. By Referral</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "reviews" ? "active" : ""}}">
            <a href="{{route('admin.candidate.reviews')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Reviews</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "candidate" ? "active" : ""}}">
            <a href="{{route('admin.candidate.endorsed')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Endorsed Candidates</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "review" ? "active" : ""}}">
            <a href="{{route('admin.employer.review.add')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Add Review</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "survey-report" ? "active" : ""}}">
            <a href="{{route('admin.employer.survey')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Survey Response</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "user" ? "active" : ""}}">
            <a href="{{route('admin.employer.skill-assessment')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Update Candidate Skill Assessment</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "candidate" ? "active" : ""}}">
            <a href="{{route('admin.message.contactus')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Contact Us Messages</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "bank-transfer-payment" ? "active" : ""}}">
            <a href="{{route('admin.invoices')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Payments</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "user" ? "active" : ""}}">
            <a href="{{route('admin.client.request')}}" class="nav-link">
                <span class="icon"><i class="ri-git-pull-request-line"></i></span>
                <span class="menu-title">Client Requests</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "user" ? "active" : ""}}">
            <a href="{{route('admin.user.mgt')}}" class="nav-link">
                <span class="icon"><i class="ri-user-line"></i></span>
                <span class="menu-title">Artisan Management</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "user" ? "active" : ""}}">
            <a href="{{route('admin.candidates.screened')}}" class="nav-link">
                <span class="icon"><i class="ri-user-line"></i></span>
                <span class="menu-title">Screened Candidates</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(3)  === "user" ? "active" : ""}}">
            <a href="{{route('admin.user.search-artisan')}}" class="nav-link">
                <span class="icon"><i class="ri-search-2-line"></i></span>
                <span class="menu-title">Search for Artisan</span>
            </a>
        </li>  <li class="nav-item {{Request::segment(3)  === "user" ? "active" : ""}}">
            <a href="{{route('admin.user.skill-assessment')}}" class="nav-link">
                <span class="icon"><i class="ri-add-line"></i></span>
                <span class="menu-title">Skill Assessments</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(3)  === "employer" ? "active" : ""}}">
            <a href="{{route('admin.employer.mgt')}}" class="nav-link">
                <span class="icon"><i class="ri-user-follow-fill"></i></span>
                <span class="menu-title">Employer Management</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(2)  === "jobs" ? "active" : ""}}">
            <a href="{{route('employer.job.index')}}" class="nav-link">
                <span class="icon"><i class="ri-medal-fill"></i></span>
                <span class="menu-title">Employer Jobs </span>
            </a>
        </li>


        <li class="nav-item {{Request::segment(4)  === "applicant" ? "active" : ""}}">
            <a href="{{route('admin.user.business.applicant')}}" class="nav-link">
                <span class="icon"><i class="ri-briefcase-2-fill"></i></span>
                <span class="menu-title">All Applicant</span>
            </a>
        </li>


        <li class="nav-item {{Request::segment(4)  === "business" ? "active" : ""}}">
            <a href="{{route('admin.user.business.category')}}" class="nav-link">
                <span class="icon"><i class="ri-file-list-2-fill"></i></span>
                <span class="menu-title">Business Category</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(4)  === "business" ? "active" : ""}}">
            <a href="{{route('admin.request.merge')}}" class="nav-link">
                <span class="icon"><i class="ri-file-list-2-fill"></i></span>
                <span class="menu-title">Assign Candidate</span>
            </a>
        </li>


        <li class="nav-item {{Request::segment(4)  === "locations" ? "active" : ""}}">
            <a href="{{route('admin.user.locations')}}" class="nav-link">
                <span class="icon"><i class="ri-map-pin-2-line"></i></span>
                <span class="menu-title">Locations</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{route('admin.user.message')}}" class="nav-link">
                <span class="icon"><i class="ri-chat-1-line"></i></span>
                <span class="menu-title">Messages</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(4)  === "change-password" ? "active" : ""}}">
            <a href="{{route('admin.user.password')}}" class="nav-link">
                <span class="icon"><i class="ri-lock-line"></i></span>
                <span class="menu-title">Change Password</span>
            </a>
        </li>


        <li class="nav-item {{Request::segment(4)  === "photo" ? "active" : ""}}">
            <a href="{{route('admin.profile.photo')}}" class="nav-link">
                <span class="icon"><i class="ri-folder-user-line"></i></span>
                <span class="menu-title">Update Profile Picture</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(4)  === "profile" ? "active" : ""}}">
            <a href="{{route('admin.user.profile')}}" class="nav-link">
                <span class="icon"><i class="ri-user-line"></i></span>
                <span class="menu-title">View Profile</span>
            </a>
        </li>

        <li class="nav-item {{Request::segment(4)  === "profile" ? "active" : ""}}">
            <a href="{{route('admin.addQuestion')}}" class="nav-link">
                <span class="icon"><i class="ri-questionnaire-fill"></i></span>
                <span class="menu-title">Add Question</span>
            </a>
        </li>
        <li class="nav-item {{Request::segment(4)  === "profile" ? "active" : ""}}">
            <a href="{{route('admin.questions')}}" class="nav-link">
                <span class="icon"><i class="ri-file-list-2-fill"></i></span>
                <span class="menu-title">Questions</span>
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

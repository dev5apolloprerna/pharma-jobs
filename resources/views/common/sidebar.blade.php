<?php
if (auth()->user()) {
    $roleid = auth()->user()->role_id;
} else {
    $roleid = Auth::guard('web_employees')->user()->role_id;
}
?>
<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu"></span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link @if (request()->routeIs('home')) {{ 'active' }} @endif"
                        href="{{ route('home') }}">
                        <i class="mdi mdi-speedometer"></i>
                        <span data-key="t-dashboards">Dashboards</span>
                    </a>
                </li>
                @if ($roleid == '1' && $roleid != '2')
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarMore" data-bs-toggle="collapse" role="button"
                            aria-expanded="true" aria-controls="sidebarMore">
                            <i class="fa fa-list text-white"></i>Master Entry </a>
                        <div class="menu-dropdown collapse show" id="sidebarMore" style="">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.clients.index') }}"
                                        class="nav-link {{ request()->is('admin/clients*') ? 'active' : '' }}">
                                        <i class="fas fa-user"></i>
                                        <span>Clients</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('our_team.index') }}"
                                        class="nav-link {{ request()->is('admin/our_team*') ? 'active' : '' }}">
                                        <i class="fas fa-users"></i>
                                        <span>Our Team</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.functions.index') }}"
                                        class="nav-link {{ request()->is('admin/functions*') ? 'active' : '' }}">
                                        <i class="fas fa-briefcase"></i>
                                        <span>Functions</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.specialtymaster.index') }}"
                                        class="nav-link {{ request()->is('admin/specialtymaster*') ? 'active' : '' }}">
                                        <i class="fas fa-user-tie"></i>
                                        <span>Service Master</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.sectormaster.index') }}"
                                        class="nav-link {{ request()->is('admin/sectormaster*') ? 'active' : '' }}">
                                        <i class="fas fa-layer-group"></i>
                                        <span>Sector Master</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.blogs.index') }}"
                            class="nav-link {{ request()->is('admin/blog*') ? 'active' : '' }}">
                            <i class="fas fa-blog"></i>
                            <span>Blog</span>
                        </a>
                    </li>
                    {{--  <li class="nav-item">
                        <a href="{{ route('admin.specialtymaster.index') }}" class="nav-link {{ request()->is('admin/specialtymaster*') ? 'active' : '' }}">
                            <i class="fas fa-user-tie"></i>
                            <span>Service Master</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.sectormaster.index') }}"
                           class="nav-link {{ request()->is('admin/sectormaster*') ? 'active' : '' }}">
                            <i class="fas fa-layer-group"></i>
                            <span>Sector Master</span>
                        </a>
                    </li>  --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarMore" data-bs-toggle="collapse" role="button"
                            aria-expanded="true" aria-controls="sidebarMore">
                            <i class="fa fa-list text-white"></i>Jobs Management</a>
                        <div class="menu-dropdown collapse show" id="sidebarMore" style="">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.job_applications.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.job_applications.*') ? 'active  text-primary' : '' }}">
                                        <i class="fa fa-file-alt me-2"></i> Applied Jobs
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.jobs.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.jobs.*') ? 'active  text-primary' : '' }}">
                                        <i class="fa fa-clipboard-list me-2"></i> Career
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.job-seekers.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.job-seekers.*') ? 'active  text-primary' : '' }}">
                                        <i class="fa fa-user-tie me-2"></i>
                                        <span>Job Seekers</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.employee_inquiry.index') }}"
                                        class="nav-link {{ request()->routeIs('admin.employee_inquiry.*') ? 'active fw-bold text-primary' : '' }}">
                                        <i class="fa fa-clipboard-list me-2"></i> Employee Inquiries
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>


                    <!-- <li class="nav-item">
                        <a class="nav-link menu-link @if (request()->routeIs('metaData.index')) {{ 'active' }} @endif"
                            href="{{ route('metaData.index') }}">
                            <i class="fa-solid fa-list"></i>
                            <span data-key="t-dashboards">Meta Data</span>
                        </a>
                    </li>  -->
                    <li class="nav-item">
                        <a class="nav-link menu-link @if (request()->routeIs('pages.index')) {{ 'active' }} @endif"
                            href="{{ route('pages.index') }}">
                            <i class="fa-solid fa-list"></i>
                            <span data-key="t-dashboards">Pages</span>
                        </a>
                    </li>
                     <li class="nav-item">
                                    <a class="nav-link menu-link @if (request()->routeIs('admin.inquiries.index')) {{ 'active' }} @endif"
                                        href="{{ route('admin.inquiries.index') }}">
                                        <i class="fa fa-inbox me-2"></i>
                                        <span data-key="t-dashboards">Inquiry</span>
                                    </a>
                    <!--            </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarMore" data-bs-toggle="collapse" role="button"
                            aria-expanded="true" aria-controls="sidebarMore">
                            <i class="fa fa-list text-white"></i>Inquiries</a>
                        <div class="menu-dropdown collapse show" id="sidebarMore" style="">
                            <ul class="nav nav-sm flex-column">
                               
                                

                            </ul>
                        </div>
                    </li>-->
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>

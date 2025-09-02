<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Meditation</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Header
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOne"
            aria-expanded="true" aria-controls="collapseOne">
            <i class="fas fa-fw fa-images"></i>
            <span>Top Header</span>
        </a>
        <div id="collapseOne" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('admin.header.edit') }}">Update Header</a>
            </div>
        </div>
    </li>

        <!-- BANNER MAIN Heading -->
        <div class="sidebar-heading">
            Main Heading
        </div>

        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTen"
                aria-expanded="true" aria-controls="#collapse11">
                <i class="fas fa-fw fa-images"></i>
                <span>Section Headings</span>
            </a>
            <div id="collapseTen" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('main_headings.edit') }}">Update Main Heading</a>
                </div>
            </div>
        </li>

    <hr class="sidebar-divider">
     <!-- Heading -->
     <div class="sidebar-heading">
        Banner Section
    </div>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-blog"></i>
            <span>Banner</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('admin.edit_banner1') }}">Update Banner 1</a>
                <a class="collapse-item" href="{{ route('admin.edit.workshop') }}">Update Workshop</a>
                <a class="collapse-item" href="{{ route('admin.banner3.list') }}">Update Banner 3</a>
                <a class="collapse-item" href="{{ route('admin.banner4.create') }}">Update Banner 4</a>
                <a class="collapse-item" href="{{ route('admin.banner5.edit') }}">Update Banner 5</a>
                <a class="collapse-item" href="{{ route('admin.banner6.edit') }}">Update Banner 6</a>
                <a class="collapse-item" href="{{ route('admin.banner7.edit') }}">Update Banner 7</a>
                <a class="collapse-item" href="{{ route('admin.banner8.list') }}">Update Banner 8</a>
                <a class="collapse-item" href="{{ route('admin.edit.mentor') }}">Update Mentor</a>

            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSeven"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-blog"></i>
            <span>Bonus</span>
        </a>
        <div id="collapseSeven" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('bonuses.all') }}">All Bonus</a>
                <a class="collapse-item" href="{{ route('bonuses.create') }}">Create Bonus</a>
            </div>
        </div>
    </li>



    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Feedback
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFour"
            aria-expanded="true" aria-controls="collapseFour">
            <i class="fas fa-fw fa-users"></i>
            <span>Testimonials</span>
        </a>
        <div id="collapseFour" class="collapse" aria-labelledby="collapseFour" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('testimonials.index') }}">All Testimonials</a>
                <a class="collapse-item" href="{{ route('testimonials.create') }}">Create Testimonial</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Utilities Collapse Menu -->

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        business
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-building"></i> <span>Business</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('payment.list') }}">Payment List</a>
                <a class="collapse-item" href="{{ route('enquiry.list') }}">Enquiry List</a>
                <a class="collapse-item" href="#">Send Reminder</a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Setting
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSetting"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-cog"></i> <span>Settings</span>
        </a>
        <div id="collapseSetting" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('setprice') }}">Update Price</a>
                <a class="collapse-item" href="{{ route('whatsapp.setting') }}">Update Whatsapp Link</a>
                <a class="collapse-item" href="{{ route('payment.setting') }}">Payment Settings </a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>



</ul>

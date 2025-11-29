<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="" class="brand-link">
        <span class="brand-text font-weight-light">Kredit Motor</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="/marketing" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Home</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/marketing/vehiclebrand" class="nav-link">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Data Merek Kendaraan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/marketing/vehicle" class="nav-link">
                        <i class="nav-icon fas fa-motorcycle"></i>
                        <p>Data Kendaraan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/marketing/creditrequest" class="nav-link">
                        <i class="nav-icon fas fa-file-signature"></i>
                        <p>Data Pengajuan Kredit</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/marketing/credit" class="nav-link">
                        <i class="nav-icon fas fa-money-check-alt"></i>
                        <p>Data Kredit</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/marketing/pengiriman" class="nav-link">
                        <i class="nav-icon fas fa-money-check-alt"></i>
                        <p>Data Pengiriman</p>
                    </a>
                </li>


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

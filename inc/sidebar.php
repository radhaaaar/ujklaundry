<aside class="left-sidebar">
  <!-- Sidebar scroll-->
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between">
      <a href="./index.html" class="text-nowrap logo-img">
        <img src="../assets/images/logos/logo-light.svg" alt="" />
      </a>
      <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
        <i class="ti ti-x fs-8"></i>
      </div>
    </div>
    <!-- Sidebar navigation-->
    <?php if ($_SESSION['id_level'] == 7): ?>
      <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
        <ul id="sidebarnav">
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
            <span class="hide-menu">Home</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="?pg=dashboard" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
            <span class="hide-menu">Master Data</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="?pg=user" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">User</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="?pg=customer" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:danger-circle-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">Customer</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="?pg=level" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:danger-circle-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">Level</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="?pg=paket" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:bookmark-square-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">Packet</span>
            </a>
          </li>
        <?php endif ?>
        <?php if ($_SESSION['id_level'] == 7 or $_SESSION['id_level'] == 8): ?>
          <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
            <span class="hide-menu">Transaction</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link" href="?pg=trans-order" aria-expanded="false">
              <span>
                <iconify-icon icon="solar:file-text-bold-duotone" class="fs-6"></iconify-icon>
              </span>
              <span class="hide-menu">Transaction</span>
            </a>
          </li>
      
        <?php endif ?>
        <?php if ($_SESSION['id_level'] == 7 or $_SESSION['id_level'] == 8 or $_SESSION['id_level'] == 9) ?>
        <li class="sidebar-item">
          <a class="sidebar-link" href="?pg=laporan" aria-expanded="false">
            <span>
              <iconify-icon icon="solar:file-text-bold-duotone" class="fs-6"></iconify-icon>
            </span>
            <span class="hide-menu">Laporan</span>
          </a>
        </li>
        </ul>

      </nav>
      <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>



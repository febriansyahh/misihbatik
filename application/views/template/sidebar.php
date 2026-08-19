  <?php
    $route = $this->uri->segment(1);
    $subs = $this->uri->segment(2);
    $home = $route == '' ? 'active' : '';
    $cart = $route == 'cart' ? 'active' : '';
    $user = $route == 'user' ? 'active' : '';
    $product = $subs == 'product' ? 'active' : '';
    $setup = $subs == 'setup' ? 'active' : '';
    $berita = $subs == 'berita' ? 'active' : '';
    $respon = $subs == 'responden' ? 'active' : '';
    $cus = $subs == 'customer' ? 'active' : '';
    $order = $subs == 'order' ? 'active' : '';
    $reporta = $subs == 'transaksi' ? 'active' : '';
    $reportb = $subs == 'checkout' ? 'active' : '';
    $reportc = $subs == 'penjualan' ? 'active' : '';
    ?>
  <!-- Sidebar Start -->
  <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
          <div class="brand-logo d-flex align-items-center justify-content-between">
              <a href="<?= site_url('home') ?>" class="text-nowrap logo-img">
                  <img src="<?= base_url('assets/core/images/logos/logo.png') ?>" width="180" alt="" />
              </a>
              <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                  <i class="ti ti-x fs-8"></i>
              </div>
          </div>
          <!-- Sidebar navigation-->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
              <ul id="sidebarnav">
                  <li class="nav-small-cap">
                      <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                      <span class="hide-menu">Homes</span>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $home ?>" href="<?= site_url('home') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-layout-dashboard"></i>
                          </span>
                          <span class="hide-menu">Dashboard</span>
                      </a>
                  </li>
                  <li class="nav-small-cap">
                      <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                      <span class="hide-menu">Menu Lainnya</span>
                  </li>
                  <li class="sidebar-item ">
                      <a class="sidebar-link <?= $cus ?>" href="<?= site_url('core/customer') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-user "></i>
                          </span>
                          <span class="hide-menu">Customer</span>
                      </a>
                  </li>
                  <li class="sidebar-item ">
                      <a class="sidebar-link <?= $order ?>" href="<?= site_url('core/order') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-receipt "></i>
                          </span>
                          <span class="hide-menu">Pesanan</span>
                      </a>
                  </li>
                  <li class="sidebar-item ">
                      <a class="sidebar-link <?= $cart ?>" href="<?= site_url('core/cart') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-shopping-cart "></i>
                          </span>
                          <span class="hide-menu">Keranjang</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $product ?>" href="<?= site_url('core/product') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-file-description"></i>
                          </span>
                          <span class="hide-menu">Produk</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $user ?>" href="<?= site_url('user') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-article"></i>
                          </span>
                          <span class="hide-menu">Setting User</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $setup ?>" href="<?= site_url('core/setup/frontpage') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-typography"></i>
                          </span>
                          <span class="hide-menu">Halaman Depan</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $berita ?>" href="<?= site_url('core/berita') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-cards"></i>
                          </span>
                          <span class="hide-menu">Berita</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $respon ?>" href="<?= site_url('core/responden') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-user"></i>
                          </span>
                          <span class="hide-menu">Responden</span>
                      </a>
                  </li>
                   <li class="nav-small-cap">
                      <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                      <span class="hide-menu">Laporan</span>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $reporta ?>" href="<?= site_url('report/transaksi') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-files"></i>
                          </span>
                          <span class="hide-menu">Transaksi Produk</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $reportb ?>" href="<?= site_url('report/checkout') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-file"></i>
                          </span>
                          <span class="hide-menu">Produk Terjual</span>
                      </a>
                  </li>
                  <li class="sidebar-item">
                      <a class="sidebar-link <?= $reportc ?>" href="<?= site_url('report/penjualan') ?>" aria-expanded="false">
                          <span>
                              <i class="ti ti-files"></i>
                          </span>
                          <span class="hide-menu">Laporan Penjualan</span>
                      </a>
                  </li>
              </ul>

          </nav>
          <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
  </aside>
  <!--  Sidebar End -->
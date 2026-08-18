<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <?php
                    $on = cartnonclear();
                    $color  = $on > 0 ? 'danger' : 'warning';

                    ?>
                    <a href="javascript:void(0);" data-bs-toggle="dropdown" style="margin-right: 20px; " class="btn btn-danger position-relative btn-sm" data-bs-toggle="tooltip" data-bs-offset="0,4" data-bs-placement="top" title="Notifikasi">
                        <i class="fa fa-cart-plus fa-lg"></i>
                        <?php
                        if ($on > 0) {
                            echo '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                 ' . $on . ' </span>';
                        }
                        ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="<?= site_url('core/cart') ?>">
                                <span class="d-flex align-items-center align-middle">
                                    <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                                    <span class="flex-grow-1 align-middle" style="margin-right: 10px">Follow Up Check Out</span>
                                    <?php
                                    if ($on > 0) {
                                    ?>
                                        <span class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20"><?= $on ?></span>
                                    <?php
                                    }
                                    ?>
                                </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <a href="<?= base_url() ?>" target="_blank" class="btn btn-warning">Kembali Ke Laman</a>
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= base_url('assets/core/images/profile/user-1.jpg') ?>" alt="" width="35" height="35" class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                        <div class="message-body">
                            <!-- <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                                <i class="ti ti-user fs-6"></i>
                                <p class="mb-0 fs-3">My Profile</p>
                            </a> -->
                            <a href="<?= site_url('login/logout') ?>" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>
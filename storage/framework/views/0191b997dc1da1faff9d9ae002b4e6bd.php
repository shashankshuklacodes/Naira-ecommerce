<div class="left-side-bar">
    <div class="brand-logo">
        <a href="<?php echo e(route('admin.dashboard')); ?>" style="text-decoration: none;">
            <h1 style="font-weight: 700; color: black; margin: 0; display: flex; align-items: center; gap: 4px;">
                E <span style="color: red;">-COM</span>
            </h1>
        </a>
        <div class="close-sidebar" data-toggle="left-sidebar-close">
            <i class="ion-close-round"></i>
        </div>
    </div>


    <div class="menu-block customscroll">
        <div class="sidebar-menu">
            <ul id="accordion-menu">

                <!-- Dashboard -->
                <li>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="dropdown-toggle no-arrow">
                        <span class="micon bi bi-speedometer2"></span>
                        <span class="mtext">Dashboard</span>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle">
                        <span class="micon bi bi-house"></span><span class="mtext">Home Page</span>
                    </a>
                    <ul class="submenu">
                        <li><a href="<?php echo e(route('admin.banner_slider')); ?>">Banner Slider</a></li>
                        <li><a href="<?php echo e(route('admin.on_trend_picks')); ?>">On-Trend Picks</a></li>
                        <li><a href="<?php echo e(route('admin.men_section')); ?>">Men Banner</a></li>
                        <li><a href="<?php echo e(route('admin.women_section')); ?>">Women Banner</a></li>
                        <li><a href="<?php echo e(route('admin.footer')); ?>">Footer</a></li>
                    </ul>
                </li>


                <!-- Category -->
                <li>
                    <a href="<?php echo e(route('admin.categories.index')); ?>" class="dropdown-toggle no-arrow">
                        <span class="micon bi bi-grid-1x2"></span>
                        <span class="mtext">Category</span>
                    </a>
                </li>

                <!-- Sub Category -->
                <li>
                    <a href="<?php echo e(route('admin.subcategories.index')); ?>" class="dropdown-toggle no-arrow">
                        <span class="micon bi bi-diagram-3"></span>
                        <span class="mtext">Sub Category</span>
                    </a>
                </li>

                <!-- Inner Category -->
                <li>
                    <a href="<?php echo e(route('admin.innercategories.index')); ?>" class="dropdown-toggle no-arrow">
                        <span class="micon bi bi-diagram-2"></span>
                        <span class="mtext">Inner Category</span>
                    </a>
                </li>

                <!-- Product -->
                <li>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="dropdown-toggle no-arrow">
                        <span class="micon bi bi-box-seam"></span>
                        <span class="mtext">Product</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.order.index')); ?>" class="dropdown-toggle no-arrow">
                        <span class="micon bi bi-box-seam"></span>
                        <span class="mtext">Orders</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

</div>
<div class="mobile-menu-overlay"></div>
<?php /**PATH C:\PROJECTS\zen-x\resources\views/adminLayouts/a-sidebar-menu.blade.php ENDPATH**/ ?>
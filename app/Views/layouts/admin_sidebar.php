<aside class="sidebar position-fixed start-0 top-0 bottom-0 shadow-sm" style="width: 260px; background: #ffffff; z-index: 1000; padding-top: 20px;">
    <div class="px-3 py-4">
        
        <div class="d-flex justify-content-center mb-4">
            <div class="logo-wrapper" style="width: 80px; height: 80px; overflow: hidden; position: relative; border-radius: 50%; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                <img src="<?= base_url('assets/img/logo.png') ?>" 
                     alt="ECP Logo" 
                     style="width: 100%; height: 100%; object-fit: cover; transform: scale(2.2); position: absolute;">
            </div>
        </div>

        <div class="list-group list-group-flush">
            
            <a href="<?= base_url('admin/dashboard') ?>" 
               class="list-group-item list-group-item-action border-0 py-3 rounded-3 mb-1 <?= (url_is('admin/dashboard')) ? 'bg-primary text-white shadow-sm' : 'text-muted' ?>">
                <i class="bi bi-grid-fill me-3"></i> Dashboard
            </a>

            <a href="<?= base_url('admin/faculty-management') ?>" 
               class="list-group-item list-group-item-action border-0 py-3 rounded-3 mb-1 <?= (url_is('admin/faculty-management*')) ? 'bg-primary text-white shadow-sm' : 'text-muted' ?>">
                <i class="bi bi-people-fill me-3"></i> Faculty Management
            </a>

            <a href="<?= base_url('admin/event-approvals') ?>" 
               class="list-group-item list-group-item-action border-0 py-3 rounded-3 mb-1 <?= (url_is('admin/event-approvals*')) ? 'bg-primary text-white shadow-sm' : 'text-muted' ?>">
                <i class="bi bi-calendar-event-fill me-3"></i> Event Approvals
            </a>

            <a href="<?= base_url('admin/settings') ?>" 
               class="list-group-item list-group-item-action border-0 py-3 rounded-3 mb-1 <?= (url_is('admin/settings*')) ? 'bg-primary text-white shadow-sm' : 'text-muted' ?>">
                <i class="bi bi-sliders me-3"></i> System Settings
            </a>

            <a href="<?= base_url('admin/profile') ?>" 
               class="list-group-item list-group-item-action border-0 py-3 rounded-3 mb-1 <?= (url_is('admin/profile*')) ? 'bg-primary text-white shadow-sm' : 'text-muted' ?>">
                <i class="bi bi-person-bounding-box me-3"></i> My Profile
            </a>

            <hr class="my-3 text-light"> 
            <a href="<?= base_url('admin/logout') ?>" 
               class="list-group-item list-group-item-action border-0 py-3 rounded-3 text-danger">
                <i class="bi bi-power me-3"></i> Logout
            </a>

        </div>
    </div>
</aside>

<style>
    .sidebar { border-right: 1px solid #f1f3f5; }
    .list-group-item { 
        transition: all 0.3s ease; 
        font-weight: 500;
        display: flex;
        align-items: center;
    }
    .list-group-item:hover {
        background-color: #f0f7ff;
        color: #0d6efd !important;
        transform: translateX(5px);
    }
    .list-group-item.bg-primary {
        background-color: #0d6efd !important;
        border-color: #0d6efd !important;
    }
    .list-group-item.bg-primary:hover {
        color: white !important;
        transform: none;
    }
</style>
<?= $this->include('layouts/user_header') ?>

<style>
    /* Dark Mode Global Variables */
    [data-theme='dark'] {
        --bg-body: #121212;
        --card-bg: #1e1e1e;
        --text-color: #ffffff;
        --input-bg: #2d2d2d;
        --border-color: #333333;
    }
    
    body { background-color: var(--bg-body, #f8fafc); color: var(--text-color, #1e293b); transition: 0.3s; }
    .card-theme { background: var(--card-bg, #ffffff) !important; color: var(--text-color) !important; border: 1px solid var(--border-color, #eee) !important; }
    .form-control { background: var(--input-bg, #fff); color: var(--text-color); border-color: var(--border-color); }
    .form-control:focus { background: var(--input-bg); color: var(--text-color); }
</style>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden card-theme">
                <div class="row g-0">
                    <div class="col-md-4 text-center p-4 border-end bg-opacity-10 bg-primary">
                        <img id="imagePreview" src="https://i.pravatar.cc/150" class="rounded-circle shadow mb-3" width="120" style="border: 3px solid #0052cc;">
                        <h5 class="fw-bold">My Profile</h5>
                        <input type="file" id="imgInput" class="form-control form-control-sm mt-2">
                    </div>
                    <div class="col-md-8 p-4">
                        <h3 class="fw-bold mb-4 text-primary">Settings</h3>
                        
                        <form action="<?= site_url('user/up_profile') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone</label>
                                    <input type="text" class="form-control" value="+91 9876543210">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Bio</label>
                                    <textarea name="bio" class="form-control" rows="2"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-danger">Appearance Theme</label>
                                    <select id="themeSelector" class="form-select border-danger shadow-sm">
                                        <option value="light">☀️ Light Mode</option>
                                        <option value="dark">🌙 Dark Mode</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-2">SAVE DATA CHANGES</button>
                                    <button type="button" onclick="applyTheme()" class="btn btn-dark w-100 fw-bold py-2">APPLY THEME GLOBALLY</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function applyTheme() {
        const theme = document.getElementById('themeSelector').value;
        localStorage.setItem('site_theme', theme);
        
        if(theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        alert("Theme updated across website!");
    }
    
    // Set selection on load
    document.getElementById('themeSelector').value = localStorage.getItem('site_theme') || 'light';
</script>

<?= $this->include('layouts/user_footer') ?>
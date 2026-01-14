<form action="<?= site_url('user/up_profile') ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label>Bio</label>
        <textarea name="bio" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-tech w-100">SAVE CHANGES</button>
</form>
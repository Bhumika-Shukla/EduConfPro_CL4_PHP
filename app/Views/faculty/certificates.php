<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Pinyon+Script&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    :root {
        --royal-blue: #002D80;
        --soft-blue: #eef2f7;
        --sidebar-width: 260px;
        --input-focus: #0061ff;
        --cert-navy: #001f3f;
        --cert-gold: #c5a059;
        --cert-dark-gold: #996515;
    }
    
    body { background-color: #f4f7fa; margin: 0; font-family: 'Montserrat', sans-serif; }
    .wrapper { display: flex; min-height: 100vh; }
    .main-wrapper { flex: 1; margin-left: var(--sidebar-width); display: flex; flex-direction: column; min-width: 0; transition: all 0.3s; }
    .content-area { flex: 1; padding: 1rem 2rem; }
    .page-header { background: white; padding: 1rem 2rem; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
    .form-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid rgba(0,0,0,0.02); }
    .form-label { font-weight: 600; color: var(--royal-blue); font-size: 0.8rem; text-transform: uppercase; margin-bottom: 0.5rem; display: block; letter-spacing: 0.5px; }
    .form-control-custom { width: 100%; padding: 10px 15px; font-size: 0.9rem; border: 1.5px solid #dce4ec; border-radius: 10px; background-color: #fcfdfe; transition: all 0.3s ease; color: #333; }
    .form-control-custom:focus { outline: none; border-color: var(--input-focus); background-color: #fff; box-shadow: 0 0 0 4px rgba(0, 97, 255, 0.1); }
    .btn-issue { background: linear-gradient(135deg, #0061ff 0%, #60efff 100%); border: none; color: white; font-weight: 600; padding: 12px 30px; border-radius: 10px; transition: 0.3s; cursor: pointer; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; box-shadow: 0 4px 15px rgba(0, 97, 255, 0.2); }

    /* PREVIEW STYLES - Exact match to student view */
    .preview-container {
        position: sticky;
        top: 20px;
        background: #ddd;
        padding: 10px;
        border-radius: 15px;
        transform: scale(0.6); /* Scaling down to fit the sidebar */
        transform-origin: top left;
        width: 1123px; /* Actual A4 width */
        height: 794px;
        margin-bottom: -300px; /* Adjusting for the scale */
    }

    .cert-outer-border { width: 1123px; height: 794px; padding: 30px; background: var(--cert-navy); box-sizing: border-box; }
    .cert-inner-border {
        width: 100%; height: 100%; background: #fffaf0; 
        border: 5px double var(--cert-gold); position: relative;
        padding: 40px 60px; text-align: center; box-sizing: border-box;
        display: flex; flex-direction: column; justify-content: space-between;
    }
    .cert-recipient { font-family: 'Pinyon Script', cursive; font-size: 70px; color: var(--cert-dark-gold); margin: 10px 0; line-height: 1.1; }
    .cert-footer { display: flex; justify-content: space-between; align-items: flex-end; }
    .signature-line { border-top: 2px solid var(--cert-navy); margin-top: 5px; padding-top: 8px; width: 200px; }
    .seal-container { position: absolute; bottom: 120px; left: 65px; width: 110px; height: 110px; opacity: 0.9; }

    @media (max-width: 992px) { .main-wrapper { margin-left: 0; } .preview-container { transform: scale(0.3); } }
</style>

<div class="wrapper">
    <?= view('layouts/faculty_sidebar') ?>

    <div class="main-wrapper">
        <div class="content-area">
            <div class="page-header d-flex justify-content-between align-items-center animate__animated animate__fadeInDown">
                <div>
                    <h2 class="fw-bold mb-0" style="color: var(--royal-blue); font-size: 1.4rem;">Certificate Studio</h2>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">Professional design tools for student recognition.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-5">
                    <div class="form-card animate__animated animate__fadeInLeft">
                        <form id="certForm">
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Student Full Name</label>
                                    <input type="text" id="in-name" name="student_name" class="form-control-custom" placeholder="e.g. Rahul Sharma" required oninput="updatePreview()">
                                </div>
                                
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Student Phone Number</label>
                                    <input type="text" id="in-phone" name="student_phone" class="form-control-custom" placeholder="e.g. 9876543210" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category</label>
                                    <select id="in-type" name="category" class="form-control-custom" onchange="updatePreview()">
                                        <option value="Workshop">Workshop</option>
                                        <option value="Seminar">Seminar</option>
                                        <option value="Tech Summit">Tech Summit</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Issue Date</label>
                                    <input type="date" id="in-date" name="issue_date" class="form-control-custom" value="<?= date('Y-m-d') ?>" oninput="updatePreview()">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Event Name</label>
                                    <input type="text" id="in-event" name="event_name" class="form-control-custom" placeholder="e.g. AI Mastery 2026" oninput="updatePreview()">
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea id="in-desc" name="description" class="form-control-custom" rows="3" oninput="updatePreview()">For the successful completion of the training.</textarea>
                                </div>

                                <div class="col-md-12 text-start pt-2">
                                    <button type="submit" class="btn btn-issue">
                                        <i class="fas fa-paper-plane me-2"></i> Publish Certificate
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7">
                    <h6 class="text-muted fw-bold mb-3"><i class="fas fa-eye me-2"></i>LIVE PREVIEW</h6>
                    <div class="preview-container shadow-lg">
                        <div class="cert-outer-border">
                            <div class="cert-inner-border">
                                <div class="cert-content">
                                    <div style="font-family:'Cinzel'; color:var(--cert-navy); font-weight:700; font-size:20px;">EDUCONFPRO ACADEMY</div>
                                    <div style="font-family:'Cinzel'; font-size:55px; color:var(--cert-navy); margin-top:10px; border-bottom:3px solid var(--cert-gold); display:inline-block; padding:0 30px;">CERTIFICATE</div>
                                    <p style="margin-top:5px; text-transform:uppercase; letter-spacing:5px; font-weight:bold; color:#666; font-size:12px;">OF ACHIEVEMENT</p>
                                    
                                    <p style="margin-top:25px; font-style:italic; font-size:18px; color:#444;">This is to certify that</p>
                                    <div class="cert-recipient" id="pv-name">Student Name</div>
                                    
                                    <div style="font-size: 19px; line-height: 1.5; max-width: 850px; margin: 0 auto; color: #333;">
                                        For participating in <strong><span id="pv-event">Event Name</span></strong>, <span id="pv-desc">For the successful completion of the training.</span>
                                    </div>
                                </div>

                                <div class="cert-footer">
                                    <div class="text-start">
                                        <div style="width:75px; height:75px; background:#eee; border:1px solid #ddd; display:flex; align-items:center; justify-content:center; font-size:10px; color:#999;">QR CODE</div>
                                        <p style="margin:0; font-size:10px; font-weight:bold; color:var(--cert-navy);">SCAN TO VERIFY</p>
                                    </div>

                                    <div class="d-flex gap-5">
                                        <div class="text-center">
                                            <div style="font-family:'Pinyon Script'; font-size:28px; color:var(--cert-navy); height:35px;">EduConfPro Admin</div>
                                            <div class="signature-line"></div>
                                            <p style="margin:0; font-size:12px; font-weight:bold; color:var(--cert-navy);">HEAD OF EDUCATION</p>
                                        </div>

                                        <div class="text-center">
                                            <div id="pv-date" style="font-weight:bold; height:35px; display:flex; align-items:flex-end; justify-content:center; font-size:16px;"><?= date('d-m-Y') ?></div>
                                            <div class="signature-line"></div>
                                            <p style="margin:0; font-size:12px; font-weight:bold; color:var(--cert-navy);">DATE ISSUED</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="seal-container">
                                    <svg viewBox="0 0 100 100">
                                        <circle cx="50" cy="50" r="45" fill="#c5a059" />
                                        <circle cx="50" cy="50" r="38" fill="none" stroke="white" stroke-width="0.5" stroke-dasharray="2" />
                                        <text x="50%" y="45%" text-anchor="middle" fill="white" font-size="8" font-family="Cinzel" font-weight="bold">OFFICIAL</text>
                                        <text x="50%" y="58%" text-anchor="middle" fill="white" font-size="8" font-family="Cinzel" font-weight="bold">SEAL</text>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="mt-auto">
            <?= view('layouts/faculty_footer') ?>
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function updatePreview() {
        // Sync Name
        document.getElementById('pv-name').innerText = document.getElementById('in-name').value || "Student Name";
        
        // Sync Event
        document.getElementById('pv-event').innerText = document.getElementById('in-event').value || "Event Name";
        
        // Sync Description
        document.getElementById('pv-desc').innerText = document.getElementById('in-desc').value || "Description text goes here...";
        
        // Sync Date
        const dateVal = document.getElementById('in-date').value;
        if(dateVal) {
            const d = new Date(dateVal);
            const formatted = ("0" + d.getDate()).slice(-2) + "-" + ("0" + (d.getMonth() + 1)).slice(-2) + "-" + d.getFullYear();
            document.getElementById('pv-date').innerText = formatted;
        }
    }

    $('#certForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '<?= base_url('faculty/certificate/publish') ?>',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                alert('Certificate Published Successfully!');
                $('#certForm')[0].reset();
                updatePreview(); // Reset preview
            },
            error: function() {
                alert('Error publishing certificate.');
            }
        });
    });
</script>
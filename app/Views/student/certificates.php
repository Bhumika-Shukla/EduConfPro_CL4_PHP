<?= view('layouts/student_header') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Pinyon+Script&family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
    :root {
        --cert-navy: #001f3f;
        --cert-gold: #c5a059;
        --cert-dark-gold: #996515;
    }

    body { background: #f4f7f6; font-family: 'Plus Jakarta Sans', sans-serif; }

    .page-title { font-weight: 800; color: var(--cert-navy); margin-bottom: 5px; }
    .certificate-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .certificate-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
    .card-img-header { height: 160px; background-size: cover; background-position: center; position: relative; }
    .badge-type { position: absolute; top: 15px; right: 15px; background: white; padding: 4px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 700; color: var(--cert-navy); }

    /* Hidden area for rendering the high-res certificate */
    #certificate-to-print {
        width: 1123px; /* A4 Landscape at 96 DPI */
        height: 794px;
        position: fixed;
        left: -9999px; 
        top: 0;
        background: white;
    }

    .cert-outer-border { width: 100%; height: 100%; padding: 30px; background: var(--cert-navy); box-sizing: border-box; }
    .cert-inner-border {
        width: 100%; height: 100%; background: #fffaf0; 
        border: 5px double var(--cert-gold); position: relative;
        padding: 40px 60px; text-align: center; box-sizing: border-box;
        display: flex; flex-direction: column; justify-content: space-between;
    }

    .cert-recipient { font-family: 'Pinyon Script', cursive; font-size: 70px; color: var(--cert-dark-gold); margin: 10px 0; line-height: 1.1; }
    .cert-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 10px; }
    .left-footer-box { width: 180px; text-align: center; }
    .sign-box { width: 250px; text-align: center; }
    .signature-line { border-top: 2px solid var(--cert-navy); margin-top: 5px; padding-top: 8px; }

    #qrcode { background: white; padding: 5px; border: 1px solid #ddd; display: inline-block; margin-bottom: 5px; }
    .seal-container { position: absolute; bottom: 120px; left: 65px; width: 110px; height: 110px; z-index: 10; opacity: 0.9; }
    
    #modal-render-area canvas { max-width: 100% !important; height: auto !important; border-radius: 10px; }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="page-title">Digital Portfolio</h1>
        <p class="text-muted">Download and showcase your official achievement certificates.</p>
    </div>

    <div class="row g-4">
        <?php if(!empty($certificates)): ?>
            <?php foreach ($certificates as $cert): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="certificate-card shadow-sm">
                        <div class="card-img-header" style="background-image: url('https://images.unsplash.com/photo-1620712943543-bcc4688e7485?auto=format&fit=crop&q=80&w=600')">
                            <span class="badge-type"><?= esc($cert['category']) ?></span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold mb-1"><?= esc($cert['event_name']) ?></h5>
                            <p class="text-muted small mb-4">Verification ID: <?= esc($cert['cert_id']) ?></p>
                            <div class="d-flex gap-2">
                                <button class="btn btn-light flex-grow-1 rounded-pill fw-bold" 
                                    onclick="handleCert('<?= esc($cert['student_name']) ?>', '<?= esc($cert['event_name']) ?>', '<?= $cert['issue_date'] ?>', '<?= addslashes(esc($cert['description'])) ?>', '<?= $cert['cert_id'] ?>', 'preview')">Preview</button>
                                <button class="btn btn-primary flex-grow-1 rounded-pill fw-bold" style="background:var(--cert-navy);"
                                    onclick="handleCert('<?= esc($cert['student_name']) ?>', '<?= esc($cert['event_name']) ?>', '<?= $cert['issue_date'] ?>', '<?= addslashes(esc($cert['description'])) ?>', '<?= $cert['cert_id'] ?>', 'download')">Download</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-award text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No certificates found. Complete an event to earn one!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="certificate-to-print">
    <div class="cert-outer-border">
        <div class="cert-inner-border">
            <div class="cert-content">
                <div style="font-family:'Cinzel'; color:var(--cert-navy); font-weight:700; font-size:20px;">EDUCONFPRO ACADEMY</div>
                <div style="font-family:'Cinzel'; font-size:55px; color:var(--cert-navy); margin-top:10px; border-bottom:3px solid var(--cert-gold); display:inline-block; padding:0 30px;">CERTIFICATE</div>
                <p style="margin-top:5px; text-transform:uppercase; letter-spacing:5px; font-weight:bold; color:#666; font-size:12px;">OF ACHIEVEMENT</p>
                
                <p style="margin-top:25px; font-style:italic; font-size:18px; color:#444;">This is to certify that</p>
                <div class="cert-recipient" id="v-name">Recipient Name</div>
                
                <div style="font-size: 19px; line-height: 1.5; max-width: 850px; margin: 0 auto; color: #333;">
                    For participating in <strong><span id="v-event">Event Name</span></strong>, <span id="v-desc">Description</span>
                </div>
            </div>

            <div class="cert-footer">
                <div class="left-footer-box">
                    <div id="qrcode"></div>
                    <p style="margin:0; font-size:10px; font-weight:bold; color:var(--cert-navy);">SCAN TO VERIFY</p>
                </div>

                <div class="d-flex gap-5">
                    <div class="sign-box">
                        <div style="font-family:'Pinyon Script'; font-size:28px; color:var(--cert-navy); height:35px;">EduConfPro Admin</div>
                        <div class="signature-line"></div>
                        <p style="margin:0; font-size:12px; font-weight:bold; color:var(--cert-navy);">HEAD OF EDUCATION</p>
                        <small id="v-id" style="color:var(--cert-gold); font-weight:bold; font-size:10px;"></small>
                    </div>

                    <div class="sign-box">
                        <div id="v-date" style="font-weight:bold; height:35px; display:flex; align-items:flex-end; justify-content:center; font-size:16px;"></div>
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

<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background: rgba(0,0,0,0.85); backdrop-filter: blur(10px);">
            <div class="modal-body p-4 d-flex flex-column align-items-center">
                <div id="modal-render-area" style="width: 100%; text-align: center;"></div>
                <div class="mt-4 d-flex gap-3">
                    <button class="btn btn-light rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function handleCert(name, event, date, desc, id, action) {
        // Fill data into hidden certificate
        document.getElementById('v-name').innerText = name;
        document.getElementById('v-event').innerText = event;
        document.getElementById('v-desc').innerText = desc;
        document.getElementById('v-id').innerText = "VERIFIED ID: " + id;

        const d = new Date(date);
        const formattedDate = ("0" + d.getDate()).slice(-2) + "-" + ("0" + (d.getMonth() + 1)).slice(-2) + "-" + d.getFullYear();
        document.getElementById('v-date').innerText = formattedDate;

        // Generate QR Code
        const qrContainer = document.getElementById("qrcode");
        qrContainer.innerHTML = "";
        new QRCode(qrContainer, {
            text: `https://educonfpro.com/verify/${id}`,
            width: 75,
            height: 75,
            colorDark : "#001f3f"
        });

        const certElement = document.getElementById('certificate-to-print');
        
        // Timeout to ensure QR code and fonts are rendered
        setTimeout(() => {
            html2canvas(certElement, { 
                scale: 2, // 2 is enough for decent quality and performance
                useCORS: true,
                logging: false
            }).then(canvas => {
                if (action === 'preview') {
                    const area = document.getElementById('modal-render-area');
                    area.innerHTML = '';
                    area.appendChild(canvas);
                    const myModal = new bootstrap.Modal(document.getElementById('previewModal'));
                    myModal.show();
                } else {
                    const imgData = canvas.toDataURL('image/png');
                    const { jsPDF } = window.jspdf;
                    const pdf = new jsPDF('l', 'mm', 'a4');
                    pdf.addImage(imgData, 'PNG', 0, 0, 297, 210);
                    pdf.save(`ECP_Certificate_${id}.pdf`);
                }
            });
        }, 500);
    }
</script>

<?= view('layouts/student_footer') ?>
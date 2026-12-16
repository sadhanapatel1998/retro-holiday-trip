<?php
include_once __DIR__ . '/includes/seo.php';
if (!isset($destinationCategories)) {
    include_once __DIR__ . '/includes/packages-data.php';
}
$isHomePage = in_array(basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'), ['index.php', ''], true);
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Dynamic SEO Meta Tags -->
    <?php rhtRenderSeoTags($seo ?? []); ?>

    <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon/android-chrome-512x512.png">
    <link rel="manifest" href="assets/favicon/site.webmanifest">

    <!-- Bootstrap CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icon CSS -->
    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">
    <!-- Animate CSS -->
    <link href="assets/css/animate.min.css" rel="stylesheet">
    <!-- Nice Select CSS -->
    <link href="assets/css/nice-select.css" rel="stylesheet">
    <!-- Swiper slider CSS -->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!--  Style CSS  -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="tt-magic-cursor">
    <!-- <div id="magic-cursor">
        <div id="ball"></div>
    </div> -->

    <!-- Back To Top -->
    <div id="scroll-percentage">
        <span id="scroll-percentage-value">0%</span>
        <svg class="arrow" width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g>
                <path d="M7 1.55632L14 10.8896L0 10.8896L7 1.55632Z"></path>
            </g>
        </svg>
    </div>


    <?php require_once("includes/header.php") ?>
    <?= $content ?? ''; ?>
    <?php require_once('includes/footer.php') ?>

    <div class="floating-contact">
        <a href="https://wa.me/917665333000" class="floating-contact__link floating-contact__link--whatsapp"
            target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </a>

        <a href="tel:+917665333000" class="floating-contact__link floating-contact__link--call"
            aria-label="Call Mahadev Travel Services">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
        </a>
    </div>



    <?php if ($isHomePage): ?>
    <!-- Welcome Enquiry Popup Modal (Homepage Only) -->
    <div class="modal fade rht-popup-modal" id="rhtWelcomeEnquiryModal" tabindex="-1" aria-labelledby="rhtPopupTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rht-popup-card">
                <button type="button" class="rht-popup-close" data-bs-dismiss="modal" aria-label="Close popup">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
                <div class="rht-popup-top-header">
                    <span class="rht-popup-badge"><i class="bi bi-stars" aria-hidden="true"></i> Plan Your Dream
                        Trip</span>
                    <h3 id="rhtPopupTitle">Get a Custom Holiday Quote</h3>
                    <p>Share your details below for an instant WhatsApp quote</p>
                </div>
                <div class="rht-popup-body">
                    <form id="rhtWelcomeEnquiryForm" novalidate>
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="rht-popup-label" for="popupName">Full Name *</label>
                                <input type="text" class="form-control rht-input" id="popupName"
                                    placeholder="Enter your full name" maxlength="80" required>
                                <div class="rht-field-error" data-error-for="popupName"></div>
                            </div>
                            <div class="col-6">
                                <label class="rht-popup-label" for="popupEmail">Email *</label>
                                <input type="email" class="form-control rht-input" id="popupEmail"
                                    placeholder="you@example.com" required>
                                <div class="rht-field-error" data-error-for="popupEmail"></div>
                            </div>
                            <div class="col-6">
                                <label class="rht-popup-label" for="popupPhone">Phone / WhatsApp *</label>
                                <input type="tel" class="form-control rht-input" id="popupPhone"
                                    placeholder="+91 7665333000" maxlength="20" required>
                                <div class="rht-field-error" data-error-for="popupPhone"></div>
                            </div>
                            <div class="col-7">
                                <label class="rht-popup-label" for="popupDestination">Destination *</label>
                                <select class="rht-input" id="popupDestination" required>
                                    <option value="">Select destination</option>
                                    <?php foreach ($destinationCategories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['name']); ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                    <option value="Custom Package">Custom Package</option>
                                </select>
                                <div class="rht-field-error" data-error-for="popupDestination"></div>
                            </div>
                            <div class="col-5">
                                <label class="rht-popup-label" for="popupTravellers">Travellers *</label>
                                <input type="number" class="form-control rht-input" id="popupTravellers" min="1"
                                    max="50" value="2" placeholder="2" required>
                                <div class="rht-field-error" data-error-for="popupTravellers"></div>
                            </div>
                            <div class="col-12">
                                <label class="rht-popup-label" for="popupMessage">Message</label>
                                <textarea class="form-control rht-input" id="popupMessage" rows="2" maxlength="500"
                                    placeholder="Travel dates, hotel preference, or special request..."></textarea>
                                <div class="rht-field-error" data-error-for="popupMessage"></div>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit"
                                    class="primary-btn1 w-100 justify-content-center rht-popup-submit">
                                    <span><i class="bi bi-whatsapp" aria-hidden="true"></i> Send Enquiry on
                                        WhatsApp</span>
                                    <span><i class="bi bi-whatsapp" aria-hidden="true"></i> Send Enquiry on
                                        WhatsApp</span>
                                </button>
                            </div>
                        </div>
                        <div id="rhtPopupSuccess" class="alert alert-success mt-3 mb-0 d-none" role="alert">
                            Opening WhatsApp with your trip enquiry...
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Pay Now QR Code Modal -->
    <div class="modal fade rht-pay-modal" id="rhtPayNowModal" tabindex="-1" aria-labelledby="rhtPayNowTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rht-pay-card">
                <div class="rht-pay-header">
                    <button type="button" class="rht-pay-close" data-bs-dismiss="modal"
                        aria-label="Close payment popup">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                    <span class="rht-popup-badge"><i class="bi bi-shield-check" aria-hidden="true"></i> Instant UPI / QR
                        Payment</span>
                    <h3 id="rhtPayNowTitle">Scan &amp; Pay Securely</h3>
                    <p>Scan with Google Pay, PhonePe, Paytm, or any UPI app</p>
                </div>
                <div class="rht-pay-body">
                    <div class="rht-pay-advance-pill">
                        <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                        <span>Advance Payment: <strong>10%</strong> to confirm your booking</span>
                    </div>
                    <div class="rht-pay-qr-frame">
                        <img src="assets/img/pay/qr.jpg" alt="Retro Holiday Trip UPI Payment QR Code">
                    </div>
                    <p class="rht-pay-note">
                        After completing your payment, please share the screenshot on WhatsApp for quick booking
                        confirmation.
                    </p>
                    <a href="https://wa.me/917665333000?text=Hi%2C%20I%20have%20completed%20my%20payment%20via%20QR%20and%20am%20sharing%20the%20screenshot."
                        target="_blank" rel="noopener noreferrer" class="rht-pay-wa-btn">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Share Screenshot on WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!--  Main jQuery  -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Swiper slider JS -->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!-- Wow JS -->
    <script src="assets/js/wow.min.js"></script>
    <!-- Nice Select JS -->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/custom.js"></script>
    <script>
    (function() {
        const modalEl = document.getElementById('rhtWelcomeEnquiryModal');
        const form = document.getElementById('rhtWelcomeEnquiryForm');
        if (!modalEl || !form) return;

        window.addEventListener('load', function() {
            if (window.bootstrap && window.bootstrap.Modal) {
                setTimeout(function() {
                    window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }, 450);
            }
        });

        const elName = document.getElementById('popupName');
        const elEmail = document.getElementById('popupEmail');
        const elPhone = document.getElementById('popupPhone');
        const elDest = document.getElementById('popupDestination');
        const elTravellers = document.getElementById('popupTravellers');
        const elMsg = document.getElementById('popupMessage');
        const successBox = document.getElementById('rhtPopupSuccess');

        function setError(el, msg) {
            const errEl = form.querySelector('[data-error-for="' + el.id + '"]');
            const targetEl = (el === elDest && el.nextElementSibling && el.nextElementSibling.classList.contains(
                    'nice-select')) ?
                el.nextElementSibling :
                el;

            if (msg) {
                el.classList.add('is-invalid');
                if (targetEl !== el) targetEl.classList.add('is-invalid');
                if (errEl) errEl.textContent = msg;
            } else {
                el.classList.remove('is-invalid');
                if (targetEl !== el) targetEl.classList.remove('is-invalid');
                if (errEl) errEl.textContent = '';
            }
        }

        function validatePopup() {
            let firstInvalid = null;
            const nameVal = elName.value.trim();
            const emailVal = elEmail.value.trim();
            const phoneDigits = elPhone.value.replace(/[\s\-()+]/g, '');
            const destVal = elDest.value.trim();
            const TravellersVal = parseInt(elTravellers.value, 10);
            const msgVal = elMsg.value.trim();

            if (!/^[a-zA-Z\s.'-]{2,80}$/.test(nameVal)) {
                setError(elName, 'Please enter a valid full name (min 2 letters).');
                firstInvalid = firstInvalid || elName;
            } else {
                setError(elName, '');
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(emailVal)) {
                setError(elEmail, 'Please enter a valid email address.');
                firstInvalid = firstInvalid || elEmail;
            } else {
                setError(elEmail, '');
            }

            if (!/^\d{10,15}$/.test(phoneDigits) || /^(\d)\1+$/.test(phoneDigits)) {
                setError(elPhone, 'Enter a valid 10-15 digit phone number.');
                firstInvalid = firstInvalid || elPhone;
            } else {
                setError(elPhone, '');
            }

            if (!destVal) {
                setError(elDest, 'Please select a destination.');
                firstInvalid = firstInvalid || elDest;
            } else {
                setError(elDest, '');
            }

            if (isNaN(TravellersVal) || TravellersVal < 1 || TravellersVal > 50) {
                setError(elTravellers, 'Enter 1 to 50 Travellers.');
                firstInvalid = firstInvalid || elTravellers;
            } else {
                setError(elTravellers, '');
            }

            if (msgVal.length > 0 && msgVal.length < 5) {
                setError(elMsg, 'Message must be at least 5 characters if provided.');
                firstInvalid = firstInvalid || elMsg;
            } else {
                setError(elMsg, '');
            }

            return firstInvalid;
        }

        [elName, elEmail, elPhone, elDest, elTravellers, elMsg].forEach(function(el) {
            el.addEventListener('input', function() {
                setError(el, '');
            });
            el.addEventListener('change', function() {
                setError(el, '');
            });
        });

        if (window.jQuery) {
            window.jQuery(elDest).on('change', function() {
                setError(elDest, '');
            });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (successBox) successBox.classList.add('d-none');

            const firstInvalid = validatePopup();
            if (firstInvalid) {
                firstInvalid.focus();
                return;
            }

            const lines = [
                'Hello Retro Holiday Trip, I would like to enquire about a trip:',
                '',
                'Name: ' + elName.value.trim(),
                'Email: ' + elEmail.value.trim(),
                'Phone: ' + elPhone.value.trim(),
                'Destination: ' + elDest.value.trim(),
                'No. of Travellers: ' + elTravellers.value.trim()
            ];
            if (elMsg.value.trim()) {
                lines.push('Message: ' + elMsg.value.trim());
            }

            const whatsappUrl = 'https://wa.me/917665333000?text=' + encodeURIComponent(lines.join('\n'));
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');

            if (successBox) {
                successBox.classList.remove('d-none');
            }
        });
    })();
    </script>
</body>

</html>
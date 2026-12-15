<?php
use yii\helpers\Html;

$siteKey = Yii::$app->params['reCaptcha']['siteKey'];

$pnameDecoded = '';
if (isset($_GET['pname'])) {
    $pnameDecoded = base64_decode($_GET['pname']);
}
?>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<section class="contact-sec" id="contact">
    <div class="container">

        <div id="contact-success-msg" class="contact-message-success" style="display:none;"></div>
        <div id="contact-error-msg"   class="contact-message-error"   style="display:none;"></div>

        <div class="row" id="contact-form-wrapper">

            <!-- LEFT: Form -->
            <div class="col-lg-6">
                <div class="contact-form">

                    <h2 class="title">ACP Enquiries
                        <?php if ($pnameDecoded): ?>
                            <br/>for <?= Html::encode($pnameDecoded) ?>
                        <?php endif; ?>
                    </h2>

                    <form id="contact-ajax-form" novalidate>

                        <!-- Honeypot -->
                        <input type="text" name="website" value=""
                               style="display:none;" tabindex="-1" autocomplete="off">

                        <!-- Product name -->
                        <input type="hidden" name="pname" value="<?= Html::encode($pnameDecoded) ?>">

                        <!-- CSRF -->
                        <input type="hidden"
                               name="<?= Yii::$app->request->csrfParam ?>"
                               value="<?= Yii::$app->request->csrfToken ?>">

                        <!-- Name -->
                        <div class="field-wrap" id="field-name">
                            <input type="text" name="name"
                                   placeholder="Name"
                                   class="form-control contact-input" />
                            <div class="field-error" id="err-name"></div>
                        </div>

                        <!-- Email -->
                        <div class="field-wrap" id="field-email">
                            <input type="email" name="email"
                                   placeholder="Email"
                                   class="form-control contact-input" />
                            <div class="field-error" id="err-email"></div>
                        </div>

                        <!-- Message -->
                        <div class="field-wrap" id="field-message">
                            <textarea name="message" rows="6"
                                      placeholder="Message"
                                      class="form-control contact-input"></textarea>
                            <div class="field-error" id="err-message"></div>
                        </div>

                        <!-- reCAPTCHA -->
                        <div class="field-wrap" id="field-recaptcha">
                            <div class="g-recaptcha"
                                data-sitekey="<?= Html::encode($siteKey) ?>"
                                data-callback="onRecaptchaSolved"
                                data-expired-callback="onRecaptchaExpired"></div>
                            <div class="field-error" id="err-recaptcha"></div>
                        </div>

                        <div class="col-md-12">
                            <button type="submit"
                                    id="contact-submit-btn"
                                    class="conatct-btn">
                                SEND MESSAGE
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- RIGHT: Contact Info -->
            <div class="col-lg-6">
                <div class="contact-right">
                    <h2 class="title">Have questions? Ready to help!</h2>

                    <div class="contact-block">
                        <img src="<?= $homeUrl ?>/img/call.svg" alt="">
                        <div class="contact-detail">
                            <div class="contact-title">Feel free to get in touch?</div>
                            <a href="javascript:void(0);">Leave Your Question here</a>
                        </div>
                    </div>

                    <div class="contact-block">
                        <img src="<?= $homeUrl ?>/img/email.svg" alt="">
                        <div class="contact-detail">
                            <div class="contact-title">How can we help you?</div>
                            <a href="mailto:<?= $supportEmail ?>"><?= $supportEmail ?></a>
                        </div>
                    </div>

                    <div class="contact-block contact-location">
                        <img src="<?= $homeUrl ?>/img/location.svg" alt="">
                        <div class="contact-detail">
                            <div class="contact-title">Address</div>
                            <p>Pleasant Rise Farm Alfriston Camping Park
                               Polegate East Sussex BN26 5TN</p>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.row -->
    </div>
</section>


<script>
(function () {

    // ── Auto-hide messages ────────────────────────────────────────────────────
    function autoHide(el, delay) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.6s ease';
            el.style.opacity    = '0';
            setTimeout(function () {
                el.style.display   = 'none';
                el.style.opacity   = '1';
                el.style.transition = '';
            }, 600);
        }, delay || 4000);
    }

    // ── Clear single field error on input ────────────────────────────────────
    function bindFieldClear(inputSel, fieldId, errId) {
        var el = document.querySelector(inputSel);
        if (!el) return;
        el.addEventListener('input', function () {
            document.getElementById(errId).textContent = '';
            document.getElementById(fieldId).classList.remove('has-error');
        });
    }

    // ── reCAPTCHA callbacks ───────────────────────────────────────────────────
    window.onRecaptchaSolved = function () {
        // Jaise hi user captcha solve kare — error hide karo
        document.getElementById('err-recaptcha').textContent = '';
        document.getElementById('field-recaptcha').classList.remove('has-error');
    };

    window.onRecaptchaExpired = function () {
        // Captcha expire ho jaye to error wapas dikhao
        showFieldError('field-recaptcha', 'err-recaptcha', 'reCAPTCHA expired. Please verify again.');
    };


    bindFieldClear('[name="name"]',    'field-name',    'err-name');
    bindFieldClear('[name="email"]',   'field-email',   'err-email');
    bindFieldClear('[name="message"]', 'field-message', 'err-message');

    // ── Helpers ───────────────────────────────────────────────────────────────
    function clearErrors() {
        document.querySelectorAll('.field-error').forEach(function (el) {
            el.textContent = '';
        });
        document.querySelectorAll('.field-wrap').forEach(function (el) {
            el.classList.remove('has-error');
        });
    }

    function showFieldError(fieldId, errId, msg) {
        document.getElementById(errId).textContent = msg;
        document.getElementById(fieldId).classList.add('has-error');
    }

    // ── Client-side validation ────────────────────────────────────────────────
    function validateForm(data) {
        var valid = true;

        if (!data.name.trim()) {
            showFieldError('field-name', 'err-name', 'Name cannot be blank.');
            valid = false;
        }

        if (!data.email.trim()) {
            showFieldError('field-email', 'err-email', 'Email cannot be blank.');
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email.trim())) {
            showFieldError('field-email', 'err-email', 'Please enter a valid email address.');
            valid = false;
        }

        if (!data.message.trim()) {
            showFieldError('field-message', 'err-message', 'Message cannot be blank.');
            valid = false;
        } else if (/(?:https?:\/\/|www\.)/i.test(data.message)) {
            showFieldError('field-message', 'err-message', 'Links are not allowed in message.');
            valid = false;
        }

        if (!data.recaptcha_token) {
            showFieldError('field-recaptcha', 'err-recaptcha', 'Please complete the reCAPTCHA.');
            valid = false;
        }

        return valid;
    }

    // ── Form submit ───────────────────────────────────────────────────────────
    document.getElementById('contact-ajax-form').addEventListener('submit', function (e) {
        e.preventDefault();

        clearErrors();
        document.getElementById('contact-success-msg').style.display = 'none';
        document.getElementById('contact-error-msg').style.display   = 'none';

        var form    = this;
        var btn     = document.getElementById('contact-submit-btn');
        var captcha = grecaptcha.getResponse();

        var data = {
            name            : form.querySelector('[name="name"]').value,
            email           : form.querySelector('[name="email"]').value,
            message         : form.querySelector('[name="message"]').value,
            pname           : form.querySelector('[name="pname"]').value,
            website         : form.querySelector('[name="website"]').value,
            recaptcha_token : captcha,
        };

        if (!validateForm(data)) return;

        var csrfName  = '<?= Yii::$app->request->csrfParam ?>';
        var csrfToken = form.querySelector('[name="' + csrfName + '"]').value;

        btn.disabled    = true;
        btn.textContent = 'Sending…';

        var body = Object.keys(data).map(function (k) {
            return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]);
        }).join('&');
        body += '&' + encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfToken);

        fetch('/site/contact', {
            method  : 'POST',
            headers : {
                'Content-Type'     : 'application/x-www-form-urlencoded',
                'X-Requested-With' : 'XMLHttpRequest',
            },
            body : body,
        })
        .then(function (res) { return res.json(); })
        .then(function (json) {
            btn.disabled    = false;
            btn.textContent = 'SEND MESSAGE';

            if (json.success) {
                // Form reset karo
                form.reset();
                grecaptcha.reset();

                // Success message dikhao
                var successEl = document.getElementById('contact-success-msg');
                successEl.textContent   = json.message;
                successEl.style.display = 'block';
                successEl.style.opacity = '1';
                successEl.scrollIntoView({ behavior: 'smooth', block: 'center' });

                // 5 second baad auto-hide
                autoHide(successEl, 5000);

            } else {
                // Per-field server errors
                if (json.errors) {
                    var map = {
                        name            : ['field-name',      'err-name'],
                        email           : ['field-email',     'err-email'],
                        message         : ['field-message',   'err-message'],
                        recaptcha_token : ['field-recaptcha', 'err-recaptcha'],
                    };
                    Object.keys(json.errors).forEach(function (field) {
                        if (map[field]) {
                            showFieldError(map[field][0], map[field][1], json.errors[field][0]);
                        }
                    });
                }

                if (json.message) {
                    var errEl = document.getElementById('contact-error-msg');
                    errEl.textContent   = json.message;
                    errEl.style.display = 'block';
                    errEl.style.opacity = '1';

                    // 4 second baad auto-hide
                    autoHide(errEl, 4000);
                }

                grecaptcha.reset();
            }
        })
        .catch(function () {
            btn.disabled    = false;
            btn.textContent = 'SEND MESSAGE';

            var errEl = document.getElementById('contact-error-msg');
            errEl.textContent   = 'Network error. Please try again.';
            errEl.style.display = 'block';
            errEl.style.opacity = '1';

            // 4 second baad auto-hide
            autoHide(errEl, 4000);

            grecaptcha.reset();
        });
    });

})();
</script>
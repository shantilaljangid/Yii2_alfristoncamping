<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Privacy Policy';
$meta_title = "Privacy Policy";
$meta_description = 'Privacy Policy';
// Meta Title
$this->registerMetaTag([
    'name' => 'title',
    'content' => $meta_title,
]);
// Meta Description
$this->registerMetaTag([
    'name' => 'description',
    'content' => $meta_description,
]);

$this->params['breadcrumbs'][] = $this->title;
$homeUrl = Yii::$app->homeUrl;

?>

<section class="policy-page">
    <div class="container">
        <div class="policy-header">
            <h1>Privacy Policy</h1>
            <p>
                How we collect, use and protect your personal data
            </p>
            <p class="updated-date">
                Last updated: <strong>20 July 2026</strong>
            </p>
        </div>

        <div class="policy-wrapper">
            <aside class="policy-sidebar">
                <div class="policy-nav">
                    <h3>Contents</h3>
                    <ul>
                        <li><a href="#who-we-are">1. Who we are</a></li>
                        <li><a href="#information">2. Information we collect</a></li>
                        <li><a href="#use-info">3. How we use your information</a></li>
                        <li><a href="#legal-basis">4. Legal basis for processing</a></li>
                        <li><a href="#sharing">5. Sharing your information</a></li>
                        <li><a href="#inter-trans">6. International transfers</a></li>
                        <li><a href="#keep-data">7. How long we keep your data</a></li>
                        <li><a href="#rights">8. Your rights</a></li>
                        <li><a href="#children">9. Children's data</a></li>
                        <li><a href="#security">10. Security</a></li>
                        <li><a href="#changes">11. Changes to this policy</a></li>
                    </ul>
                </div>
            </aside>

            
            <div class="policy-content">
                <div class="policy-card" id="who-we-are">
                    <h2>1. Who we are</h2>
                    <p>
                        Alfriston Camping Park ("we", "us", "our") is committed to protecting and respecting your privacy. This Privacy Policy explains how we collect, use, store and protect your personal data when you visit our website (www.alfristoncamping.com), make a booking, contact us, or otherwise interact with us, and explains your rights under the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018.
                    </p>
                    <p>
                        Data controller: Alfriston Camping Park, Pleasant Rise Farm, Alfriston, Polegate, East Sussex, BN26 5TN, United Kingdom.
                    </p>
                    <p>
                        Contact for privacy queries: 
                        <a href="mailto:bookings@alfristoncamping.com">
                            bookings@alfristoncamping.com
                        </a>
                    </p>
                </div>

                <div class="policy-card" id="information">
                    <h2>2. Information we collect</h2>
                    <h5>We collect personal data in the following ways:</h5>
                    <ul>
                        <li>Booking information: name, address, email, phone number, vehicle registration, number and ages of guests, arrival/departure dates, pitch/field preference, and special requirements (e.g. accessibility needs).</li>
                        <li>Payment information: card details are processed by our payment provider/booking platform; we do not store full card numbers on our own systems.</li>
                        <li>Communications: information you provide via our Contact Us form, email (including bookings@ and dofebookings@ addresses), telephone, or social media.</li>
                        <li>School/DofE group bookings: group leader contact details, school/organisation name, safeguarding and emergency contact information necessary to run the stay safely.</li>
                        <li>Website usage data: IP address, browser type, device information, pages visited and referral source, collected automatically via cookies and similar technologies (see our Cookies Policy).</li>
                        <li>Reviews and testimonials: if you submit a testimonial or review, we collect your name and the content you provide.</li>
                        <li>CCTV: if CCTV operates on site for security purposes, images of visitors may be captured. [Confirm and describe if applicable.]</li>
                    </ul>
                </div>

                <div class="policy-card" id="use-info">
                    <h2>3. How we use your information</h2>
                    <h5>We use your personal data to:</h5>
                    <ul>
                        <li>Process and manage your booking, including pitch allocation, arrival/check-in and billing.</li>
                        <li>Communicate with you about your booking (confirmations, reminders, changes, weather/site notices).</li>
                        <li>Respond to enquiries, complaints and feedback.</li>
                        <li>Comply with our legal, health & safety and safeguarding obligations (particularly for school and DofE groups).</li>
                        <li>Improve our website and services, and understand how visitors use our site.</li>
                        <li>Send you marketing communications where you have opted in (e.g. seasonal offers, events such as our annual festival) — you may opt out at any time.</li>
                        <li>Prevent fraud and protect the safety and security of guests, staff and the site.</li>
                    </ul>
                </div>

                <div class="policy-card" id="legal-basis">
                    <h2>4. Legal basis for processing</h2>
                    <h5>We rely on the following legal bases under UK GDPR:</h5>          
                    <ul>
                        <li><strong>Contract</strong> – processing necessary to take and fulfil your booking.</li>
                        <li><strong>Legal obligation</strong> – e.g. health & safety, fire safety, safeguarding records for group/school bookings.</li>
                        <li><strong>Legitimate interests</strong> – e.g. site security (CCTV), improving our services, preventing fraud, where these interests are not overridden by your rights.</li>
                        <li><strong>Consent</strong> – e.g. marketing emails and non-essential cookies, which you can withdraw at any time.</li>
                    </ul>
                </div>

                <div class="policy-card" id="sharing">
                    <h2>5. Sharing your information</h2>
                    <h5>We may share your data with:</h5>   
                    <ul>
                        <li>Payment processors and booking platform providers, solely to process payments/bookings.</li>
                        <li>IT and website hosting providers who support our systems, under appropriate data processing agreements.</li>
                        <li>Emergency services, and safeguarding authorities where required by law (e.g. in a safeguarding incident involving a school/DofE group).</li>
                        <li>Our accountant/insurer where necessary for business administration or a claim.</li>
                    </ul>
                    <p>
                       We do not sell your personal data to third parties. 
                    </p>
                </div>

                <div class="policy-card" id="inter-trans">
                    <h2>6. International transfers</h2>
                    <p>
                        Where any of our service providers (e.g. booking or email platforms) store data outside the UK/EEA, we ensure appropriate safeguards are in place, such as the UK's International Data Transfer Agreement or adequacy regulations.
                    </p>
                </div>

                <div class="policy-card" id="keep-data">
                    <h2>7. How long we keep your data</h2>
                    <p>
                        We retain booking and correspondence records for as long as necessary to fulfil the purposes above and to meet our legal, accounting and insurance obligations — typically no longer than 7 years after your last booking, unless a longer period is required by law (for example, safeguarding records relating to school/DofE groups may be retained for longer in line with safeguarding guidance).
                    </p>
                </div>

                <div class="policy-card" id="rights">
                    <h2>8. Your rights</h2>
                    <h5>Under UK GDPR, you have the right to:</h5>
                    <ul>
                        <li>Access the personal data we hold about you.</li>
                        <li>Request correction of inaccurate data.</li>
                        <li>Request erasure of your data, where applicable.</li>
                        <li>Object to or restrict certain processing, including direct marketing.</li>
                        <li>Request a copy of your data in a portable format.</li>
                        <li>Withdraw consent at any time where processing is based on consent.</li>
                        <li>Lodge a complaint with the Information Commissioner's Office (ICO) at ico.org.uk or by calling 0303 123 1113.</li>
                    </ul>
                    <p>
                        To exercise any of these rights, contact us at 
                        <a href="mailto:bookings@alfristoncamping.com">
                            bookings@alfristoncamping.com
                        </a>
                    </p>
                </div>
                <div class="policy-card" id="children">
                    <h2>9. Children's data</h2>
                    <p>
                        Our services include family camping and school/DofE group visits. We only collect the minimum information necessary about children (e.g. age for pitch/group planning, emergency contact and safeguarding information provided by a parent, guardian or group leader) and we do not knowingly collect data directly from children without appropriate consent.
                    </p>
                </div>

                <div class="policy-card" id="security">
                    <h2>10. Security</h2>
                    <p>
                       We take appropriate technical and organisational measures to protect your personal data against unauthorised access, alteration, disclosure or destruction.
                    </p>
                </div>

                <div class="policy-card" id="changes">
                    <h2>11. Changes to this policy</h2>
                    <p>
                        We may update this Privacy Policy from time to time. The version in force is always the one published at www.alfristoncamping.com, dated at the top of this page.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
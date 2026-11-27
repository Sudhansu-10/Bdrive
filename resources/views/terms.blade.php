@extends('layouts.app')

@section('title', 'Terms & Conditions | Beyond Drive+')

@section('meta_description', 'Read the Terms and Conditions of Beyond Drive+ covering tour packages, day picnics, self-drive rentals, bookings, payments, cancellations and refunds.')

@section('content')

@php
    $phoneDisplay = '+91 72058 04011';
    $phoneTel     = '+917205804011';
    $waLink       = 'https://wa.me/917205804011';
    $email        = 'support@beyonddriveplus.com';
    $website      = 'www.beyonddriveplus.com';
@endphp

<style>
@import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;500;600;700;800;900&display=swap');

.tt-terms {
    --orange: #f97316;
    --orange-dark: #ea580c;
    --orange-light: #fff7ed;
    --black: #171717;
    --text: #404040;
    --muted: #737373;
    --border: #e5e5e5;
    --white: #ffffff;

    font-family: 'Lato', Arial, sans-serif;
    color: var(--black);
    background: var(--white);
    line-height: 1.75;
    overflow-wrap: anywhere;
}

.tt-terms *,
.tt-terms *::before,
.tt-terms *::after { box-sizing: border-box; }

.tt-terms a { color: var(--orange-dark); text-decoration: none; }
.tt-terms a:hover { text-decoration: underline; }

.tt-terms .tt-container { width: min(1120px, 92%); margin: 0 auto; }

/* HERO */
.tt-terms .tt-hero {
    padding: 62px 0 58px;
    background: linear-gradient(120deg, #171717 0%, #262626 72%, #7c2d12 100%);
    color: var(--white);
    position: relative;
    overflow: hidden;
}
.tt-terms .tt-hero::after {
    content: '';
    position: absolute;
    width: 280px; height: 280px;
    right: -80px; top: -100px;
    border: 40px solid rgba(249, 115, 22, .15);
    border-radius: 50%;
    pointer-events: none;
}
.tt-terms .tt-eyebrow {
    display: inline-block;
    padding: 5px 13px;
    margin-bottom: 14px;
    border: 1px solid rgba(249, 115, 22, .65);
    border-radius: 30px;
    color: #fdba74;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}
.tt-terms .tt-hero h1 {
    margin: 0 0 14px;
    font-size: clamp(32px, 5vw, 52px);
    line-height: 1.15;
    font-weight: 900;
    letter-spacing: -.8px;
}
.tt-terms .tt-hero h1 span { color: #fb923c; }
.tt-terms .tt-hero p {
    max-width: 720px;
    margin: 0;
    color: #e5e5e5;
    font-size: 16px;
    line-height: 1.8;
}
.tt-terms .tt-tag {
    margin-top: 18px;
    color: #fdba74;
    font-size: 13px;
    font-weight: 900;
    letter-spacing: 2px;
}
.tt-terms .tt-updated { margin-top: 8px; color: #d4d4d4; font-size: 13px; }

/* LAYOUT */
.tt-terms .tt-main { padding: 38px 0 65px; }
.tt-terms .tt-layout {
    display: grid;
    grid-template-columns: 255px minmax(0, 1fr);
    align-items: start;
    gap: 28px;
}

/* SIDEBAR */
.tt-terms .tt-sidebar {
    position: sticky;
    top: 90px;
    max-height: calc(100vh - 110px);
    overflow-y: auto;
    padding: 20px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 5px 22px rgba(0, 0, 0, .04);
}
.tt-terms .tt-sidebar h2 { margin: 0 0 13px; font-size: 16px; font-weight: 900; }
.tt-terms .tt-nav { display: flex; flex-direction: column; gap: 4px; }
.tt-terms .tt-nav a {
    display: block;
    padding: 8px 10px;
    border-left: 3px solid transparent;
    border-radius: 0 5px 5px 0;
    color: var(--text);
    font-size: 13px;
    line-height: 1.5;
    transition: .2s;
}
.tt-terms .tt-nav a:hover {
    color: var(--orange-dark);
    background: var(--orange-light);
    border-left-color: var(--orange);
    text-decoration: none;
}

/* DOCUMENT */
.tt-terms .tt-document {
    min-width: 0;
    padding: 28px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 5px 22px rgba(0, 0, 0, .035);
}
.tt-terms .tt-intro {
    margin-bottom: 26px;
    padding: 18px 20px;
    border-left: 4px solid var(--orange);
    border-radius: 0 8px 8px 0;
    background: var(--orange-light);
    color: #44403c;
    font-size: 14px;
}

/* KEY TERMS */
.tt-terms .tt-key { margin-bottom: 30px; }
.tt-terms .tt-key h2 { margin: 0 0 12px; font-size: 18px; font-weight: 900; letter-spacing: .5px; }

/* TABLES */
.tt-terms .tt-table-wrap {
    margin: 14px 0;
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 10px;
    -webkit-overflow-scrolling: touch;
}
.tt-terms table { width: 100%; min-width: 460px; border-collapse: collapse; font-size: 14px; }
.tt-terms thead th {
    padding: 12px 16px;
    background: #171717;
    color: #fff;
    text-align: left;
    font-size: 12.5px;
    font-weight: 900;
    letter-spacing: .6px;
    text-transform: uppercase;
    white-space: nowrap;
}
.tt-terms tbody td {
    padding: 12px 16px;
    border-top: 1px solid var(--border);
    color: var(--text);
    vertical-align: top;
}
.tt-terms tbody tr:nth-child(even) td { background: #fafafa; }
.tt-terms tbody td:first-child { color: var(--black); font-weight: 800; }
.tt-terms .tt-danger { color: #b91c1c; font-weight: 900; }

/* SECTIONS */
.tt-terms .tt-section {
    padding: 24px 0;
    border-bottom: 1px solid var(--border);
    scroll-margin-top: 100px;
}
.tt-terms .tt-section:last-of-type { padding-bottom: 0; border-bottom: 0; }
.tt-terms .tt-section h2 {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin: 0 0 13px;
    font-size: clamp(19px, 2.3vw, 23px);
    line-height: 1.4;
    font-weight: 900;
}
.tt-terms .tt-section h3 {
    margin: 20px 0 8px;
    color: var(--orange-dark);
    font-size: 15px;
    font-weight: 900;
    letter-spacing: .3px;
}
.tt-terms .tt-number {
    display: inline-grid;
    flex: 0 0 32px;
    width: 32px; height: 32px;
    place-items: center;
    border-radius: 7px;
    background: var(--orange-light);
    color: var(--orange-dark);
    font-size: 13px;
    font-weight: 900;
}
.tt-terms .tt-section p { margin: 0 0 12px; color: var(--text); font-size: 14px; }
.tt-terms .tt-section p:last-child { margin-bottom: 0; }
.tt-terms .tt-section ul {
    display: grid;
    gap: 9px;
    margin: 12px 0;
    padding-left: 22px;
    color: var(--text);
    font-size: 14px;
}
.tt-terms .tt-section li { padding-left: 3px; }
.tt-terms .tt-section li::marker { color: var(--orange); }
.tt-terms .tt-section strong { color: var(--black); font-weight: 900; }

.tt-terms .tt-note {
    margin: 14px 0;
    padding: 14px 16px;
    border-left: 4px solid var(--orange);
    border-radius: 0 8px 8px 0;
    background: var(--orange-light);
    color: #44403c;
    font-size: 13.5px;
}

/* CONTACT TABLE LINKS */
.tt-terms .tt-contact-table td a { font-weight: 800; }

/* CONTACT BOX */
.tt-terms .tt-contact {
    margin-top: 30px;
    padding: 24px;
    border-radius: 10px;
    background: #171717;
    color: #fff;
}
.tt-terms .tt-contact h2 { margin: 0 0 8px; font-size: 23px; font-weight: 900; }
.tt-terms .tt-contact p { margin: 0 0 16px; color: #d4d4d4; font-size: 14px; }
.tt-terms .tt-contact-actions { display: flex; flex-wrap: wrap; gap: 10px; }
.tt-terms .tt-contact a.tt-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 22px;
    border-radius: 6px;
    background: var(--orange);
    color: #fff;
    font-size: 13px;
    font-weight: 900;
    transition: .2s;
}
.tt-terms .tt-contact a.tt-btn:hover { background: var(--orange-dark); text-decoration: none; }
.tt-terms .tt-contact a.tt-btn.wa { background: #25d366; }
.tt-terms .tt-contact a.tt-btn.wa:hover { background: #1ebe5b; }
.tt-terms .tt-contact a.tt-btn.ghost { background: transparent; border: 1.5px solid rgba(255,255,255,.4); }
.tt-terms .tt-contact a.tt-btn.ghost:hover { background: #fff; color: #171717; }

/* FOOTER */
.tt-terms .tt-footer {
    padding: 20px 12px;
    border-top: 1px solid var(--border);
    color: var(--muted);
    background: #fafafa;
    text-align: center;
    font-size: 12px;
}
.tt-terms .tt-footer b { color: var(--orange-dark); letter-spacing: 1.5px; }

/* TABLET */
@media (max-width: 900px) {
    .tt-terms .tt-layout { grid-template-columns: 1fr; gap: 20px; }
    .tt-terms .tt-sidebar { position: static; max-height: none; }
    .tt-terms .tt-nav { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .tt-terms .tt-document { padding: 24px; }
}

/* MOBILE */
@media (max-width: 600px) {
    .tt-terms .tt-hero { padding: 42px 0 38px; }
    .tt-terms .tt-hero h1 { font-size: 34px; }
    .tt-terms .tt-hero p { font-size: 14px; }
    .tt-terms .tt-main { padding: 22px 0 38px; }
    .tt-terms .tt-sidebar { padding: 16px; }
    .tt-terms .tt-nav { grid-template-columns: 1fr; }
    .tt-terms .tt-document { padding: 18px; border-radius: 9px; }
    .tt-terms .tt-section { padding: 20px 0; }
    .tt-terms .tt-section h2 { font-size: 19px; gap: 9px; }
    .tt-terms .tt-section p,
    .tt-terms .tt-section ul { font-size: 13px; }
    .tt-terms table { font-size: 13px; }
    .tt-terms thead th, .tt-terms tbody td { padding: 10px 12px; }
    .tt-terms .tt-contact { padding: 20px; }
    .tt-terms .tt-contact h2 { font-size: 21px; }
    .tt-terms .tt-contact a.tt-btn { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
    .tt-terms *, .tt-terms *::before, .tt-terms *::after {
        scroll-behavior: auto !important;
        transition: none !important;
    }
}
</style>

<div class="tt-terms">

    {{-- HERO --}}
    <section class="tt-hero">
        <div class="tt-container">

            <span class="tt-eyebrow">Beyond Drive+ &middot; Legal Information</span>

            <h1>Terms &amp; <span>Conditions</span></h1>

            <p>
                Please read these Terms &amp; Conditions carefully before booking any
                service with Beyond Drive+. They apply to every tour package, day picnic
                and self-drive rental offered by us, on our website, WhatsApp, phone,
                email or in person.
            </p>

            <div class="tt-tag">DREAM IT. DRIVE IT.</div>
            <div class="tt-updated">Last updated: 26 October 2026 &nbsp;|&nbsp; Website: {{ $website }}</div>

        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <main class="tt-main">
        <div class="tt-container">

            <div class="tt-layout">

                {{-- TABLE OF CONTENTS --}}
                <aside class="tt-sidebar">
                    <h2>On This Page</h2>

                    <nav class="tt-nav" aria-label="Terms and conditions navigation">
                        <a href="#key-terms">Key Terms at a Glance</a>
                        <a href="#acceptance">1. Acceptance of Terms</a>
                        <a href="#about">2. About Our Services</a>
                        <a href="#eligibility">3. Eligibility</a>
                        <a href="#packages">4. Tour Packages</a>
                        <a href="#booking">5. Booking &amp; Confirmation</a>
                        <a href="#pricing">6. Pricing &amp; Payments</a>
                        <a href="#cancellation">7. Cancellation &amp; Refunds</a>
                        <a href="#changes">8. Changes to Travel Plans</a>
                        <a href="#traveller">9. Traveller Responsibilities</a>
                        <a href="#third-party">10. Third-Party Services</a>
                        <a href="#liability">11. Limitation of Liability</a>
                        <a href="#intellectual">12. Intellectual Property</a>
                        <a href="#privacy">13. Privacy</a>
                        <a href="#law">14. Governing Law</a>
                        <a href="#contact">15. Contact Us</a>
                    </nav>
                </aside>

                {{-- TERMS DOCUMENT --}}
                <article class="tt-document">

                    <div class="tt-intro">
                        By booking, you confirm that you have read, understood and agreed to
                        these Terms &amp; Conditions.
                    </div>

                    {{-- KEY TERMS --}}
                    <section class="tt-key" id="key-terms">
                        <h2>KEY TERMS AT A GLANCE</h2>

                        <div class="tt-table-wrap">
                            <table>
                                <thead>
                                    <tr><th>Topic</th><th>Summary</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>Booking</td><td>Confirmed only after we receive the advance and send a written confirmation with a Booking ID.</td></tr>
                                    <tr><td>Advance</td><td>30% of the package price. Balance due 7 days before weekend packages and 3 days before 1-day picnics.</td></tr>
                                    <tr><td>Cancellation</td><td>Charges from 25% to 100% of package price, depending on how early you cancel. See Section 7.</td></tr>
                                    <tr><td>Refunds</td><td>To the original payment source within 7 to 10 working days of approval.</td></tr>
                                    <tr><td>Self-drive</td><td>Driver must be 21 years or older, with a valid driving licence, ID and a refundable security deposit.</td></tr>
                                    <tr><td>Governing law</td><td>Laws of India. Courts at Bhubaneswar (Khurda), Odisha.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- 01 --}}
                    <section class="tt-section" id="acceptance">
                        <h2><span class="tt-number">01</span> Acceptance of Terms</h2>

                        <p>
                            These Terms &amp; Conditions (&ldquo;Terms&rdquo;) form a legally binding agreement between you
                            (&ldquo;Customer&rdquo;, &ldquo;Traveller&rdquo;, &ldquo;you&rdquo;) and Beyond Drive+ (&ldquo;Company&rdquo;, &ldquo;we&rdquo;,
                            &ldquo;us&rdquo;, &ldquo;our&rdquo;). By visiting our website, making an enquiry, paying an advance or using any
                            of our services, you accept these Terms, together with our Booking, Cancellation &amp; Refund
                            Policy and Privacy Policy.
                        </p>

                        <p>
                            If you book on behalf of a group, you confirm that you are authorised to accept these Terms for
                            every member of the group and that you will share them with all of them. If you do not agree
                            with any part of these Terms, please do not book or use our services before consulting with our team.
                        </p>
                    </section>

                    {{-- 02 --}}
                    <section class="tt-section" id="about">
                        <h2><span class="tt-number">02</span> About Our Services</h2>

                        <p>Beyond Drive+ is a travel company offering the following services:</p>

                        <ul>
                            <li><strong>Tour packages:</strong> curated multi-day and weekend tours, starting from Odisha and expanding across India.</li>
                            <li><strong>Day picnics:</strong> one-day group outings and short excursions.</li>
                            <li><strong>Self-drive rentals:</strong> vehicles provided through our partnership with private vehicle owners, rented to eligible drivers on the terms in these Terms and the rental agreement.</li>
                        </ul>

                        <p>
                            Package details such as destinations, inclusions, exclusions and timings are listed on our
                            website, brochures or booking confirmation. We may add, change or withdraw any service or
                            destination at any time without prior notice, but this will not affect bookings already
                            confirmed, except as stated in Section 8.
                        </p>
                    </section>

                    {{-- 03 --}}
                    <section class="tt-section" id="eligibility">
                        <h2><span class="tt-number">03</span> Eligibility</h2>

                        <ul>
                            <li>You must be 18 years or older and legally able to enter into a contract under Indian law to make a booking.</li>
                            <li>Minors may travel only when accompanied by a parent or legal guardian, who is responsible for them throughout the trip.</li>
                            <li>For self-drive rentals, the driver must be 21 years or older and hold a valid driving licence for the vehicle category, along with a valid government photo ID. We may ask for additional documents and may refuse a rental if any document is missing, invalid or unclear.</li>
                            <li>You must give true and complete information when booking. We may cancel a booking built on false information, with charges applying as per Section 7.</li>
                        </ul>
                    </section>

                    {{-- 04 --}}
                    <section class="tt-section" id="packages">
                        <h2><span class="tt-number">04</span> Tour Packages</h2>

                        <p>
                            Each package has its own itinerary, price, inclusions and exclusions, shown in the package
                            description or your confirmation. Please note:
                        </p>

                        <ul>
                            <li>Inclusions are limited to what is expressly listed. Anything not listed is an exclusion and is payable by you, for example personal expenses, entry or camera fees, adventure activity charges, tips, and meals not mentioned.</li>
                            <li>Hotels, stays and vehicles are of the category stated. In case of unavailability, we may offer an alternative of similar or better standard.</li>
                            <li>Itineraries are planned in good faith. Actual timings can vary due to traffic, weather, local conditions and group needs.</li>
                            <li>Group packages may be operated only when a minimum number of travellers is reached. If a departure is cancelled for this reason, Section 7 (if we cancel) applies.</li>
                            <li>Photographs and descriptions are for illustration and may differ slightly from actual conditions.</li>
                        </ul>
                    </section>

                    {{-- 05 --}}
                    <section class="tt-section" id="booking">
                        <h2><span class="tt-number">05</span> Booking &amp; Confirmation</h2>

                        <ul>
                            <li>A booking is confirmed only when we have received the advance payment and sent you a written confirmation (WhatsApp, email or website) carrying a Booking ID. An enquiry, quotation or verbal assurance is not a confirmed booking.</li>
                            <li>Please check your confirmation immediately and tell us within 24 hours of any error in names, dates, number of travellers or contact details.</li>
                            <li>Names must match the government ID of each traveller. Corrections after confirmation may involve charges levied by third parties.</li>
                            <li>Bookings made close to departure may require full payment at the time of booking.</li>
                            <li>We may decline or cancel any booking where availability, safety, legality or customer conduct requires it. In such a case, you will receive a refund as per Section 7.</li>
                        </ul>
                    </section>

                    {{-- 06 --}}
                    <section class="tt-section" id="pricing">
                        <h2><span class="tt-number">06</span> Pricing &amp; Payments</h2>

                        <ul>
                            <li>All prices are in Indian Rupees (INR) and are shown per person or per vehicle, as stated for the package. Applicable taxes, such as GST, are included or added as shown at the time of booking.</li>
                            <li>Prices may change before booking is confirmed. Once confirmed, the price will not increase, except where government taxes, fuel prices, toll or permit charges change, or where you add services.</li>
                        </ul>

                        <h3>Payment schedule</h3>

                        <div class="tt-table-wrap">
                            <table>
                                <thead>
                                    <tr><th>Stage</th><th>Amount and due date</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>Advance</td><td>30% of the package price, to confirm the booking.</td></tr>
                                    <tr><td>Balance: weekend / multi-day packages</td><td>Due 7 days before departure.</td></tr>
                                    <tr><td>Balance: 1-day picnics</td><td>Due 3 days before departure.</td></tr>
                                    <tr><td>Late bookings</td><td>Full payment at the time of booking.</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <ul>
                            <li>Payments can be made through the methods shown on our website or communicated by us. Payment gateway or bank charges, if any, may be non-refundable.</li>
                            <li>If the balance is not received by the due date, we may treat the booking as cancelled and apply the cancellation charges in Section 7.</li>
                            <li><strong>Self-drive security deposit:</strong> a refundable deposit is collected before the vehicle is handed over. It is returned within 2 working days after the vehicle inspection, after deducting charges for damage, fuel, traffic fines or challans, tolls and late return.</li>
                            <li>Discounts and coupons are valid only for the stated period and conditions, cannot be exchanged for cash, and cannot be combined unless we say so.</li>
                            <li>We will only ask for payment through our official website, UPI IDs, bank accounts or payment links confirmed by us. Please verify before paying.</li>
                        </ul>
                    </section>

                    {{-- 07 --}}
                    <section class="tt-section" id="cancellation">
                        <h2><span class="tt-number">07</span> Cancellation &amp; Refunds</h2>

                        <p>
                            All cancellations must be sent in writing by WhatsApp or email, quoting your Booking ID.
                            Charges are calculated from the scheduled departure time on the date the written request reaches us.
                        </p>

                        <div class="tt-table-wrap">
                            <table>
                                <thead>
                                    <tr><th>When you cancel</th><th>Cancellation charge</th><th>Refund of amount paid</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td>10 days or more before departure</td><td>25% of package price</td><td>Up to 75%</td></tr>
                                    <tr><td>5 to 9 days before departure</td><td>50% of package price</td><td>Up to 50%</td></tr>
                                    <tr><td>2 to 4 days before (48 hours or more)</td><td>75% of package price</td><td>Up to 25%</td></tr>
                                    <tr><td>Less than 48 hours, or no-show</td><td class="tt-danger">100% of package price</td><td class="tt-danger">No refund</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tt-note">
                            Festival, long-weekend, peak-season and special departures may carry stricter terms, which will be
                            stated in your confirmation and will prevail.
                        </div>

                        <h3>How refunds work</h3>

                        <ul>
                            <li>Approved refunds are made to the original payment source within 7 to 10 working days of approval.</li>
                            <li>Deductions may include the cancellation charge, non-recoverable third-party costs (hotels, permits, tickets) and payment gateway charges, if any.</li>
                            <li>No refund is given for no-show, late arrival, unused services, misconduct, or missing ID or licence.</li>
                        </ul>

                        <h3>If we cancel</h3>

                        <p>
                            If we cancel a confirmed booking for reasons within our control, you may choose to:
                            (a) reschedule free of charge, (b) take a credit note valid for 6 months, or
                            (c) receive a refund of the amount paid. We are not liable for any further costs, such as
                            non-refundable travel or leave arrangements you made yourself.
                        </p>

                        <h3>Events beyond our control</h3>

                        <p>
                            If a trip is cancelled or cut short due to a Force Majeure event, as defined in Section 11,
                            we will refund or credit the amount not yet spent or recoverable from our suppliers, after
                            deducting costs already incurred.
                        </p>
                    </section>

                    {{-- 08 --}}
                    <section class="tt-section" id="changes">
                        <h2><span class="tt-number">08</span> Changes to Travel Plans</h2>

                        <h3>Changes by you</h3>

                        <ul>
                            <li>Requests to change dates, destination, number of travellers or services are accepted subject to availability and must be made in writing. Differences in price and supplier charges are payable by you.</li>
                            <li>A date change made close to departure may be treated as a cancellation and a new booking.</li>
                        </ul>

                        <h3>Changes by us</h3>

                        <p>
                            Routes, timings, stays and activities may change for weather, road closures, local events,
                            safety concerns, vehicle or supplier issues, or government orders. We will try to give a
                            suitable alternative of similar value and inform you as early as possible. Where the change
                            reduces the cost of your trip, we will refund the difference. Where an alternative is not
                            possible and the main part of the trip cannot be delivered, Section 7 (if we cancel) applies.
                        </p>
                    </section>

                    {{-- 09 --}}
                    <section class="tt-section" id="traveller">
                        <h2><span class="tt-number">09</span> Traveller Responsibilities</h2>

                        <p>You are responsible for your own conduct, safety and documents. Each traveller agrees to:</p>

                        <ul>
                            <li>Carry a valid government photo ID, and any permits, tickets or documents required for the destination. Travel without them may be refused with no refund.</li>
                            <li>Reach the pick-up point at the time stated. We are not able to wait beyond a reasonable time, and late arrival or no-show is non-refundable.</li>
                            <li>Follow the instructions of our guides, drivers and staff, and local laws, rules and customs, including those of forests, temples, wildlife areas and protected sites.</li>
                            <li>Inform us before booking of any medical condition, allergy, physical limitation or special need that could affect the trip.</li>
                            <li>Behave respectfully. Drunken, abusive, unsafe or unlawful behaviour may result in removal from the trip without refund.</li>
                            <li>Take care of your belongings. We are not responsible for loss or theft of personal items.</li>
                            <li>Understand that water, trekking, beach, adventure and wildlife activities carry inherent risk and are done at your own risk.</li>
                            <li>We strongly recommend travel and health insurance for every traveller.</li>
                        </ul>

                        <h3>Self-drive rules</h3>

                        <ul>
                            <li>The vehicle must be driven only by the approved driver named in the rental agreement, and must follow all traffic laws.</li>
                            <li>Not allowed: drinking and driving, racing, off-roading, sub-letting or lending the vehicle, carrying illegal goods, or overloading.</li>
                            <li>The vehicle must not leave the permitted area (Odisha, or the region stated in your agreement) without our written approval.</li>
                            <li>The renter is responsible for traffic fines, tolls, fuel, parking charges and damage during the rental, subject to the insurance terms of the vehicle. Any accident, breakdown or theft must be reported to us immediately.</li>
                            <li>The vehicle should be returned on time, with the same fuel level and in the same condition. Late returns are charged as per the rental agreement.</li>
                        </ul>
                    </section>

                    {{-- 10 --}}
                    <section class="tt-section" id="third-party">
                        <h2><span class="tt-number">10</span> Third-Party Services</h2>

                        <p>
                            To deliver our services we work with independent third parties, including hotels and resorts,
                            transport operators, private vehicle owners, guides, activity providers, forest and tourism
                            departments, payment gateways and insurers. These parties operate under their own terms and policies.
                        </p>

                        <ul>
                            <li>We choose partners with reasonable care, but we do not own or control them and are not liable for their acts, omissions, delays or quality of service, except as the law requires.</li>
                            <li>Where a third-party service has its own tickets, rules or cancellation terms, they apply along with these Terms.</li>
                            <li>Our website may link to other websites. We are not responsible for their content or privacy practices.</li>
                            <li>Where we have received a refund or credit from a third party for your booking, we will pass it on to you after deducting our applicable charges.</li>
                        </ul>
                    </section>

                    {{-- 11 --}}
                    <section class="tt-section" id="liability">
                        <h2><span class="tt-number">11</span> Limitation of Liability</h2>

                        <p>To the fullest extent permitted by applicable law:</p>

                        <ul>
                            <li>Our total liability to you for any claim arising from a booking is limited to the amount you have paid to us for that booking.</li>
                            <li>We are not liable for indirect or consequential loss, such as loss of income, missed connections, loss of enjoyment, or disappointment.</li>
                            <li>We are not liable for injury, illness, death, loss or damage arising from your own negligence, non-compliance with instructions, risky activities, pre-existing conditions, or the acts of third parties.</li>
                            <li><strong>Force Majeure:</strong> we are not liable for failure or delay caused by events beyond our reasonable control, including natural disasters, cyclones, floods, landslides, pandemics, epidemics, strikes, bandhs, riots, war, terrorism, government orders or restrictions, road or rail disruptions, and power or network failures.</li>
                        </ul>

                        <p>
                            Nothing in these Terms excludes liability that cannot be excluded under law, such as liability
                            for fraud, or your statutory rights as a consumer under the Consumer Protection Act, 2019.
                        </p>
                    </section>

                    {{-- 12 --}}
                    <section class="tt-section" id="intellectual">
                        <h2><span class="tt-number">12</span> Intellectual Property</h2>

                        <p>
                            The Beyond Drive+ name, logo, tagline &ldquo;Dream It. Drive It.&rdquo;, website design, text, itineraries,
                            brochures, photographs, videos, graphics and all other content are owned by or licensed to
                            Beyond Drive+ and are protected under Indian intellectual property laws.
                        </p>

                        <ul>
                            <li>You may view and share our content for personal, non-commercial use, with proper credit to Beyond Drive+.</li>
                            <li>You must not copy, reproduce, modify, sell, scrape or use our content, brand or itineraries for commercial purposes without our prior written permission.</li>
                            <li>If you share photos, videos or reviews of your trip with us or tag us on social media, you give Beyond Drive+ a free, non-exclusive right to use them in our marketing, with credit where practical. You may withdraw this permission for future use by writing to us.</li>
                        </ul>
                    </section>

                    {{-- 13 --}}
                    <section class="tt-section" id="privacy">
                        <h2><span class="tt-number">13</span> Privacy</h2>

                        <p>
                            We respect your privacy. We collect and use personal information, such as your name, contact
                            details, ID details, payment information, travel preferences and driving licence details, only
                            to process bookings, provide services, meet legal requirements, send service updates and, with
                            your consent, share offers.
                        </p>

                        <ul>
                            <li>We share data only with partners needed to deliver your trip (for example hotels, drivers, vehicle owners and payment processors), or where required by law.</li>
                            <li>We take reasonable measures to protect your data and keep it only as long as needed for the purposes above or as the law requires.</li>
                            <li>You may ask us to access, correct or delete your information, or to stop marketing messages, by contacting us at the details in <a href="#contact">Section 15</a>.</li>
                        </ul>

                        <p>
                            We handle personal data in line with the Information Technology Act, 2000 and the Digital
                            Personal Data Protection Act, 2023, as applicable. Our full Privacy Policy explains this in more
                            detail and forms part of these Terms.
                        </p>
                    </section>

                    {{-- 14 --}}
                    <section class="tt-section" id="law">
                        <h2><span class="tt-number">14</span> Governing Law</h2>

                        <ul>
                            <li>These Terms are governed by the laws of India.</li>
                            <li>Courts at Bhubaneswar (Khurda), Odisha have exclusive jurisdiction over any dispute arising from these Terms or your booking.</li>
                            <li>We encourage you to first raise any complaint with us in writing (see <a href="#contact">Section 15</a>). We will try to resolve it in good faith within 48 hours of acknowledgement and, where more time is needed, keep you updated.</li>
                            <li>We may update these Terms from time to time. The version on our website on the date of your booking applies to that booking. Continued use of our services after an update means you accept the revised Terms.</li>
                            <li>If any provision of these Terms is found invalid, the rest remain in force. Our not enforcing a right at any time is not a waiver of that right.</li>
                        </ul>
                    </section>

                    {{-- 15 --}}
                    <section class="tt-section" id="contact">
                        <h2><span class="tt-number">15</span> Contact Us</h2>

                        <p>
                            For bookings, questions, changes or complaints, please reach out to us. We reply within 48 hours.
                        </p>

                        <div class="tt-table-wrap">
                            <table class="tt-contact-table">
                                <thead>
                                    <tr><th>Channel</th><th>Details</th></tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>WhatsApp / Phone</td>
                                        <td>
                                            <a href="tel:{{ $phoneTel }}">{{ $phoneDisplay }}</a>
                                            &nbsp;&middot;&nbsp;
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener">Chat on WhatsApp</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td><a href="mailto:{{ $email }}">{{ $email }}</a></td>
                                    </tr>
                                    <tr>
                                        <td>Website</td>
                                        <td><a href="https://{{ $website }}" target="_blank" rel="noopener">{{ $website }}</a></td>
                                    </tr>
                                    <tr>
                                        <td>Registered office</td>
                                        <td>Bhubaneswar, Odisha, India</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- CONTACT CTA --}}
                    <div class="tt-contact">
                        <h2>Need Help With Your Trip?</h2>

                        <p>
                            Have questions about a package, picnic or self-drive booking?
                            Contact our team to discuss your travel requirements.
                        </p>

                        <div class="tt-contact-actions">
                            <a class="tt-btn wa" href="{{ $waLink }}" target="_blank" rel="noopener">WhatsApp {{ $phoneDisplay }}</a>
                            <a class="tt-btn" href="tel:{{ $phoneTel }}">Call Now</a>
                            <a class="tt-btn ghost" href="{{ url('/contact') }}">Contact Page</a>
                        </div>
                    </div>

                </article>

            </div>
        </div>
    </main>

    <footer class="tt-footer">
        &copy; {{ date('Y') }} Beyond Drive+. All rights reserved.
        <br><b>DREAM IT. DRIVE IT.</b>
    </footer>

</div>

@endsection
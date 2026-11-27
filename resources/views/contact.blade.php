@extends('layouts.app')

@section('title', 'Contact Us | Beyond drive+ travel agency ')

@section('meta_description', 'Contact  for Odisha travel, destinations, stays and experiences. Send us your travel requirements directly on WhatsApp.')

@section('content')

<style>
:root{
    --orange:#f47b20;
    --orange-dark:#d9610c;
    --black:#111;
    --black2:#181818;
    --white:#fff;
    --light:#f6f6f4;
    --muted:#747474;
}

*{
    box-sizing:border-box;
}

.contact-page{
    width:100%;
    overflow:hidden;
    background:var(--light);
}

/* =========================
   HERO
========================= */

.contact-hero{
    min-height:30vh;
    position:relative;
    display:flex;
    align-items:center;
    overflow:hidden;

    background:
        linear-gradient(
            90deg,
            rgba(0,0,0,.88),
            rgba(0,0,0,.55)
        ),
        url('https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&w=1800&q=85')
        center/cover no-repeat;
}

.contact-hero::after{
    content:"";
    position:absolute;
    width:350px;
    height:350px;
    right:-150px;
    top:-160px;
    border-radius:50%;
    background:rgba(244,123,32,.22);
}

.contact-hero-inner{
    width:100%;
    max-width:1200px;
    margin:auto;
    padding:45px 25px;
    position:relative;
    z-index:2;
    color:#fff;
}

.contact-tag{
    display:flex;
    align-items:center;
    gap:9px;
    color:var(--orange);
    font-size:11px;
    font-weight:900;
    letter-spacing:2px;
    text-transform:uppercase;
    margin-bottom:13px;
}

.contact-tag span{
    width:30px;
    height:2px;
    background:var(--orange);
}

.contact-hero h1{
    margin:0;
    font-size:clamp(40px,6vw,70px);
    line-height:.95;
    letter-spacing:-3px;
}

.contact-hero h1 em{
    color:var(--orange);
    font-style:normal;
}

.contact-hero p{
    max-width:580px;
    margin:15px 0 0;
    color:rgba(255,255,255,.75);
    font-size:14px;
    line-height:1.7;
}


/* =========================
   MAIN
========================= */

.contact-main{
    max-width:1200px;
    margin:auto;
    padding:70px 25px;
}

.contact-grid{
    display:grid;
    grid-template-columns:.75fr 1.25fr;
    gap:35px;
    align-items:start;
}


/* =========================
   LEFT INFO
========================= */

.contact-info{
    background:var(--black);
    color:#fff;
    border-radius:24px;
    padding:35px;
    min-height:100%;
}

.contact-info h2{
    margin:0 0 12px;
    font-size:30px;
    letter-spacing:-1px;
}

.contact-info > p{
    color:#999;
    font-size:13px;
    line-height:1.8;
    margin:0 0 35px;
}

.contact-item{
    padding:20px 0;
    border-top:1px solid rgba(255,255,255,.1);
}

.contact-item:last-child{
    border-bottom:1px solid rgba(255,255,255,.1);
}

.contact-item small{
    display:block;
    color:var(--orange);
    font-size:9px;
    font-weight:900;
    letter-spacing:1.5px;
    text-transform:uppercase;
    margin-bottom:6px;
}

.contact-item strong{
    display:block;
    font-size:15px;
}

.contact-item a{
    color:#fff;
    text-decoration:none;
}

.contact-item a:hover{
    color:var(--orange);
}

.whatsapp-direct{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    width:100%;
    margin-top:25px;
    padding:14px 18px;
    border-radius:50px;
    background:var(--orange);
    color:#fff;
    text-decoration:none;
    font-size:11px;
    font-weight:900;
    transition:.3s;
}

.whatsapp-direct:hover{
    background:#fff;
    color:#111;
    transform:translateY(-3px);
}


/* =========================
   FORM
========================= */

.contact-form-box{
    background:#fff;
    border-radius:24px;
    padding:38px;
    box-shadow:0 15px 45px rgba(0,0,0,.07);
}

.form-heading{
    margin-bottom:28px;
}

.form-heading small{
    color:var(--orange);
    font-size:10px;
    font-weight:900;
    letter-spacing:1.5px;
    text-transform:uppercase;
}

.form-heading h2{
    margin:7px 0 8px;
    font-size:32px;
    letter-spacing:-1.5px;
}

.form-heading p{
    margin:0;
    color:var(--muted);
    font-size:12px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:17px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:7px;
}

.form-group.full{
    grid-column:1/-1;
}

.form-group label{
    font-size:10px;
    font-weight:900;
    color:#333;
    text-transform:uppercase;
    letter-spacing:.8px;
}

.form-group input,
.form-group select,
.form-group textarea{
    width:100%;
    border:1px solid #e2e2e2;
    outline:none;
    border-radius:12px;
    padding:13px 14px;
    background:#fafafa;
    color:#222;
    font-family:inherit;
    font-size:12px;
    transition:.25s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    border-color:var(--orange);
    background:#fff;
    box-shadow:0 0 0 3px rgba(244,123,32,.08);
}

.form-group textarea{
    min-height:115px;
    resize:vertical;
}

.submit-btn{
    grid-column:1/-1;
    border:0;
    cursor:pointer;
    padding:15px 22px;
    border-radius:50px;
    background:var(--orange);
    color:#fff;
    font-family:inherit;
    font-size:12px;
    font-weight:900;
    transition:.3s;
}

.submit-btn:hover{
    background:var(--black);
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,.15);
}

.form-note{
    grid-column:1/-1;
    text-align:center;
    margin:0;
    color:#999;
    font-size:9px;
}


/* =========================
   BOTTOM STRIP
========================= */

.contact-bottom{
    background:#fff;
    border-top:1px solid #eee;
    padding:25px;
    text-align:center;
}

.contact-bottom p{
    margin:0;
    color:#888;
    font-size:11px;
}

.contact-bottom strong{
    color:#111;
}


/* =========================
   ANIMATION
========================= */

.contact-reveal{
    opacity:0;
    transform:translateY(25px);
    transition:
        opacity .7s ease,
        transform .7s ease;
}

.contact-reveal.show{
    opacity:1;
    transform:translateY(0);
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width:850px){

    .contact-grid{
        grid-template-columns:1fr;
    }

    .contact-info{
        min-height:auto;
    }

}

@media(max-width:600px){

    .contact-hero{
        min-height:30vh;
    }

    .contact-hero-inner{
        padding:40px 18px;
    }

    .contact-hero h1{
        font-size:44px;
        letter-spacing:-2.5px;
    }

    .contact-hero p{
        font-size:12px;
    }

    .contact-main{
        padding:45px 14px;
    }

    .contact-grid{
        gap:18px;
    }

    .contact-info{
        padding:25px;
        border-radius:18px;
    }

    .contact-info h2{
        font-size:27px;
    }

    .contact-form-box{
        padding:25px 17px;
        border-radius:18px;
    }

    .form-heading h2{
        font-size:28px;
    }

    .form-grid{
        grid-template-columns:1fr;
        gap:14px;
    }

    .form-group.full,
    .submit-btn,
    .form-note{
        grid-column:auto;
    }

}

@media(prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{
        animation:none!important;
        transition:none!important;
    }

}
</style>

<div class="contact-page">
<!-- =========================
     HERO
========================== -->

<section class="contact-hero">

    <div class="contact-hero-inner contact-reveal">

        <div class="contact-tag">
            <span></span>
            Get in Touch
        </div>

        <h1>
            Let's plan your
            <em>journey.</em>
        </h1>

        <p>
            Tell us what you're looking for and our team will
            help you discover the right places, stays and
            experiences across Odisha.
        </p>

    </div>

</section>


<!-- =========================
     CONTACT CONTENT
========================== -->

<section class="contact-main">

    <div class="contact-grid">


        <!-- LEFT -->

        <div class="contact-info contact-reveal">

            <h2>
                Talk to us.
            </h2>

            <p>
                Have a question about a destination, stay,
                experience or your upcoming Odisha trip?
                Send us your details and we'll get back to you.
            </p>


            <div class="contact-item">

                <small>
                    WhatsApp
                </small>

                <strong>
                    <a href="https://wa.me/9172058 04011" target="_blank">
                        +91 72058 04011
                    </a>
                </strong>

            </div>


            <div class="contact-item">

                <small>
                    Location
                </small>

                <strong>
                    Odisha, India
                </strong>

            </div>


            <div class="contact-item">

                <small>
                    Response
                </small>

                <strong>
                    We'll get back to you soon
                </strong>

            </div>


            <a
                href="https://wa.me/917205804011?text=Hello%20Travel%20Tech%20Hub%2C%20I%20want%20help%20planning%20my%20Odisha%20trip."
                target="_blank"
                class="whatsapp-direct"
            >
                Chat on WhatsApp
                <span>→</span>
            </a>

        </div>


        <!-- RIGHT FORM -->

        <div class="contact-form-box contact-reveal">

            <div class="form-heading">

                <small>
                    Plan Your Trip
                </small>

                <h2>
                    Tell us about your trip.
                </h2>

                <p>
                    Fill in the details below. Everything will
                    be sent directly to our WhatsApp.
                </p>

            </div>


            <form
                id="travelContactForm"
                class="form-grid"
            >

                <div class="form-group">

                    <label>
                        Full Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        placeholder="Your name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Phone Number *
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        placeholder="Your phone number"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        placeholder="your@email.com"
                    >

                </div>


                <div class="form-group">

                    <label>
                        City
                    </label>

                    <input
                        type="text"
                        id="city"
                        placeholder="Your city"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Travel Date
                    </label>

                    <input
                        type="date"
                        id="travel_date"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Travellers
                    </label>

                    <select id="travellers">

                        <option value="">
                            Select
                        </option>

                        <option value="1">
                            1 Traveller
                        </option>

                        <option value="2">
                            2 Travellers
                        </option>

                        <option value="3-5">
                            3–5 Travellers
                        </option>

                        <option value="6-10">
                            6–10 Travellers
                        </option>

                        <option value="10+">
                            10+ Travellers
                        </option>

                    </select>

                </div>


                <div class="form-group full">

                    <label>
                        What are you interested in?
                    </label>

                    <select id="interest">

                        <option value="">
                            Select an option
                        </option>

                        <option value="Stay">
                            Stay
                        </option>

                        <option value="Experience">
                            Experience
                        </option>

                        <option value="Explore">
                            Explore / Sightseeing
                        </option>

                        <option value="Complete Trip">
                            Complete Trip Planning
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                <div class="form-group full">

                    <label>
                        Message
                    </label>

                    <textarea
                        id="message"
                        placeholder="Tell us where you want to go, what you need, or any other requirements..."
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="submit-btn"
                >
                    Send Details on WhatsApp →
                </button>


                <p class="form-note">
                    Your details will open in WhatsApp before sending.
                </p>

            </form>

        </div>

    </div>

</section>


<div class="contact-bottom">

    <p>
        Planning an Odisha trip?
        <strong>Let's make it memorable.</strong>
    </p>

</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function(){

    /* =========================
       REVEAL ANIMATION
    ========================== */

    const elements =
        document.querySelectorAll('.contact-reveal');

    if('IntersectionObserver' in window){

        const observer =
            new IntersectionObserver(
                function(entries){

                    entries.forEach(function(entry){

                        if(entry.isIntersecting){

                            entry.target.classList.add('show');

                            observer.unobserve(entry.target);

                        }

                    });

                },
                {
                    threshold:.1
                }
            );

        elements.forEach(function(element){
            observer.observe(element);
        });

    }else{

        elements.forEach(function(element){
            element.classList.add('show');
        });

    }


    /* =========================
       WHATSAPP FORM
    ========================== */

    const form =
        document.getElementById('travelContactForm');

    form.addEventListener('submit', function(e){

        e.preventDefault();

        const name =
            document.getElementById('name').value.trim();

        const phone =
            document.getElementById('phone').value.trim();

        const email =
            document.getElementById('email').value.trim();

        const city =
            document.getElementById('city').value.trim();

        const travelDate =
            document.getElementById('travel_date').value;

        const travellers =
            document.getElementById('travellers').value;

        const interest =
            document.getElementById('interest').value;

        const message =
            document.getElementById('message').value.trim();


        if(!name || !phone){

            alert('Please enter your name and phone number.');

            return;

        }


        const whatsappMessage =

`*New Travel Enquiry *

*Name:* ${name}
*Phone:* ${phone}
*Email:* ${email || 'Not provided'}
*City:* ${city || 'Not provided'}
*Travel Date:* ${travelDate || 'Not decided'}
*Travellers:* ${travellers || 'Not specified'}
*Interested In:* ${interest || 'Not specified'}

*Message:*
${message || 'No additional message'}

-------------------------
thankyou `;


        const whatsappURL =
            'https://wa.me/917205804011?text=' +
            encodeURIComponent(whatsappMessage);


        window.open(
            whatsappURL,
            '_blank'
        );

    });

});

</script>

@endsection

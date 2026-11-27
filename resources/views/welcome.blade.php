@extends('layouts.app')

@section('title', 'Travel Tech Hub | Explore India & Book Your Perfect Tour')

@section('meta_description',
'Travel Tech Hub offers holiday destinations, tour packages, hotel and travel solutions across India. Explore and book your next journey.')

@section('content')

<!-- ================= QUICK SEARCH ================= -->

<section class="quick-search">

    <form action="{{ url('/destinations') }}" method="GET">

        <div class="search-grid">

            <input
                type="text"
                name="destination"
                placeholder="Where do you want to go?">

            <select name="type">
                <option value="">Tour Type</option>
                <option>Family Tour</option>
                <option>Honeymoon</option>
                <option>Adventure</option>
                <option>Weekend Trip</option>
            </select>

            <select name="budget">
                <option value="">Select Budget</option>
                <option>Below ₹10,000</option>
                <option>₹10,000 - ₹25,000</option>
                <option>₹25,000 - ₹50,000</option>
                <option>Above ₹50,000</option>
            </select>

            <button class="btn btn-orange" type="submit">
                Search
            </button>

        </div>

    </form>

</section>


<!-- ================= DESTINATIONS ================= -->

<section class="section">

    <div class="section-heading">

        <span>Explore India</span>

        <h2>Popular Destinations</h2>

        <p>
            Discover India's most beautiful destinations and
            choose a holiday package that fits your plans.
        </p>

    </div>


    <div class="destination-grid">

        <!-- Himachal -->

        <div class="destination-card">

            <div class="destination-image">

                <img src="{{ asset('images/destinations/himachal.jpg') }}"
                     alt="Himachal Pradesh">

                <span class="price-badge">
                    From ₹9,999
                </span>

            </div>

            <div class="destination-info">

                <h3>Himachal Pradesh</h3>

                <p>
                    Mountains, snow, valleys and adventure.
                </p>

                <a href="{{ url('/destinations/himachal') }}"
                   class="btn btn-orange">
                    View Destination
                </a>

            </div>

        </div>


        <!-- Kashmir -->

        <div class="destination-card">

            <div class="destination-image">

                <img src="{{ asset('images/destinations/kashmir.jpg') }}"
                     alt="Kashmir">

                <span class="price-badge">
                    From ₹12,999
                </span>

            </div>

            <div class="destination-info">

                <h3>Kashmir</h3>

                <p>
                    Paradise, lakes, mountains and gardens.
                </p>

                <a href="{{ url('/destinations/kashmir') }}"
                   class="btn btn-orange">
                    View Destination
                </a>

            </div>

        </div>


        <!-- Goa -->

        <div class="destination-card">

            <div class="destination-image">

                <img src="{{ asset('images/destinations/goa.jpg') }}"
                     alt="Goa">

                <span class="price-badge">
                    From ₹7,999
                </span>

            </div>

            <div class="destination-info">

                <h3>Goa</h3>

                <p>
                    Beaches, resorts and memorable holidays.
                </p>

                <a href="{{ url('/destinations/goa') }}"
                   class="btn btn-orange">
                    View Destination
                </a>

            </div>

        </div>


        <!-- Kerala -->

        <div class="destination-card">

            <div class="destination-image">

                <img src="{{ asset('images/destinations/kerala.jpg') }}"
                     alt="Kerala">

                <span class="price-badge">
                    From ₹10,999
                </span>

            </div>

            <div class="destination-info">

                <h3>Kerala</h3>

                <p>
                    Backwaters, beaches and nature experiences.
                </p>

                <a href="{{ url('/destinations/kerala') }}"
                   class="btn btn-orange">
                    View Destination
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= WHY US ================= -->

<section class="section features">

    <div class="section-heading">

        <span>Travel With Confidence</span>

        <h2>Why Travel Tech Hub?</h2>

    </div>


    <div class="feature-grid">

        <div class="feature-box">

            <div class="feature-icon">🌍</div>

            <h3>Best Destinations</h3>

            <p>
                Carefully selected destinations and
                holiday experiences across India.
            </p>

        </div>


        <div class="feature-box">

            <div class="feature-icon">💰</div>

            <h3>Best Value</h3>

            <p>
                Transparent packages and competitive
                travel prices.
            </p>

        </div>


        <div class="feature-box">

            <div class="feature-icon">🔒</div>

            <h3>Secure Booking</h3>

            <p>
                Safe booking process with secure
                payment options.
            </p>

        </div>


        <div class="feature-box">

            <div class="feature-icon">🎧</div>

            <h3>Travel Support</h3>

            <p>
                Get assistance before, during and
                after your journey.
            </p>

        </div>

    </div>

</section>


<!-- ================= REFERRAL ================= -->

<section class="section">

    <div style="
        max-width:1100px;
        margin:auto;
        background:linear-gradient(135deg,#06255c,#0b3e8c);
        color:#fff;
        border-radius:10px;
        padding:55px 7%;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:30px;
        flex-wrap:wrap;
        box-shadow:0 15px 40px rgba(0,0,0,.16);
    ">

        <div>

            <span style="
                color:#f58220;
                font-weight:800;
                text-transform:uppercase;
                font-size:13px;
            ">
                Referral Program
            </span>

            <h2 style="
                font-family:'Roboto Slab',serif;
                font-size:34px;
                margin:8px 0;
            ">
                Refer Friends. Earn BD Coins.
            </h2>

            <p style="
                color:#d9e1ef;
                line-height:1.7;
                max-width:600px;
            ">
                Refer a friend to Travel Tech Hub.
                When your referral joins, both persons receive
                <strong>50 BD Coins</strong>.
                Use your coins for seasonal discounts on tour bookings.
            </p>

        </div>

        <a href="{{ url('/login') }}"
           class="btn btn-orange">
            Join Referral Program
        </a>

    </div>

</section>


<!-- ================= BOOKING CTA ================= -->

<section style="
    background:#f58220;
    color:#fff;
    padding:65px 7%;
    text-align:center;
">

    <h2 style="
        font-family:'Roboto Slab',serif;
        font-size:38px;
        margin-bottom:10px;
    ">
        Start Your Journey Today
    </h2>

    <p style="
        max-width:650px;
        margin:0 auto 25px;
        line-height:1.7;
    ">
        Select your destination, choose your package and
        secure your booking with just ₹999 advance.
    </p>

    <a href="{{ url('/destinations') }}"
       class="btn btn-white">
        Explore Tours
    </a>

</section>

@endsection

@extends('layouts.app')

@section('content')

<style>
    .blog-section {
        padding: 50px 20px;
        max-width: 1200px;
        margin: auto;
    }

    .blog-title {
        text-align: center;
        margin-bottom: 35px;
    }

    .blog-title h1 {
        font-size: 36px;
        margin-bottom: 10px;
    }

    .blog-title p {
        color: #666;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }

    .blog-card {
        border: 1px solid #eee;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        background: #fff;
    }

    .blog-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .blog-content {
        padding: 20px;
    }

    .blog-content h2 {
        font-size: 22px;
        margin-bottom: 12px;
    }

    .blog-content p {
        color: #666;
        line-height: 1.6;
    }

    .read-more {
        display: inline-block;
        margin-top: 12px;
        color: #fff;
        background: #007bff;
        padding: 10px 18px;
        border-radius: 5px;
        text-decoration: none;
    }

    .read-more:hover {
        background: #0056b3;
    }
</style>

<section class="blog-section">

    <div class="blog-title">
        <h1>Our Blog</h1>
        <p>Explore our latest articles, travel tips and stories.</p>
    </div>

    <div class="blog-grid">

        <div class="blog-card">
            <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b"
                 alt="Beautiful mountains">

            <div class="blog-content">
                <h2>Explore Beautiful Destinations</h2>
                <p>Discover amazing places, beautiful landscapes and memorable travel experiences.</p>
                <a href="#" class="read-more">Read More</a>
            </div>
        </div>

        <div class="blog-card">
            <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
                 alt="Travel landscape">

            <div class="blog-content">
                <h2>Travel Tips for Beginners</h2>
                <p>Learn useful travel tips to make your next trip comfortable, easy and enjoyable.</p>
                <a href="#" class="read-more">Read More</a>
            </div>
        </div>

        <div class="blog-card">
            <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1"
                 alt="Beautiful lake">

            <div class="blog-content">
                <h2>Nature and Adventure</h2>
                <p>Experience the beauty of nature and discover exciting destinations for your next adventure.</p>
                <a href="#" class="read-more">Read More</a>
            </div>
        </div>

    </div>

</section>

@endsection
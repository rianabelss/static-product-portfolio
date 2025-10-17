@extends('layout')

@section('content')
<section id="highlight">
    <div class="slider">
        <div class="slides">
            <img src="{{ asset('images/exp.png') }}" class="slide reveal" loading="lazy" alt="Premium espresso">
            <img src="{{ asset('images/exp2.png') }}" class="slide reveal" loading="lazy" alt="Premium espresso">
        </div>
    </div>
</section>

<section id="products" class="product-window">
    <h2>Our Coffee Selection</h2>
    <div class="product-grid-wrapper">
        <div class="product-grid">
            <div class="product-card">
                <img src="{{ asset('images/caramel.png') }}" class="product-img reveal" loading="lazy" alt="Caramel Latte">
                <h3>Caramel Latte</h3>
                <p>Sweet caramel with a creamy finish.</p>
                <p class="price">₱150</p>
            </div>
            <div class="product-card">
                <img src="{{ asset('images/mocha.png') }}" class="product-img reveal" loading="lazy" alt="Mocha Bliss">
                <h3>Mocha Bliss</h3>
                <p>Chocolate and espresso harmony.</p>
                <p class="price">₱160</p>
            </div>
            <div class="product-card">
                <img src="{{ asset('images/brew.png') }}" class="product-img reveal" loading="lazy" alt="Cold Brew">
                <h3>Cold Brew</h3>
                <p>Slow-steeped and refreshing.</p>
                <p class="price">₱140</p>
            </div>
            <div class="product-card">
                <img src="{{ asset('images/vanilla.png') }}" class="product-img reveal" loading="lazy" alt="Vanilla Cappuccino">
                <h3>Vanilla Cappuccino</h3>
                <p>Classic cappuccino with a hint of vanilla.</p>
                <p class="price">₱170</p>
            </div>
        </div>
    </div>
</section>

<section id="reviews" class="reviews">
    <h2>Customer Reviews</h2>
    <div class="reviews-wrapper">
        <div class="review-card">
            <img src="{{ asset('images/jake.png') }}" class="avatar reveal" loading="lazy" alt="User review 1">
            <p>“Best coffee in town! Highly recommended.”</p>
            <p class="stars">★★★★★</p>
        </div>
        <div class="review-card">
            <img src="{{ asset('images/finn.png') }}" class="avatar reveal" loading="lazy" alt="User review 2">
            <p>“Perfect taste and cozy atmosphere.”</p>
            <p class="stars">★★★★☆</p>
        </div>
        <div class="review-card">
            <img src="{{ asset('images/smile.png') }}" class="avatar reveal" loading="lazy" alt="User review 3">
            <p>“Love the caramel latte! I’ll be back.”</p>
            <p class="stars">★★★★★</p>
        </div>
    </div>
</section>

<section class="more-products">
    <h2>Other Favorites</h2>
    <div class="product-row-wrapper">
        <div class="product-row">
            <div class="product-item">
                <img src="{{ asset('images/hazzelnut.png') }}" class="product-img reveal" loading="lazy" alt="Hazelnut Coffee">
                <h3>Hazelnut Coffee</h3>
                <p>Smooth hazelnut aroma in every sip.</p>
                <p class="price">₱155</p>
            </div>
            <div class="product-item">
                <img src="{{ asset('images/dark.png') }}" class="product-img reveal" loading="lazy" alt="Dark Roast">
                <h3>Dark Roast</h3>
                <p>Bold and intense flavor for coffee lovers.</p>
                <p class="price">₱130</p>
            </div>
            <div class="product-item">
                <img src="{{ asset('images/iced.png') }}" class="product-img reveal" loading="lazy" alt="Iced Americano">
                <h3>Iced Americano</h3>
                <p>Refreshing and strong with a crisp finish.</p>
                <p class="price">₱120</p>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact">
    <div class="contact-page">
        <div class="contact-container">
            <h2>Contact Us</h2>
            <p class="lead">Have a question or feedback? Send us a message.</p>
            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn">Submit</button>
            </form>
        </div>
    </div>
</section>
@endsection

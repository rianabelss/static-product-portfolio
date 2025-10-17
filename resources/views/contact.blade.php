@extends('layout')

@section('content')
<section class="contact-page">
    <div class="contact-container">
        <h2>Contact Us</h2>
        <p class="lead">We'd love to hear from you. Send us a message and we'll get back to you shortly.</p>

        <form class="contact-form" method="post" action="#">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" placeholder="Your message..." required></textarea>

            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
</section>
@endsection

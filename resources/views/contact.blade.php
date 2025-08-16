@extends('layouts.app')

@section('content')
<!-- Contact Header -->
<section class="bg-gradient-to-r from-teal-600 to-teal-800 text-white py-24">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h1 class="text-5xl font-extrabold mb-4">Get in Touch</h1>
        <p class="text-lg">
            Have questions, feedback, or need support? We're here to help you.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="bg-white py-20">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12">

        <!-- Contact Info -->
        <div>
            <h2 class="text-3xl font-bold text-teal-700 mb-6">Contact Information</h2>
            <p class="text-gray-600 mb-4">
                Reach out to us for support, media inquiries, or partnership opportunities.
            </p>
            <div class="space-y-4 text-gray-700">
                <p><i class="fas fa-phone-alt text-teal-600 mr-2"></i> +1 (800) 555-CHARITY</p>
                <p><i class="fas fa-envelope text-teal-600 mr-2"></i> support@charityconnect.org</p>
                <p><i class="fas fa-map-marker-alt text-teal-600 mr-2"></i> Kant Kaw street, home no(670), North Okkalapa,Yangon</p>
            </div>

            <!-- Socials -->
            <div class="flex space-x-4 mt-8">
                <a href="#" class="text-teal-600 hover:text-teal-800"><i class="fab fa-facebook-f text-xl"></i></a>
                <a href="#" class="text-teal-600 hover:text-teal-800"><i class="fab fa-twitter text-xl"></i></a>
                <a href="#" class="text-teal-600 hover:text-teal-800"><i class="fab fa-instagram text-xl"></i></a>
            </div>
        </div>

        <!-- Contact Form -->
        <div>
            <h2 class="text-3xl font-bold text-teal-700 mb-6">Send a Message</h2>
            <form action="#" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Message</label>
                    <textarea name="message" rows="5" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-teal-500" required></textarea>
                </div>
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold py-3 px-6 rounded-full transition">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="bg-gray-100 py-12">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-2xl font-bold text-teal-700 mb-4 text-center">Our Location</h2>
        <div class="aspect-w-16 aspect-h-9">
            <iframe
                src="https://maps.google.com/maps?q=123%20Hope%20Street,%20KindCity&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="w-full h-full border-0 rounded-lg shadow-md"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>
@endsection

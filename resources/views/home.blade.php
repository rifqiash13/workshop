{{-- Isi dari layout Landing Page --}}
<x-layouts.landingpage :title="'Bengkel Motor Ari Motor - Terbaik Sejak 2006'">
    @push('styles')
    @include('LandingPage.styles')
    @endpush

    @include('LandingPage.hero')
    @include('LandingPage.features')
    @include('LandingPage.services')
    @include('LandingPage.how-it-works')
    @include('LandingPage.testimonials')
    @include('LandingPage.faq')
    @include('LandingPage.google-maps')
    @include('LandingPage.cta')
    @include('LandingPage.contact')
</x-layouts.landingpage>

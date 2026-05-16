{{-- Isi dari layout Landing Page --}}
<x-layouts.guest-layout :title="'Ari Motor - Bengkel Motor Terpercaya Sejak 2006'">
    @include('LandingPage.hero')
    @include('LandingPage.features')
    @include('LandingPage.services')
    @include('LandingPage.how-it-works')
    @include('LandingPage.testimonials')
    @include('LandingPage.faq')
    @include('LandingPage.google-maps')
    @include('LandingPage.cta')
    @include('LandingPage.contact')
    @include('LandingPage.styles')
</x-layouts.guest-layout>

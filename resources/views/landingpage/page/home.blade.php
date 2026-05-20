<x-landingpage.layout :title="'Bengkel Motor Ari Motor - Terbaik Sejak 2006'">
    @push('styles')
    @include('landingpage.section.styles')
    @endpush

    @include('landingpage.section.herosection')
    @include('landingpage.section.features')
    @include('landingpage.section.services')
    @include('landingpage.section.how-it-works')
    @include('landingpage.section.testimonials')
    @include('landingpage.section.faqsection')
    @include('landingpage.section.google-maps')
    @include('landingpage.section.ctasection')
    @include('landingpage.section.contact')
</x-landingpage.layout>

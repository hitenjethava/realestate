@extends('layouts.app')

@section('title', 'Luxe Estates - Discover Extraordinary Homes')
@section('meta_description', 'Premium real estate platform. Find, buy, rent and invest in extraordinary properties worldwide.')

@section('content')
  @include('pages.home.hero')
  @include('pages.home.featured-properties')
  @include('pages.home.categories')
  @include('pages.home.why-choose-us')
  @include('pages.home.testimonials')
  <!-- CTA -->
  <x-page-cta
      title="Ready to Find Your Perfect Property?"
      primary-label="Browse Listings"
      primary-route="listing"
      secondary-label="Talk to an Agent"
      secondary-route="contact"
  />

@endsection

@push('pre-scripts')
  <script>
    window.PROPERTIES = @json($propertyData);
  </script>
@endpush

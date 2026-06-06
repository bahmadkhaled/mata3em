@extends('layouts.marketing')

@section('title', 'Contact')

@section('content')
<section class="bg-white pt-28 pb-16 md:pb-24">
    <div class="mx-auto max-w-[1200px] px-6">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-start">
            <div>
                <x-marketing.section-badge>Contact</x-marketing.section-badge>
                <h1 class="text-4xl font-bold text-gray-900">Let's talk your menu</h1>
                <p class="mt-4 text-gray-500 leading-relaxed">
                    Questions about pricing, onboarding, or enterprise? We're here to help MENA restaurants go digital.
                </p>
                <p class="mt-6">
                    <a href="mailto:{{ config('moviyum.contact_email') }}" class="font-medium text-orange-500 hover:text-orange-600">{{ config('moviyum.contact_email') }}</a>
                </p>
            </div>
            <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-xl md:p-10">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('marketing.contact.send') }}" class="space-y-4">
                    @csrf
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Name</label>
                        <input name="name" required value="{{ old('name') }}" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <input name="email" type="email" required value="{{ old('email') }}" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Restaurant name</label>
                        <input name="restaurant_name" value="{{ old('restaurant_name') }}" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Message</label>
                        <textarea name="message" rows="5" required class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-orange-500 py-4 font-semibold text-white hover:bg-orange-600">Send message</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

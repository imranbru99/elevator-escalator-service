@extends('layouts.app')
@section('title', 'Contact Shaftline')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (206) 555-0137, WhatsApp, or send a note — Seattle, WA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (206) 555-0137</p>
                <p><strong>Email:</strong> hello@shaftline.example</p>
                <p><strong>Address:</strong> 2400 1st Ave S, Suite 150, Seattle, WA 98134</p>
                <p><strong>Hours:</strong> Mon–Fri 7am–5pm · 24/7 entrapment / outage response</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection

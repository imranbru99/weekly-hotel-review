@extends('layouts.app')
@section('title', 'Clearmill')
@section('meta_description', 'Oslo is where Clearmill put Weekly Hotel Review. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Hospitality</p>
<h1>Weekly Hotel Review</h1>
<p>Oslo is where Clearmill put Weekly Hotel Review. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Clearmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Clearmill keeps</h2>
<p class="lede">These six books are the operating record for Weekly Hotel Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Hotel Review</h3><p>Folio, Room, Checked in, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Hotel Review</h3><p>Guest, Folio, Nights, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Clearmill</h3><p>Money record, Due, Tax, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Person, Hourly rate, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Hotel Review</h3><p>Supplier, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Clearmill</h3><p>Entry, Location, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Clearmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-hotel-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-hotel-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

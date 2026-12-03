@extends('layouts.app')
@section('title', 'Groveandco')
@section('meta_description', 'Open Groveandco when the clinic in Buenos Aires needs Clinic Event Planner handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Healthcare</p>
<h1>Clinic Event Planner</h1>
<p>Open Groveandco when the clinic in Buenos Aires needs Clinic Event Planner handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Groveandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Groveandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Event Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Event Planner</h3><p>Chart, Clinician, Fee, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Event Planner</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Groveandco</h3><p>Currency, Money note, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Badge, Emergency contact, Language, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Event Planner</h3><p>Supplier SKU, Preferred, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Groveandco</h3><p>Owner, Location, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Groveandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-event-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-event-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

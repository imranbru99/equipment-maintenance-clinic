@extends('layouts.app')
@section('title', 'Hearthandco')
@section('meta_description', 'Santiago is where Hearthandco put Equipment Maintenance Clinic. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Healthcare</p>
<h1>Equipment Maintenance Clinic</h1>
<p>Santiago is where Hearthandco put Equipment Maintenance Clinic. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthandco keeps</h2>
<p class="lede">These six books are the operating record for Equipment Maintenance Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Equipment Maintenance Clinic</h3><p>Asset, Fault, Downtime hours, Repair cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Equipment Maintenance Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthandco</h3><p>Currency, Approved, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Station, Overtime ok, Language, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Equipment Maintenance Clinic</h3><p>Supplier SKU, Preferred, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthandco</h3><p>Owner, Location, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@equipment-maintenance-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@equipment-maintenance-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

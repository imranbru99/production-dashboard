@extends('layouts.app')
@section('title', 'Copperhouse')
@section('meta_description', 'Open Copperhouse when the plant in Rome needs Production Dashboard handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Rome · Manufacturing</p>
<h1>Production Dashboard</h1>
<p>Open Copperhouse when the plant in Rome needs Production Dashboard handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperhouse keeps</h2>
<p class="lede">These six books are the operating record for Production Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Production Dashboard</h3><p>Work order, Batch, Good quantity, Unit cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Production Dashboard</h3><p>Account, Contact, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperhouse</h3><p>Money record, Method, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Rome</h3><p>Role title, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Production Dashboard</h3><p>Item, Supplier SKU, Pack quantity, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperhouse</h3><p>Location, What happened, Severity, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@production-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@production-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

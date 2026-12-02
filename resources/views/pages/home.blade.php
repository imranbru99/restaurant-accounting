@extends('layouts.app')
@section('title', 'Sableworks')
@section('meta_description', 'Sableworks\'s Restaurant Accounting is the restaurant record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Restaurant</p>
<h1>Restaurant Accounting</h1>
<p>Sableworks\'s Restaurant Accounting is the restaurant record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sableworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sableworks keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Accounting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Accounting</h3><p>Ticket, Table, Covers, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Accounting</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableworks</h3><p>Money record, Due, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Hourly rate, Hired, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Accounting</h3><p>Supplier, Pack quantity, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableworks</h3><p>Entry, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sableworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-accounting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-accounting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

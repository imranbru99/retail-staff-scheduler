@extends('layouts.app')
@section('title', 'Quietlane')
@section('meta_description', 'Quietlane\'s Retail Staff Scheduler is the retail record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Retail</p>
<h1>Retail Staff Scheduler</h1>
<p>Quietlane\'s Retail Staff Scheduler is the retail record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Staff Scheduler. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Staff Scheduler</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Staff Scheduler</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietlane</h3><p>Money record, Payer, Due, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Person, Role title, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Staff Scheduler</h3><p>Supplier, Item, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietlane</h3><p>Entry, Happened, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-staff-scheduler.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-staff-scheduler.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

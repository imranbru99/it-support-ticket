@extends('layouts.app')
@section('title', 'Harborhall')
@section('meta_description', 'IT Support Ticket at Harborhall is how a Istanbul desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Local business</p>
<h1>IT Support Ticket</h1>
<p>IT Support Ticket at Harborhall is how a Istanbul desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harborhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harborhall keeps</h2>
<p class="lede">These six books are the operating record for IT Support Ticket. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>IT Support Ticket</h3><p>Job title, Booked for, Charge, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · IT Support Ticket</h3><p>Account, Contact, Amount, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborhall</h3><p>Currency, Late fee, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Station, Emergency contact, Language, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · IT Support Ticket</h3><p>Supplier contact, Quality ok, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborhall</h3><p>Location, Follow up, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harborhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@it-support-ticket.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@it-support-ticket.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

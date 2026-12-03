@extends('layouts.app')
@section('title', 'Crownwest')
@section('meta_description', 'Crownwest keeps Business Secure on one screen so a local business team in London can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Local business</p>
<h1>Business Secure</h1>
<p>Crownwest keeps Business Secure on one screen so a local business team in London can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crownwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crownwest keeps</h2>
<p class="lede">These six books are the operating record for Business Secure. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Secure</h3><p>Job title, Booked for, Due, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Secure</h3><p>Account, Phone, City, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownwest</h3><p>Money record, Payer, Paid, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Secure</h3><p>Supplier, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownwest</h3><p>Entry, Time, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crownwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-secure.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-secure.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection

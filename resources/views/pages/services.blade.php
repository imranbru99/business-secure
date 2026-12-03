@extends('layouts.app')
@section('title', 'Business Secure')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Crownwest keeps Business Secure on one screen so a local business team in London can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Secure</h3><p>Job title, Booked for, Due, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Secure</h3><p>Account, Phone, City, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownwest</h3><p>Money record, Payer, Paid, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Secure</h3><p>Supplier, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownwest</h3><p>Entry, Time, Location, Follow up</p></div></a></div>
</div></section>
@endsection

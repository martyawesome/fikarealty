@extends('main')
@section('title', 'Property Listings - Fika Realty')

@section('content')

<!-- Left Column -->
<div>
    <!-- Balance Card -->
    <div class="card">
        <div class="balance-card-content">
            <div>
                <span style="color: var(--text-soft); font-size: 14px; font-weight: 500;">Balance</span>
                <div class="balance-amount">Php 3,582.00</div>
                <div class="growth-indicator">
                    <span>↑</span> 136
                </div>
            </div>
            <div class="cta-box">
                <h4 style="margin: 0 0 8px 0; font-size: 18px;">Lorem ipsum</h4>
                <p style="margin: 0; font-size: 12px; color: var(--text-soft); line-height: 1.4;">Lorem
                    ipsum dolor sit amet, consectetur adipiscing elit.</p>
                <button class="cta-button">→</button>
            </div>
        </div>
    </div>

    <!-- Lower Small Cards Row -->
    <div class="stats-grid">
        <div class="card" style="padding: 20px;">
            <span style="color: var(--text-soft); font-size: 13px;">Lorem</span>
            <div style="font-size: 24px; font-weight: 800; margin: 5px 0;">Php 843.00</div>
            <span style="color: #10B981; font-size: 13px; font-weight: 700;">↑ 3.31%</span>
        </div>
        <div class="card" style="padding: 20px;">
            <span style="color: var(--text-soft); font-size: 13px;">Ipsum Dolor</span>
            <div style="font-size: 24px; font-weight: 800; margin: 5px 0;">Php 318.00</div>
            <span style="color: #10B981; font-size: 13px; font-weight: 700;">↑ 2.81%</span>
        </div>
    </div>
</div>

<!-- Right Column (Widget Card) -->
<div>
    <div class="card"
        style="text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: space-between; background: #111; color: #FFF;">
        <div>
            <div style="font-size: 32px; font-weight: 800; color: var(--yellow-primary); margin-bottom: 5px;">
                35%</div>
            <div style="font-size: 14px; font-weight: 600;">Object name</div>
            <p style="font-size: 12px; color: #A0AEC0; margin-top: 15px; line-height: 1.5;">Lorem ipsum
                dolor sit amet, consectetur adipiscing elit, sed</p>
        </div>
        <button
            style="background: var(--yellow-primary); border: none; padding: 12px; border-radius: 14px; font-weight: 700; cursor: pointer; width: 100%; margin-top: 20px;">Get
            Now</button>
    </div>
</div>

@endsection
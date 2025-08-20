@extends('layouts.master')

@section('title', 'CinemaLux - Now Showing')

@section('content')

<div class="cinema-header">
    <h1>CinemaLux</h1>
    <p class="subtitle">Experience Cinema Like Never Before</p>
</div>

<div class="cinema-container">
    <div class="movies-grid">
        @foreach ($cinemas as $cinema)
            <div class="movie-card">
                <h2 class="movie-title">{{ $cinema->title }}</h2>
                
                <div class="cinema-info">
                    <span class="cinema-name">{{ $cinema->name }}</span>
                    <span class="room-number">Sala {{ $cinema->room }}</span>
                </div>
                
                <div class="show-info">
                    <div class="datetime">
                        <div class="date">{{ \Carbon\Carbon::parse($cinema->date)->format('d M Y') }}</div>
                        <div class="time">{{ \Carbon\Carbon::parse($cinema->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($cinema->end_time)->format('H:i') }}</div>
                    </div>
                    <div class="show-code">{{ $cinema->show_code }}</div>
                </div>
                
                <div class="format-language">
                    <span class="format-badge format-{{ strtolower($cinema->format) }}">{{ $cinema->format }}</span>
                    <span class="language-badge">
                        {{ $cinema->language }}
                        @if($cinema->subtitles)
                            <span class="subtitles-indicator">SUB</span>
                        @endif
                    </span>
                </div>
                
                <div class="pricing-seating">
                    <div class="pricing">
                        <div class="price">€{{ number_format($cinema->base_price, 2) }}</div>
                        <div class="currency">Base Price</div>
                    </div>
                    
                    <div class="seating">
                        <div class="seats-info">
                            <span class="available">{{ $cinema->available_seats }}</span>
                            <span class="total">/ {{ $cinema->total_seats }}</span>
                        </div>
                        <div class="seats-bar">
                            <div class="filled" style="width: {{ ($cinema->available_seats / $cinema->total_seats) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="status-badges">
                    @if($cinema->is_sold_out)
                        <span class="status-badge sold-out">Sold Out</span>
                    @elseif($cinema->is_canceled)
                        <span class="status-badge canceled">Canceled</span>
                    @else
                        <span class="status-badge available">Available</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

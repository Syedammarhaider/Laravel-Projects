@extends('layouts.main')

<style>
    /* Force show menu toggle button and ensure proper layering */
    .menu-toggle {
        position: fixed !important;
        top: 20px !important;
        left: 20px !important;
        z-index: 9999 !important;
        background: linear-gradient(45deg, #ff6f61, #00f0ff) !important;
        border: none !important;
        color: white !important;
        width: 50px !important;
        height: 50px !important;
        border-radius: 50% !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.5rem !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3) !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .menu-toggle i {
        color: white !important;
    }

    /* Ensure header and nav-bar don't overlap toggle */
    #header, .nav-bar, .nav-list {
        z-index: 1 !important;
    }

    /* Ensure content is visible */
    .main-content {
        z-index: 1;
        position: relative;
    }
</style>

<!-- Link to separate CSS file -->
<link rel="stylesheet" href="{{ asset('css/alarm.css') }}">

@section('content')
    <div class="alarm-container">
        <h1>Simple Alarm Clock</h1><br><br><br><br><br><br>     
        
        <div class="alarm-setter">
            <input type="time" id="alarmTime">
            <button onclick="setAlarm()">Set Alarm</button> <br>
            <div class="alarm-message" id="alarmMessage"></div>
            <button onclick="stopAlarm()" id="stopButton" style="display: none;">Stop Alarm</button>
        </div>

        <audio id="alarmSound" src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" preload="auto"></audio>

        <!-- Link to separate JS file -->
        <script src="{{ asset('js/alarm.js') }}"></script>
    </div>
@endsection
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

<!-- Link to external CSS -->
<link rel="stylesheet" href="{{ asset('css/scroll.css') }}">

@section('content')
    <div class="scroll-container">
        <h1>Scroll to see the animation</h1>
        
        <div class="box"><h2>One</h2></div>
  <div class="box"><h2>Two</h2></div>
  <div class="box"><h2>Three</h2></div>
  <div class="box"><h2>Four</h2></div>
  <div class="box"><h2>Five</h2></div>
  <div class="box"><h2>Six</h2></div>
  <div class="box"><h2>Seven</h2></div>
  <div class="box"><h2>Eight</h2></div>
  <div class="box"><h2>Nine</h2></div>
  <div class="box"><h2>Ten</h2></div>
  <div class="box"><h2>Eleven</h2></div>
  <div class="box"><h2>Twelve</h2></div>
  <div class="box"><h2>Thirteen</h2></div>
  <div class="box"><h2>Fourteen</h2></div>
  <div class="box"><h2>Fifteen</h2></div>
  <div class="box"><h2>Sixteen</h2></div>
  <div class="box"><h2>Seventeen</h2></div>
  <div class="box"><h2>Eighteen</h2></div>
  <div class="box"><h2>Nineteen</h2></div>
  <div class="box"><h2>Twenty</h2></div>
  <div class="box"><h2>Twenty-One</h2></div>
  <div class="box"><h2>Twenty-Two</h2></div>
  <div class="box"><h2>Twenty-Three</h2></div>
  <div class="box"><h2>Twenty-Four</h2></div>
  <div class="box"><h2>Twenty-Five</h2></div>
  <div class="box"><h2>Twenty-Six</h2></div>
  <div class="box"><h2>Twenty-Seven</h2></div>
  <div class="box"><h2>Twenty-Eight</h2></div>
  <div class="box"><h2>Twenty-Nine</h2></div>
  <div class="box"><h2>Thirty</h2></div>

        <script src="{{ asset('js/scroll.js') }}"></script>
    </div>
@endsection

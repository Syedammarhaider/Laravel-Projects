<!DOCTYPE html>
<html>
<head>
  <title>Form Input Wave</title>
  <link rel="stylesheet" href="css/inputwave.css">
 

</head>

<body>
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
@section('content')
  <div class="inputwave-container">

  <div class="container">
    <h1>Please Login</h1> 
    <form>
      <div class="form-control">
        <input type="text" required>
        <label>Email</label>
      </div>

      <div class="form-control">
        <input type="password" required>
        <label>Password</label>
      </div>

      <button class="btn">Login</button>

      <p class="text">Don't have an account? <a href="#">Register</a></p>
    </form>
  </div>

    <script src="{{ asset('js/inputwave.js') }}"></script>
  </div>
@endsection

</body>
</html>

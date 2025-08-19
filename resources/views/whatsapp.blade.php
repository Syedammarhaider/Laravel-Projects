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
        <div class="whatsapp-container">
            <div class="header">
                <div class="header-content">
                    <div class="back-button">←</div>
                    <div class="profile">
                        <div class="profile-pic"></div>
                        <div class="profile-info">
                            <div class="name">WhatsApp Chat</div>
                            <div class="status">online</div>
                        </div>
                    </div>
                    <div class="header-actions">
                        <div class="action-icon">✆</div>
                        <div class="action-icon">⋮</div>
                    </div>
                </div>
            </div>

            <div class="chat-date">Today</div>

            <div class="chat-window" id="chatWindow">
                <!-- Messages will appear here -->
            </div>

            <div class="input-area">
                <div class="input-container">
                    <div class="emoji-button">😊</div>
                    <div class="attachment-button">📎</div>
                    <input type="text" id="messageInput" placeholder="Type a message">
                    <div class="mic-button">🎤</div>
                </div>
                <button class="send-button" id="sendButton">➤</button>
            </div>
        </div>

    <link rel="stylesheet" href="{{ asset('css/whatsapp.css') }}">
    <script src="{{ asset('js/whatsapp.js') }}"></script>
@endsection
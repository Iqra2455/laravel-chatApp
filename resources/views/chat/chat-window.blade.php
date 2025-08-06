 <head>
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
 
 <div class="chat-header d-flex align-items-center justify-content-between" style="background:#0a9b4e; color:#fff; padding:15px;">
    
    <!-- Profile image and name (Left Side) -->
    <div class="d-flex align-items-center">
                        <img src="{{ asset('images/profile icon.png') }}" class="rounded-circle me-3" width="55" height="55">
        <strong>{{ $user->name }}</strong>
    </div>

    <!-- Icons (Right Side) -->
    <div class="d-flex align-items-center gap-4">
        <a href="#" title="Call" class="text-white"><i class="fas fa-phone"></i></a>
        <a href="#" title="Video" class="text-white"><i class="fas fa-video"></i></a>
        <a href="#" title="Delete Chat" class="text-white"><i class="fas fa-trash-alt"></i></a>
        <a href="#" title="Settings" class="text-white"><i class="fas fa-cog"></i></a>
    </div>
</div>



<div class="chat-messages flex-grow-1 p-3 overflow-auto" id="chat-box">
    @include('chat.messages')
</div>

<div class="chat-footer p-3 border-top bg-light">
    <form id="sendMessageForm" class="d-flex align-items-center">
        <input type="hidden" name="to_id" value="{{ $user->id }}">
      <input type="text" name="message" id="message-input" class="form-control me-2" placeholder="Type a message..." required>

        <!-- WhatsApp-style Send Button with icon -->
        <button type="submit" class="btn btn-success rounded-circle" style="width: 45px; height: 45px;">
            <i class="fas fa-paper-plane"></i>
        </button>
    </form>
</div>


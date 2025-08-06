<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat UI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    @vite('resources/js/app.js') <!-- Echo load hota yahan se -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS + Popper.js (required for dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>
<style>
    .message-bubble {
    max-width: 70%;
    padding: 10px 15px;
    margin: 5px 0;
    border-radius: 18px;
    font-size: 16px;
    display: inline-block;
    word-break: break-word;
}

/* Sender message (your message) */
.my-message {
    background-color: #dcf8c6;
    color: #000;
    align-self: flex-end;
    margin-left: auto;
}

/* Receiver message */
.other-message {
    background-color: #f0f0f0;
    color: #000;
    align-self: flex-start;
    margin-right: auto;
}
.message-bubble .dropdown {
    display: none;
}
.message-bubble:hover .dropdown {
    display: block;
}


</style>
<body data-user-id="{{ auth()->id() }}">

<div id="chat-messages" class="chat-messages p-3" style="overflow-y: auto; height: 80vh;">
    @foreach ($messages as $message)
   {{-- resources/views/messages/_message.blade.php --}}
@if ($message->from_id == auth()->id())
<div class="d-flex justify-content-end mb-2">
    <div class="position-relative message-bubble my-message">
        <div class="d-flex justify-content-between align-items-start">
            <div style="flex: 1;">{{ $message->message }}</div>
            <div class="dropdown ms-2">
                <button class="btn btn-sm p-0 border-0 bg-transparent text-dark" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu">
                    <a class="dropdown-item edit-message-btn" href="#" data-id="{{ $message->id }}" data-message="{{ $message->message }}">Edit</a>
                    <li>
                        <form action="{{ route('messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                            @csrf
                            @method('DELETE')
                            <button class="dropdown-item text-danger" type="submit">Delete</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        <small class="d-block mt-1 text-end text-muted" style="font-size: 10px;">
            {{ $message->created_at->format('h:i A') }}
        </small>
    </div>
</div>
@else
<div class="d-flex justify-content-start mb-2">
    <div class="position-relative message-bubble other-message">
        <div>{{ $message->message }}</div>
        <small class="d-block mt-1 text-end text-muted" style="font-size: 10px;">
            {{ $message->created_at->format('h:i A') }}
        </small>
    </div>
</div>
@endif

    @endforeach
</div>
<!-- layout/app.blade.php or your blade file -->
@vite('resources/js/app.js') <!-- This compiles and runs bootstrap.js -->
<!-- <script>
Echo.private('chat.' + currentUserId)
    .listen('MessageSent', (e) => {
        console.log("📩 New message received: ", e.message);
        const messageBox = document.querySelector('.chat-messages');

        const message = e.message;

        const isSender = message.from_id == currentUserId;

        const bubble = `
            <div class="d-flex ${isSender ? 'justify-content-end' : 'justify-content-start'} mb-2">
                <div class="position-relative" style="background-color: ${isSender ? '#dcf8c6' : '#f0f0f0'}; padding: 10px 15px; border-radius: ${isSender ? '15px 15px 0 15px' : '15px 15px 15px 0'}; max-width: 60%;">
                    <div>${message.message}</div>
                    <small class="d-block mt-1 text-end text-muted" style="font-size: 10px;">
                        ${new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                    </small>
                </div>
            </div>
        `;

        messageBox.insertAdjacentHTML('beforeend', bubble);
    });

</script> -->


      

<!-- <script>
    document.addEventListener('DOMContentLoaded', function () {
       const currentUserId = @json(auth()->id());

        if (typeof Echo !== 'undefined') {
            Echo.private('chat.' + currentUserId)
                .listen('MessageSent', (e) => {
                    $('#chat-window').append(event.message_html);

                    console.log("📩 New message received: ", e.message);
                    const messageBox = document.querySelector('.chat-messages');
                  const message = e.message;

        const isSender = message.from_id == currentUserId;

        const bubble = `
            <div class="d-flex ${isSender ? 'justify-content-end' : 'justify-content-start'} mb-2">
                <div class="position-relative" style="background-color: ${isSender ? '#dcf8c6' : '#f0f0f0'}; padding: 10px 15px; border-radius: ${isSender ? '15px 15px 0 15px' : '15px 15px 15px 0'}; max-width: 60%;">
                    <div>${message.message}</div>
                    <small class="d-block mt-1 text-end text-muted" style="font-size: 10px;">
                        ${new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                    </small>
                </div>
            </div>
        `;
                
        messageBox.insertAdjacentHTML('beforeend', bubble);

        if (!isSender) {
            const badge = document.getElementById('user-badge-' + message.from_id);
            if (badge) {
                let currentCount = parseInt(badge.textContent) || 0;
                badge.textContent = currentCount + 1;
                badge.classList.remove('d-none');
            }
    // Optionally scroll to bottom
        $('#chat-window').scrollTop($('#chat-window')[0].scrollHeight);
        }
    });
}
    });





</script> -->




</body>
</html>



<!-- Edit Message Modal -->
<div class="modal fade" id="editMessageModal" tabindex="-1" aria-labelledby="editMessageModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editMessageForm" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editMessageModalLabel">Edit Message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <textarea name="message" id="editMessageText" class="form-control" rows="4"></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-message-btn');

    editButtons.forEach(button => {
      button.addEventListener('click', function (e) {
        e.preventDefault(); // prevent link from navigating
        const messageId = this.getAttribute('data-id');
        const messageText = this.getAttribute('data-message');

        document.getElementById('editMessageText').value = messageText;
        document.getElementById('editMessageForm').action = `/messages/${messageId}`;

        const editModal = new bootstrap.Modal(document.getElementById('editMessageModal'));
        editModal.show();
      });
    });
  });
</script>


<script>
  const loggedInUserId = @json(auth()->id());
</script> 

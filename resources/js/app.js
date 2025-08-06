import './bootstrap';
import Echo from 'laravel-echo';

// 

// ✅ DOM Ready

document.addEventListener("DOMContentLoaded", function () {
    const chatWindow = document.getElementById('chat-window');
    if (!chatWindow) return;

    const chatBox = document.getElementById('chat-box');
    const form = document.getElementById('sendMessageForm');
    const currentUserId = chatWindow.dataset.currentUserId;
    const sendMessageUrl = chatWindow.dataset.sendMessageUrl;

    const scrollToBottom = () => {
        chatBox.scrollTop = chatBox.scrollHeight;
    };

    scrollToBottom();

    // ✅ Send Message
    if (form.dataset.listenerAttached !== "true") {
        form.addEventListener('submit', function(e){
            e.preventDefault();

            const formData = new FormData(form);
            const messageText = form.message.value.trim();
            if (!messageText) return;

            // 🟢 Show message instantly (bubble)
            const bubble = document.createElement('div');
            bubble.classList.add('d-flex', 'justify-content-end', 'mb-2');
            bubble.innerHTML = `
                <div class="position-relative" style="background-color: #dcf8c6; padding: 10px 15px; border-radius: 15px 15px 0 15px; max-width: 60%;">
                    <div>${messageText}</div>
                    <small class="text-muted d-block text-end mt-1" style="font-size: 10px;">Just now</small>
                </div>
            `;
            chatBox.appendChild(bubble);
            scrollToBottom();
                    
              // ✅ CLEAR INPUT IMMEDIATELY
                 form.message.value = '';

            // 📨 Send to server
            fetch(sendMessageUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            })
            .then(res => res.json())
            .then(() => {
                form.message.value = '';
            })
            .catch(console.error);
        });

        form.dataset.listenerAttached = "true";
    }



    
    // ✅ Listen for incoming messages
   window.Echo.private('chat.' + currentUserId)
    .listen('message.sent', (e) => {
            const isMyMessage = e.message.from_id == currentUserId;
            const alignClass = isMyMessage ? 'justify-content-end' : 'justify-content-start';
            const bgColor = isMyMessage ? '#dcf8c6' : '#f0f0f0';
            const borderRadius = isMyMessage ? '15px 15px 0 15px' : '15px 15px 15px 0';

           chatBox.insertAdjacentHTML('beforeend', e.message_html);
 if (e.message.from_id != currentUserId) {
            markMessageAsRead(e.message.id);
        }
      
            scrollToBottom();
        });
});


// Edit Message
$(document).on('click', '.edit-message', function () {
    let id = $(this).data('id');
    let oldMessage = $(this).data('message');
    let newMessage = prompt("Edit message:", oldMessage);

    if (newMessage) {
        $.post(`/messages/update/${id}`, {
            _token: '{{ csrf_token() }}',
            message: newMessage
        }, function (res) {
            if (res.success) {
                // Optionally update message text in DOM
                $(`#message-text-${id}`).text(res.message.message);
            }
        });
    }
});

// Delete Message
$(document).on('click', '.delete-message', function () {
    let id = $(this).data('id');

    if (confirm("Are you sure you want to delete this message?")) {
        $.ajax({
            url: `/messages/delete/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    $(`#message-${id}`).remove();
                }
            }
        });
    }
});



function markMessageAsRead(messageId) {
    fetch('/mark-as-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ message_id: messageId })
    });
}





document.querySelectorAll('.user-item').forEach((item) => {
    item.addEventListener('click', function () {
        const userId = this.getAttribute('data-user-id');
        const badge = document.getElementById('user-badge-' + userId);
        if (badge) {
            badge.textContent = '0';
            badge.classList.add('d-none');
        }

        // Mark messages as read in DB (optional)
        axios.post('/chat/mark-as-read', { user_id: userId });
    });
});


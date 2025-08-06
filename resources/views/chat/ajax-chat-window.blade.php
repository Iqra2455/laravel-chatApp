<div id="chat-window"
     data-current-user-id="{{ auth()->id() }}"
     data-chatting-with-id="{{ $user->id }}"
     data-send-message-url="{{ route('send.message') }}"
     style="flex-grow:1; display:flex; flex-direction:column;">

    @include('chat.chat-window', ['user' => $user, 'messages' => $messages])

</div>

<style>
.user-item {
    padding: 12px 15px !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    transition: background 0.3s, box-shadow 0.3s;
}

.user-item:hover {
    background-color: #e6e6e6 !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    border-radius: 8px;
}

.user-name {
    font-weight: 600;
    font-size: 16px;
    color: #111;
}
</style>

<div class="sidebar p-0" style="width: 300px; height: 100vh; background-color: white; border-right: 1px solid #ddd; overflow-y: auto;">
    <div class="p-3 border-bottom" style="background-color: white;">
        <h5 class="mb-0">Users</h5>
    </div>

    <ul class="list-group list-group-flush">
        @foreach($users as $user)
            <a href="{{ route('chat', $user->id) }}" 
               class="list-group-item list-group-item-action d-flex align-items-center justify-content-between mb-2 user-item"
               style="background-color: #f0f2f5; border: none; border-radius: 8px;">

                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/profile icon.png') }}" class="rounded-circle me-3" width="55" height="55" style="object-fit: cover; border: 2px solid #128C7E;">
                    <div class="user-name">
                        {{ $user->name }}
                       @if($user->unread > 0)
    <span id="user-badge-{{ $user->id }}" class="badge bg-danger ms-2">
    {{ $user->unread }}
</span>
@else
    <span id="user-badge-{{ $user->id }}" class="badge bg-danger ms-2 d-none">0</span>
@endif


                    </div>
                </div>

            </a>
        @endforeach
    </ul>
</div>


<div class="container">
    <h3>Order Notifications</h3>

    @if($notifications->count() > 0)
        @foreach($notifications as $note)
            <div class="card mb-2">
                <div class="card-body">
                    <p>{{ $note->message }}</p>
                    <small>Received: {{ $note->created_at->format('d-M-Y H:i') }}</small>
                </div>
            </div>
        @endforeach
    @else
        <p>No notifications yet.</p>
    @endif
</div>

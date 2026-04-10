@extends('components.layouts.authenticated-layout')

@section('content')
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h2 class="fw-semibold mb-4">Notifications</h2>

                                    @if($notifications->count())
                                        <ul class="list-group">
                                            @foreach($notifications as $notification)
                                                <li class="list-group-item">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                <strong>{{ $notification->data['title'] }}</strong>

                                <p class="mb-1">
                                    {{ $notification->data['message'] }}
                                </p>

                                <small class="text-muted">
                                    Assigned to: {{ $notification->data['assigned_user'] }} |
                                    Due: {{ $notification->data['due_date'] }}
                                </small>

                                <div class="mt-2">
                                    <x-link 
                                        href="{{ $notification->data['url'] }}" 
                                        class="btn btn-sm btn-outline-primary" 
                                        label="View Task" 
                                    />
                                </div>
                            </div>
                            <div>
                                @if(!$notification->read_at)
                                    <span class="badge bg-primary">New</span>
                                @else
                                    <span class="badge bg-secondary">Read</span>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-secondary text-center">
                No notifications found.
            </div>
        @endif
    </div>

    <div class="card-footer">
        {{ $notifications->links('pagination::bootstrap-5')  }}
    </div>
</div>
@endsection


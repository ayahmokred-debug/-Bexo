@extends('layouts.mymain')

@section('main')
    <div class="container">
        @if (auth()->user()->notifications->count())
           
                <div class="alert alert-warning  mx-auto text-right">
                     @foreach (auth()->user()->notifications as $notification)
                     
                    @if ($notification->read_at)
                        <i class="bi bi-envelope-open text-secondary me-2"></i>
                    @else
                        <i class="bi bi-envelope-fill text-primary me-2"></i>
                    @endif
                    {{ $notification->data['message'] }}
                    <br>
                    <hr>
                    {{--<span>{{ auth()->user()->unreadNotifications->count() }}</span> --}}
                    
                    @endforeach
                </div>
            
        @else
            <div class="alert text-center alert-warning mx-auto mt-4">
                لا توجد إشعارات
            </div>
        @endif
    </div>
@endsection

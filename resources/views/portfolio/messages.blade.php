@extends('layouts.portfolio')

@section('content')
<div style="max-width: 1000px; margin: 0 auto; padding: 2rem 0;">
    <h1 style="font-size: 3rem; margin-bottom: 2rem; text-align: center;">Messages from Contact Form</h1>
    
    @if($messages->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            @foreach($messages as $message)
                <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px; border-left: 4px solid #007acc;">
                    <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="color: #007acc; margin: 0;">{{ $message->subject }}</h3>
                        <small style="color: #ccc;">{{ $message->created_at->format('d M Y, H:i') }}</small>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <strong style="color: #007acc;">From:</strong> {{ $message->name }} ({{ $message->email }})
                    </div>
                    
                    <div style="background: #3a3a3a; padding: 1rem; border-radius: 5px; line-height: 1.6;">
                        {{ $message->message }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; color: #ccc; padding: 2rem;">
            <p>Belum ada pesan yang masuk.</p>
        </div>
    @endif
</div>
@endsection
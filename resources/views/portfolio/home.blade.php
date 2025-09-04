@extends('layouts.portfolio')

@section('content')
<div style="max-width: 800px; margin: 0 auto; text-align: center; padding: 4rem 0;">
    <h1 style="font-size: 4rem; margin-bottom: 1rem; font-weight: bold;">PortoFolio</h1>
    <h2 style="font-size: 2.5rem; margin-bottom: 2rem; color: #ccc;">Rohid Arkan</h2>
    
    <p style="font-size: 1.2rem; margin-bottom: 1rem;">
        Saya seorang <a href="#" style="color: #007acc; text-decoration: underline;">3D Modelling</a>
    </p>
    
    <p style="font-size: 1rem; line-height: 1.6; margin-bottom: 3rem; color: #ccc; max-width: 600px; margin-left: auto; margin-right: auto;">
        Passionate about creating exceptional digital experiences that blend innovative design with functional development. Let's bring your vision to life.
    </p>
    
    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="{{ route('portfolio') }}" style="background: white; color: black; padding: 12px 24px; border-radius: 25px; text-decoration: none; font-weight: bold;">Karya Saya</a>
        <a href="{{ route('contact') }}" style="background: transparent; color: white; padding: 12px 24px; border-radius: 25px; text-decoration: none; border: 2px solid white;">Hubungi Saya</a>
    </div>
    
    <div style="margin-top: 4rem;">
        <div style="width: 200px; height: 200px; margin: 0 auto; border-radius: 50%; overflow: hidden; border: 4px solid #007acc;">
            <img src="images/kontak.png" alt="Rohid Arkan" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </div>
</div>
@endsection
```
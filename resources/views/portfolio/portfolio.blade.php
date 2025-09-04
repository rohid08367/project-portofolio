@extends('layouts.portfolio')

@section('content')
<div style="max-width: 1000px; margin: 0 auto; padding: 2rem 0;">
    <h1 style="font-size: 3rem; margin-bottom: 2rem; text-align: center;">Portofolio Saya</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <div style="background: #2a2a2a; border-radius: 10px; overflow: hidden;">
            <div style="height: 700px; background: linear-gradient(135deg, #007acc, #00c4a7); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                <img src="images/hotel.png" alt="Rohid Arkan" style="width: 100%; height: 100%; object-fit: cover;">
                
            </div>
            <div style="padding: 1.5rem;">
                <h3 style="color: #007acc; margin-bottom: 0.5rem;">UI/UX Design</h3>
                <p style="color: #ccc; margin-bottom: 1rem; font-size: 0.9rem;">
                    Full-featured online store built with Laravel and modern payment integration.
                </p>
                <div style="display: flex; gap: 0.5rem;">
                    <span style="background: #007acc; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Figma</span>
                </div>
            </div>
        </div>
        
        <div style="background: #2a2a2a; border-radius: 10px; overflow: hidden;">
            <div style="height: 200px; background: linear-gradient(135deg, #ff6b6b, #feca57); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                📱
            </div>
            <div style="padding: 1.5rem;">
                <h3 style="color: #007acc; margin-bottom: 0.5rem;">Task Management App</h3>
                <p style="color: #ccc; margin-bottom: 1rem; font-size: 0.9rem;">
                    Collaborative project management tool with real-time updates and team features.
                </p>
                <div style="display: flex; gap: 0.5rem;">
                    <span style="background: #007acc; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Laravel</span>
                    <span style="background: #007acc; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Vue.js</span>
                </div>
            </div>
        </div>
        
        <div style="background: #2a2a2a; border-radius: 10px; overflow: hidden;">
            <div style="height: 200px; background: linear-gradient(135deg, #a55eea, #26de81); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                📊
            </div>
            <div style="padding: 1.5rem;">
                <h3 style="color: #007acc; margin-bottom: 0.5rem;">Analytics Dashboard</h3>
                <p style="color: #ccc; margin-bottom: 1rem; font-size: 0.9rem;">
                    Comprehensive business intelligence dashboard with interactive charts and reports.
                </p>
                <div style="display: flex; gap: 0.5rem;">
                    <span style="background: #007acc; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Laravel</span>
                    <span style="background: #007acc; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Chart.js</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
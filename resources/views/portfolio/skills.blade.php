@extends('layouts.portfolio')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem 0;">
    <h1 style="font-size: 3rem; margin-bottom: 2rem; text-align: center;">Keahlian</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #007acc; margin-bottom: 1rem;">Web Development</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;">• Laravel</li>
                <li style="margin-bottom: 0.5rem;">• HTML & CSS</li>
                <li style="margin-bottom: 0.5rem;">• JavaScript</li>
                <li style="margin-bottom: 0.5rem;">• Bootstrap</li>
                <li style="margin-bottom: 0.5rem;">NB:Pemula</li>
            </ul>
        </div>
        
        <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #007acc; margin-bottom: 1rem;">UI/UX Design</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;">• Figma</li>
            </ul>
        </div>
        
        <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #007acc; margin-bottom: 1rem;">Tools & Others</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;">• GitHub</li>
                <li style="margin-bottom: 0.5rem;">NB:Pemula</li>
            </ul>
        </div>

        <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #007acc; margin-bottom: 1rem;">3D Modelling</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 0.5rem;">• Blender</li>
                <li style="margin-bottom: 0.5rem;">NB:Pemula</li>
            </ul>
        </div>


    </div>
</div>
@endsection
```
@extends('layouts.portfolio')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem 0;">
    <h1 style="font-size: 3rem; margin-bottom: 2rem; text-align: center;">Tentang Saya</h1>
    
    <div style="background: #2a2a2a; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
        <h2 style="color: #007acc; margin-bottom: 1rem;">Hai! Saya Rohid Arkan</h2>
        <p style="line-height: 1.6; margin-bottom: 1rem;">
            Saya adalah Siswa SMK telkom 01 Medan.Saat ini saya sedang mengembangkan keterampilan di bidang 3D Modelling, HTML, CSS, UI/UX Design, dan Laravel. Walaupun saya masih pemula, saya memiliki semangat untuk terus belajar dan mencoba hal-hal baru.
        </p>
        <p style="line-height: 1.6;">
            Saya percaya bahwa setiap proyek adalah kesempatan untuk berkembang, dan saya selalu berusaha menciptakan karya yang tidak hanya fungsional, tetapi juga memiliki nilai estetika. Portofolio ini adalah kumpulan hasil belajar saya sejauh ini, dan saya terbuka untuk terus berkolaborasi serta menerima masukan.
        </p>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
        <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #007acc; margin-bottom: 1rem;">Pengalaman</h3>
            <p>1,5 tahun di 3d modelling</p>
        </div>
        <div style="background: #2a2a2a; padding: 1.5rem; border-radius: 10px;">
            <h3 style="color: #007acc; margin-bottom: 1rem;">Projek</h3>
            <p>5 projek berhasil terselesaikan</p>
        </div>
    </div>
</div>
@endsection
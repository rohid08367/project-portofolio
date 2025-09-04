@extends('layouts.portfolio')

@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 2rem 0;">
    <h1 style="font-size: 3rem; margin-bottom: 2rem; text-align: center;">Hubungi Saya</h1>
    
    <div style="background: #2a2a2a; padding: 2rem; border-radius: 10px; margin-bottom: 2rem;">
        <p style="text-align: center; margin-bottom: 2rem; font-size: 1.1rem; color: #ccc;">
            Let's discuss your next project or just say hello!
        </p>
        
        <!-- Form untuk WhatsApp -->
        <form id="contactForm" onsubmit="sendToWhatsApp(event)" style="display: flex; flex-direction: column; gap: 1rem;">
            @csrf
            <input type="text" id="name" name="name" placeholder="Your Name" required style="padding: 12px; border: none; border-radius: 5px; background: #3a3a3a; color: white;">
            
            <input type="email" id="email" name="email" placeholder="Your Email" required style="padding: 12px; border: none; border-radius: 5px; background: #3a3a3a; color: white;">
            
            <input type="text" id="subject" name="subject" placeholder="Subject" required style="padding: 12px; border: none; border-radius: 5px; background: #3a3a3a; color: white;">
            
            <textarea id="message" name="message" placeholder="Your Message" rows="5" required style="padding: 12px; border: none; border-radius: 5px; background: #3a3a3a; color: white; resize: vertical;"></textarea>
            
            <!-- Toggle untuk pilih metode pengiriman -->
            <div style="display: flex; gap: 1rem; margin: 1rem 0;">
                <label style="display: flex; align-items: center; color: #ccc;">
                    <input type="radio" name="send_method" value="whatsapp" checked style="margin-right: 0.5rem;">
                    Kirim ke Whatsapp
                </label>
                <label style="display: flex; align-items: center; color: #ccc;">
                    <input type="radio" name="send_method" value="database" style="margin-right: 0.5rem;">
                    Kirim Ke Admin
                </label>
            </div>
            
            <button type="submit" style="background: #007acc; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; font-weight: bold;">Send Message</button>
        </form>
    </div>
    
    <div style="text-align: center;">
        <h3 style="color: #007acc; margin-bottom: 1rem;">Or reach me directly:</h3>
        <p style="margin-bottom: 0.5rem;">📧 rohidarkan08@gmail.com</p>
        <p style="margin-bottom: 0.5rem;">📱 +62 857-8383-1410</p>
        <p>📍 Medan, Sumatera Utara, Indonesia</p>
    </div>
</div>

<script>
function sendToWhatsApp(event) {
    event.preventDefault();
    
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const subject = document.getElementById('subject').value;
    const message = document.getElementById('message').value;
    const method = document.querySelector('input[name="send_method"]:checked').value;
    
    if (method === 'whatsapp') {
        // Format pesan untuk WhatsApp
        const whatsappMessage = `Halo! Saya ${name}%0A%0A` +
                               `Email: ${email}%0A` +
                               `Subject: ${subject}%0A%0A` +
                               `Pesan:%0A${message}%0A%0A` +
                               `Terima kasih!`;
        
        // Ganti dengan nomor WhatsApp Anda (tanpa tanda +)
        const phoneNumber = '6285831302629'; // Ganti dengan nomor Anda
        const whatsappURL = `https://wa.me/${phoneNumber}?text=${whatsappMessage}`;
        
        window.open(whatsappURL, '_blank');
        
        // Reset form
        document.getElementById('contactForm').reset();
        alert('Pesan akan dikirim ke WhatsApp!');
        
    } else {
        // Kirim ke database
        sendToDatabase();
    }
}

function sendToDatabase() {
    const formData = new FormData(document.getElementById('contactForm'));
    
    fetch('{{ route("contact.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pesan berhasil disimpan ke database!');
            document.getElementById('contactForm').reset();
        } else {
            alert('Terjadi kesalahan: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengirim pesan.');
    });
}
</script>
@endsection
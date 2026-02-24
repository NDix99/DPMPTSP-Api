<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivitas Mencurigakan Terdeteksi</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0; font-size: 24px;">⚠️ Aktivitas Mencurigakan Terdeteksi</h1>
    </div>
    
    <div style="background: #fff; padding: 30px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 10px 10px;">
        <p style="font-size: 16px; margin-bottom: 20px;">Halo <strong>{{ $log->user->name ?? 'User' }}</strong>,</p>
        
        <p style="font-size: 14px; color: #dc2626; background: #fee2e2; padding: 15px; border-radius: 5px; border-left: 4px solid #dc2626;">
            Kami mendeteksi aktivitas mencurigakan pada akun Anda. Jika ini bukan Anda, segera amankan akun Anda.
        </p>
        
        <div style="background: #f9fafb; padding: 20px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin-top: 0; color: #111827; font-size: 16px;">Detail Aktivitas:</h3>
            <table style="width: 100%; font-size: 14px;">
                <tr>
                    <td style="padding: 8px 0; color: #6b7280; width: 40%;">Jenis Aktivitas:</td>
                    <td style="padding: 8px 0; font-weight: bold;">{{ ucfirst(str_replace('_', ' ', $log->type)) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Deskripsi:</td>
                    <td style="padding: 8px 0;">{{ $log->description }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">IP Address:</td>
                    <td style="padding: 8px 0; font-family: monospace;">{{ $log->ip_address }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Device:</td>
                    <td style="padding: 8px 0;">{{ ucfirst($log->device_type) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Browser:</td>
                    <td style="padding: 8px 0;">{{ $log->browser }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Platform:</td>
                    <td style="padding: 8px 0;">{{ $log->platform }}</td>
                </tr>
                @if($log->location)
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Lokasi:</td>
                    <td style="padding: 8px 0;">{{ $log->location }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Waktu:</td>
                    <td style="padding: 8px 0;">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                </tr>
            </table>
        </div>
        
        <div style="background: #fef3c7; padding: 15px; border-radius: 5px; border-left: 4px solid #f59e0b; margin: 20px 0;">
            <h4 style="margin: 0 0 10px 0; color: #92400e; font-size: 14px;">🔒 Langkah Keamanan yang Disarankan:</h4>
            <ul style="margin: 0; padding-left: 20px; color: #78350f; font-size: 13px;">
                <li>Segera ubah password Anda jika aktivitas ini bukan dari Anda</li>
                <li>Periksa aktivitas login terakhir di dashboard</li>
                <li>Aktifkan verifikasi 2 faktor jika tersedia</li>
                <li>Jangan bagikan password Anda kepada siapapun</li>
            </ul>
        </div>
        
        <p style="font-size: 13px; color: #6b7280; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            Email ini dikirim secara otomatis oleh sistem keamanan DPMPTSP Kabupaten Madiun.<br>
            Jika Anda memiliki pertanyaan, silakan hubungi administrator sistem.
        </p>
    </div>
    
    <div style="text-align: center; margin-top: 20px; color: #9ca3af; font-size: 12px;">
        <p>&copy; {{ date('Y') }} DPMPTSP Kabupaten Madiun. All rights reserved.</p>
    </div>
</body>
</html>

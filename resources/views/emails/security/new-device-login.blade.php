<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login dari Device Baru</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0; font-size: 24px;">🔐 Login Terdeteksi</h1>
    </div>
    
    <div style="background: #fff; padding: 30px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 10px 10px;">
        <p style="font-size: 16px; margin-bottom: 20px;">Halo <strong>{{ $log->user->name ?? 'User' }}</strong>,</p>
        
        <p style="font-size: 14px;">
            @if($log->metadata['new_device'] ?? false)
                Kami mendeteksi login ke akun Anda dari <strong>device atau lokasi baru</strong>.
            @else
                Kami menginformasikan bahwa Anda telah login ke sistem.
            @endif
        </p>
        
        <div style="background: #f9fafb; padding: 20px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin-top: 0; color: #111827; font-size: 16px;">Detail Login:</h3>
            <table style="width: 100%; font-size: 14px;">
                <tr>
                    <td style="padding: 8px 0; color: #6b7280; width: 40%;">IP Address:</td>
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
        
        @if($log->metadata['new_device'] ?? false)
        <div style="background: #fef3c7; padding: 15px; border-radius: 5px; border-left: 4px solid #f59e0b; margin: 20px 0;">
            <p style="margin: 0; color: #92400e; font-size: 13px;">
                <strong>⚠️ Bukan Anda?</strong><br>
                Jika Anda tidak melakukan login ini, segera ubah password Anda dan hubungi administrator sistem.
            </p>
        </div>
        @else
        <div style="background: #dbeafe; padding: 15px; border-radius: 5px; border-left: 4px solid #3b82f6; margin: 20px 0;">
            <p style="margin: 0; color: #1e40af; font-size: 13px;">
                <strong>ℹ️ Informasi:</strong><br>
                @if(in_array($log->user->role ?? '', ['ADMIN', 'SUPERADMIN']))
                    Sebagai {{ $log->user->role }}, Anda akan menerima notifikasi setiap kali login untuk keamanan tambahan.
                @else
                    Ini adalah notifikasi keamanan untuk login dari device baru.
                @endif
            </p>
        </div>
        @endif
        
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

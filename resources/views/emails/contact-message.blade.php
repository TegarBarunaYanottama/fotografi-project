<!DOCTYPE html>
<html>
<head>
    <title>Pesan Kontak Baru</title>
</head>
<body>
    <h2>Anda menerima pesan baru dari:</h2>
    <p><strong>Nama:</strong> {{ $messageData['name'] }}</p>
    <p><strong>Email:</strong> {{ $messageData['email'] }}</p>
    <p><strong>Telepon:</strong> {{ $messageData['phone'] ?? 'Tidak ada' }}</p>
    <p><strong>Pesan:</strong></p>
    <p>{{ $messageData['message'] }}</p>
    <hr>
    <p>Dikirim pada: {{ now()->format('d M Y H:i') }}</p>
</body>
</html>
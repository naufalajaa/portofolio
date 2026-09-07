<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Contact Portfolio</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>Pesan Baru dari Portfolio</h2>

    <p>
        Anda menerima pesan baru melalui halaman Contact.
    </p>php artisan optimize:clear

    <hr>

    <p>
        <strong>Nama:</strong><br>
        {{ $data['nama'] }}
    </p>

    <p>
        <strong>Email:</strong><br>
        {{ $data['email'] }}
    </p>

    <p>
        <strong>Subject:</strong><br>
        {{ $data['subject'] }}
    </p>

    <p>
        <strong>Pesan:</strong><br>
        {!! nl2br(e($data['pesan'])) !!}
    </p>

    <hr>

    <p style="font-size: 12px; color: #777;">
        Email ini dikirim melalui website portfolio.
    </p>

</body>

</html>
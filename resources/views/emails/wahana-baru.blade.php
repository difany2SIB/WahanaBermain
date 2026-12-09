
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Wahana Baru Telah Hadir!</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background-color: white; padding: 25px; border-radius: 10px;">

        <h2 style="color: #e67e22; text-align: center;">
            🎡 Wahana Baru Telah Hadir!
        </h2>

        <p>Halo Customer WahanaBermain!</p>

        <p>
            Kami punya kabar gembira untuk kamu.
            Wahana baru telah hadir dan siap memberikan pengalaman bermain yang seru!
        </p>

        <h3>{{ $wahana->nama_wahana }}</h3>

        <p><strong>Deskripsi:</strong> {{ $wahana->deskripsi }}</p>

        <p><strong>Lokasi:</strong> {{ $wahana->lokasi }}</p>

        <p><strong>Harga Tiket:</strong> Rp{{ number_format($wahana->harga_tiket, 0, ',', '.') }}</p>

        <p><strong>Jam Operasional:</strong> {{ $wahana->jam_operasional }}</p>

        <p>
            Yuk, ajak teman dan keluarga untuk menikmati wahana baru ini!
        </p>

        <p>Terima kasih telah menjadi bagian dari WahanaBermain.</p>

        <p>
            Salam seru,<br>
            <strong>Tim WahanaBermain 🎠</strong>
        </p>

    </div>

</body>
</html>

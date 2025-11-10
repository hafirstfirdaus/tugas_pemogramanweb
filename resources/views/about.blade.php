<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">MyWebsite</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/about">About</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-5">
        <div class="container text-center">
            <h1 class="fw-bold mb-3">About Us</h1>
            <p class="text-muted mb-4">
                Kami adalah tim pengembang yang berdedikasi untuk menciptakan solusi digital yang efisien dan inovatif.
                Website ini dibuat menggunakan <strong>Laravel</strong> sebagai framework utama, dengan fokus pada performa dan pengalaman pengguna.
            </p>

            <img src="https://via.placeholder.com/600x300" class="img-fluid rounded shadow mb-4" alt="About Image">

            <h3 class="fw-semibold mt-4">Visi Kami</h3>
            <p>Membawa teknologi ke semua orang dengan cara yang sederhana dan bermanfaat.</p>

            <h3 class="fw-semibold mt-4">Misi Kami</h3>
            <ul class="list-unstyled">
                <li>✅ Mengembangkan aplikasi yang mudah digunakan.</li>
                <li>✅ Meningkatkan efisiensi proses digitalisasi.</li>
                <li>✅ Memberikan pengalaman terbaik kepada pengguna.</li>
            </ul>
        </div>
    </section>

    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">© {{ date('Y') }} MyWebsite. All rights reserved.</p>
    </footer>

</body>
</html>

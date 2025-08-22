<?php
$projects = [
    [
        'title' => 'Project 1',
        'description' => 'Loren ipsum dolor sit amet, consectetur adipiscing elit.',
        'url' => '/soal-2-homepage'
    ],
    [
        'title' => 'Project 2',
        'description' => 'Loren ipsum dolor sit amet, consectetur adipiscing elit.',
        'url' => '/soal-2-homepage'
    ],
    [
        'title' => 'Project 3',
        'description' => 'Loren ipsum dolor sit amet, consectetur adipiscing elit.',
        'url' => '/soal-2-homepage'
    ],
];
?>
<!doctype html>
<html lang="en">

<head>
    <title>Soal 2 Homepage</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="Portofolio Saka - Proyek PHP, desain web, dan aplikasi">

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
</head>

<body>
    <header>
        <nav
            class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">Soal 2</a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#home" aria-current="page">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#project">Projects</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <section id="home" class="container mt-5">
            <h1>Selamat Datang di Portofolio Saka</h1>
        </section>
        <section id="project" class="container mt-5">
            <h2>Proyek Saya</h2>
            <p>Beberapa proyek yang telah saya kerjakan:</p>
            <div class="row">
                <?php foreach ($projects as $project) : ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($project['title']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($project['description']) ?></p>
                                <a href="<?= $project['url'] ?>" class="btn btn-primary">Lihat Proyek</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </section>
        <section id="contact" class="container mt-5">
            <h2>Hubungi Saya</h2>
            <p>Email: saka@sakarioka.com</p>

            <form action="send_message.php" method="post" class="mt-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama Anda"
                        required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Pesan</label>
                    <textarea
                        class="form-control"
                        id="message"
                        name="message"
                        rows="4"
                        placeholder="Tulis pesan Anda..."
                        required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Kirim</button>
            </form>
        </section>
    </main>
    <footer>
        <div class="container-fluid bg-light text-center py-3">
            &copy; <?php echo date('Y') ?> Saka. All rights reserved.
        </div>
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>
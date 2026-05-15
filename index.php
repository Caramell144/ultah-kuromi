<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuromi Birthday Surprise! 😈💖</title>
    <style>
        body {
            /* Warna latar belakang ungu gelap khas Kuromi */
            background-color: #2b114d;
            font-family: 'Courier New', Courier, monospace; /* Gaya font kode */
            color: #d8b6ff; /* Warna teks ungu muda */
            text-align: center;
            overflow: hidden;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* Ikon Kuromi di bagian atas */
        .kuromi-header {
            width: 100px;
            margin-bottom: 20px;
        }

        h1 {
            color: #ff8dfd; /* Pink cerah Kuromi */
            text-shadow: 2px 2px 5px #000;
        }

        /* Tombol "Jangan Diklik" bertema */
        #tombol-lucu {
            padding: 15px 30px;
            font-size: 20px;
            font-weight: bold;
            background-color: #ff48b0; /* Pink fuchsia */
            color: black;
            border: 2px solid #ff8dfd;
            border-radius: 50px;
            cursor: pointer;
            position: absolute;
            transition: 0.1s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.5);
        }

        /* Gaya Balon Kuromi yang melayang */
        .balloon {
            width: 40px;
            height: 40px;
            background: linear-gradient(#2b114d, #3c1e6e); /* Gradasi ungu */
            border-radius: 50%;
            position: absolute;
            bottom: -50px;
            animation: moveUp linear forwards;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.4);
        }

        /* Tambahkan tengkorak kecil di dalam balon */
        .balloon::after {
            content: "💀";
            font-size: 20px;
            opacity: 0.5;
        }

        @keyframes moveUp {
            to {
                transform: translateY(-120vh);
            }
        }

        .hasil-kejutan {
            display: none;
            z-index: 10;
        }

        .poto-adik {
            width: 250px;
            border: 8px solid #ff8dfd; /* Bingkai pink */
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.8);
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <img src="https://via.placeholder.com/100/ff48b0/000000?text=%F0%9F%98%88" alt="Kuromi Icon" class="kuromi-header">
    
    <h1 id="judul">Peringatan Kuromi! 😈</h1>
    <p>Ada tantangan di bawah...</p>

    <div id="kejutan-area" class="hasil-kejutan">
        <h2>SELAMAT ULANG TAHUN! 🎉💖</h2>
        <img src="https://via.placeholder.com/250/ff8dfd/333333?text=HBD+Adik!+%F0%9F%A6%8B" alt="Foto Ultah" class="poto-adik">
    </div>

    <button id="tombol-lucu">Coba Klik!</button>

    <audio id="musik-ultah" src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"></audio>

    <script>
        const tombol = document.getElementById('tombol-lucu');
        const judul = document.getElementById('judul');
        const kejutanArea = document.getElementById('kejutan-area');
        const musik = document.getElementById('musik-ultah');

        // GAME: Tombol menghindar
        tombol.addEventListener('mouseover', function() {
            // Logika agar tombol tidak bisa diklik dan berpindah posisi
            const x = Math.random() * (window.innerWidth - tombol.clientWidth);
            const y = Math.random() * (window.innerHeight - tombol.clientHeight);
            tombol.style.left = x + 'px';
            tombol.style.top = y + 'px';
            judul.innerText = "Hehe! Gak bisa diklik kan? 😜";
        });

        // Saat berhasil diklik (Kejutan)
        tombol.addEventListener('click', function() {
            judul.innerText = "YAY! KAMU BERHASIL! 💖✨";
            tombol.style.display = 'none';
            kejutanArea.style.display = 'block';
            musik.play(); // Putar musik
            
            // Jalankan fungsi balon Kuromi
            showKuromiSurprise();
        });

        // Fungsi balon Kuromi (dimodifikasi dari kode kamu)
        function showKuromiSurprise() {
            for(let i=0; i<40; i++) {
                let balloon = document.createElement("div");
                balloon.className = "balloon";
                // Posisi horizontal acak
                balloon.style.left = Math.random() * 100 + "vw";
                // Warna acak tapi tetap di palet ungu/pink
                balloon.style.backgroundColor = `hsl(${260 + Math.random() * 60}, 60%, ${50 + Math.random() * 20}%)`;
                // Durasi animasi acak (kecepatan berbeda)
                balloon.style.animationDuration = (Math.random() * 4 + 3) + "s";
                
                document.body.appendChild(balloon);
            }
        }
    </script>
</body>
</html>
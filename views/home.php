<section class="hero" id="home">
    <div class="hero-content">
        <h1 style="background: linear-gradient(to bottom, #fff 40%, #ff9d00); -webkit-background-clip: text; -webkit-text-fill-color: transparent; filter: drop-shadow(0 0 10px rgba(255, 157, 0, 0.3));">JOKI MLBB</h1>
        <p>Push   Rank    Cepat, Aman, dan    Terpercaya.</p>
    </div>
</section>

<section class="menu" id="menu">
    <h2 style="background: linear-gradient(90deg, #fff, #ff9d00, #fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; font-size: 2.5rem; font-family: 'Poppins', sans-serif; margin-bottom: 50px;">Daftar Harga Joki</h2>
    <div class="grid">
        <?php foreach($menu as $m): ?>
        <div class="card" style="border: 1px solid transparent; background-image: linear-gradient(#161b22, #161b22), linear-gradient(135deg, #30363d, #ff9d00); background-origin: border-box; background-clip: content-box, border-box;">
            <div class="card-img">
                <img src="assets/images/<?= $m['gambar']; ?>" alt="Rank">
            </div>
            <div class="card-body">
                <h3><?= $m['nama']; ?></h3>
                <p style="background: linear-gradient(90deg, #ff9d00, #fff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900;"><?= $m['harga']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="order" style="padding: 80px 20px; background: #0a0e14; text-align: center; color: white;">
    <h2 style="font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 2.5rem; margin-bottom: 10px;">Isi Data Akun</h2>
    <p style="color: #8b949e; margin-bottom: 40px;">Lengkapi data akun sebelum melakukan checkout ke admin</p>

    <div style="max-width: 500px; margin: 0 auto; background: #161b22; padding: 35px; border-radius: 20px; border: 1px solid #30363d; box-shadow: 0 10px 40px rgba(0,0,0,0.7); position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, #ff9d00, #ff0033);"></div>
        
        <h3 style="color: #ff9d00; font-family: 'Poppins', sans-serif; font-size: 1.1rem; margin-bottom: 25px; text-transform: uppercase; font-weight: 700;">Form Order Joki</h3>
        
        <form style="display: flex; flex-direction: column; gap: 15px;">
            <input type="text" placeholder="Email / No HP (Login)" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #30363d; background: #0a0e14; color: white; outline: none; box-sizing: border-box;">
            
            <input type="password" placeholder="Password" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #30363d; background: #0a0e14; color: white; outline: none; box-sizing: border-box;">
            
            <select style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #30363d; background: #0a0e14; color: #8b949e; outline: none; box-sizing: border-box;">
                <option value="" disabled selected>Login Via</option>
                <option>Moonton</option>
                <option>VK</option>
                <option>TikTok</option>
                <option>Facebook</option>
            </select>

            <input type="text" placeholder="Nickname Akun" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #30363d; background: #0a0e14; color: white; outline: none; box-sizing: border-box;">

            <textarea rows="3" placeholder="Catatan (Contoh: Request Hero)" style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #30363d; background: #0a0e14; color: white; outline: none; resize: none; box-sizing: border-box;"></textarea>
            
            <button type="button" style="background: linear-gradient(90deg, #ff9d00, #ffc800); color: black; border: none; padding: 15px; border-radius: 12px; font-weight: 800; cursor: pointer; text-transform: uppercase; margin-top: 10px; box-shadow: 0 5px 15px rgba(255, 157, 0, 0.3);">
                Simpan Data Akun
            </button>
        </form>
    </div>
</section>

<section class="simple-contact" id="contact" style="text-align: center; padding: 80px 20px; background: #0a0e14;">
    <h2 style="color: white; font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 2.5rem;">Hubungi Kami</h2>
    <p style="color: #8b949e; margin-bottom: 30px;">Klik tombol di bawah untuk hubungi admin</p>
    
    <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
        <a href="https://wa.me/6281234567890" target="_blank" style="background: #25d366; color: white; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; display: inline-flex; align-items: center; gap: 10px;">
            <i class="fab fa-whatsapp"></i> Chat Admin Sekarang
        </a>

        <a href="https://instagram.com/username_kamu" target="_blank" style="background: linear-gradient(45deg, #f09433, #e31c5f, #d1279b, #bc1888); color: white; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; display: inline-flex; align-items: center; gap: 10px;">
            <i class="fab fa-instagram"></i> Follow Instagram
        </a>
    </div>

    <div style="margin-top: 50px; display: flex; justify-content: center; gap: 30px;">
        <a href="#" style="color: #e1306c; font-size: 1.8rem;"><i class="fab fa-instagram"></i></a>
        <a href="#" style="color: #ffffff; font-size: 1.8rem;"><i class="fab fa-tiktok"></i></a>
        <a href="#" style="color: #1da1f2; font-size: 1.8rem;"><i class="fab fa-twitter"></i></a>
        <a href="#" style="color: #1877f2; font-size: 1.8rem;"><i class="fab fa-facebook"></i></a>
    </div>
</section>
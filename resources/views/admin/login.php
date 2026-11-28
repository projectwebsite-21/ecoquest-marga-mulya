<?php
use App\Core\Security;
$hasServerError = !empty($flashError);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login CMS — Desa Marga Mulya</title>
    <link rel="icon" type="image/svg+xml" href="/assets/img/logo-desa.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-gradient-to-br from-emerald-900 to-teal-800 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8">
        <div class="flex items-center gap-3 mb-6">
            <!-- Sesuaikan ke logo-desa.png jika Anda memakai file PNG -->
            <img src="/assets/img/logo-desa.png" alt="Logo" class="w-11 h-11 object-contain">
            <div>
                <h1 class="font-extrabold text-xl text-slate-900">Login CMS Admin</h1>
                <p class="text-xs text-slate-500">Portal Resmi Desa Marga Mulya</p>
            </div>
        </div>

        <?php if ($hasServerError): ?>
            <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-2.5 rounded-xl text-sm font-medium">
                <?= Security::e($flashError) ?>
            </div>
        <?php endif; ?>

        <form id="admin-login-form" method="POST" action="/admin/login" novalidate class="space-y-3">
            <?= Security::csrfField() ?>

            <div class="t-input-wrap" id="wrap-email">
                <label for="login-email" class="block text-sm font-semibold text-slate-700 mb-1">Email Admin</label>
                <input id="login-email" type="email" name="email" required placeholder="admin@margamulya.desa.id"
                    class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50">
                <p class="t-error-msg mt-1" id="err-email">Masukkan alamat email admin yang valid.</p>
            </div>

            <div class="t-input-wrap" id="wrap-password">
                <label for="login-password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input id="login-password" type="password" name="password" required placeholder="••••••••"
                    class="t-input w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50">
                <p class="t-error-msg mt-1" id="err-password">Kata sandi wajib diisi.</p>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-100 text-center">
            <a href="/" class="text-xs text-emerald-700 font-semibold hover:underline">&larr; Kembali ke Website Publik</a>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('admin-login-form');
        const wrapEmail = document.getElementById('wrap-email');
        const inputEmail = document.getElementById('login-email');
        const errEmail = document.getElementById('err-email');

        const wrapPass = document.getElementById('wrap-password');
        const inputPass = document.getElementById('login-password');
        const errPass = document.getElementById('err-password');

        const timers = new WeakMap();

        const triggerError = (wrap, input, msgEl, customText) => {
            if (customText && msgEl) msgEl.textContent = customText;
            wrap.classList.add('is-error');
            input.classList.add('is-error');

            // Restart shake animation dengan force reflow
            input.classList.remove('is-shaking');
            void input.offsetWidth;
            input.classList.add('is-shaking');

            // Auto-revert setelah --revert-hold (3000ms)
            clearTimeout(timers.get(input));
            timers.set(input, setTimeout(() => {
                wrap.classList.remove('is-error');
                input.classList.remove('is-error', 'is-shaking');
            }, 3000));
        };

        const clearOnType = (wrap, input) => {
            input.addEventListener('input', () => {
                clearTimeout(timers.get(input));
                wrap.classList.remove('is-error');
                input.classList.remove('is-error', 'is-shaking');
            });
        };
        clearOnType(wrapEmail, inputEmail);
        clearOnType(wrapPass, inputPass);

        // Jika server mengembalikan error login salah, langsung getarkan kedua input
        <?php if ($hasServerError): ?>
        triggerError(wrapEmail, inputEmail, errEmail, 'Periksa kembali email Anda.');
        triggerError(wrapPass, inputPass, errPass, 'Atau kata sandi yang Anda masukkan salah.');
        <?php endif; ?>

        // Validasi instan sebelum form dikirim ke server
        form.addEventListener('submit', (e) => {
            let valid = true;
            const emailVal = inputEmail.value.trim();
            const passVal = inputPass.value;

            if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                triggerError(wrapEmail, inputEmail, errEmail, 'Masukkan alamat email admin yang valid.');
                valid = false;
            }
            if (!passVal) {
                triggerError(wrapPass, inputPass, errPass, 'Kata sandi tidak boleh kosong.');
                valid = false;
            }
            if (!valid) {
                e.preventDefault();
            }
        });
    });
    </script>
</body>
</html>
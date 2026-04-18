<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - EverAfter</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="flex-center" style="min-height:100vh;background:var(--cream-50);">

<div class="card" style="width:100%;max-width:400px;">
    <div class="card-body">
        <h2 class="text-center mb-3">Login Admin</h2>

        <!-- ERROR MESSAGE -->
        <div id="errorBox" style="display:none;background:#fee2e2;color:#991b1b;padding:.6rem;border-radius:8px;margin-bottom:1rem;font-size:.85rem;"></div>

        <!-- FORM -->
        <form id="loginForm">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-full">Masuk</button>
        </form>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e){
    e.preventDefault();

    const form = new FormData(this);

    fetch("{{ route('admin.login.post') }}", {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: form
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            window.location.href = "/admin";
        } else {
            const box = document.getElementById('errorBox');
            box.style.display = 'block';
            box.innerText = data.message ?? 'Email atau password salah';
        }
    })
    .catch(() => {
        alert('Terjadi kesalahan server');
    });
});
</script>

</body>
</html>
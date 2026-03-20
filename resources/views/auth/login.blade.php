<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - CafePOS</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-warm-white min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-espresso rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-espresso">CafePOS</h1>
            <p class="text-warm-gray text-sm">เข้าสู่ระบบจัดการร้าน</p>
        </div>

        <div class="card">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="text-sm font-medium text-espresso mb-1 block">อีเมล</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="input-field" placeholder="admin@example.com">
                </div>
                <div>
                    <label for="password" class="text-sm font-medium text-espresso mb-1 block">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required
                           class="input-field" placeholder="รหัสผ่าน">
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember"
                           class="w-4 h-4 rounded border-gray-300 text-caramel focus:ring-caramel cursor-pointer">
                    <label for="remember" class="ml-2 text-sm text-warm-gray cursor-pointer">จดจำฉัน</label>
                </div>
                <button type="submit" class="btn-primary w-full">เข้าสู่ระบบ</button>
            </form>
        </div>
    </div>
</body>
</html>

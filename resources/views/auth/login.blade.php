<meta charset="UTF-8">

<!-- Auth Layout -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JenQ Restro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF6B35',
                        secondary: '#2D3436',
                        accent: '#00CEC9',
                        success: '#00B894',
                        warning: '#FDCB6E',
                        danger: '#E74C3C',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 50%, #0F3460 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .text-gradient {
            background: linear-gradient(135deg, #FF6B35 0%, #00CEC9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        .animate-pulse {
            animation: pulse 3s ease-in-out infinite;
        }
        .input-field {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .input-field:focus {
            border-color: #FF6B35;
            box-shadow: 0 0 20px rgba(255, 107, 53, 0.3);
        }
    </style>
</head>
<body class="flex items-center justify-center">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 rounded-full bg-primary/20 blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 rounded-full bg-accent/20 blur-3xl animate-pulse" style="animation-delay: 2s"></div>
    </div>

    <div class="glass rounded-2xl p-8 w-full max-w-md mx-4 relative z-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                <i class="fas fa-utensils text-white text-2xl"></i>
            </div>
            <h1 class="font-heading font-bold text-3xl text-gradient">JenQ Restro</h1>
            <p class="text-gray-400 mt-1">Restaurant Management System</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-danger/20 border border-danger text-danger text-sm">
                @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm text-gray-400 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="input-field w-full px-4 py-3 rounded-lg text-white" placeholder="admin@jenq.com">
            </div>

            <div class="mb-6">
                <label class="block text-sm text-gray-400 mb-2">Password</label>
                <input type="password" name="password" required
                    class="input-field w-full px-4 py-3 rounded-lg text-white" placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded bg-transparent border-gray-600 text-primary focus:ring-primary">
                    <span class="ml-2 text-sm text-gray-400">Remember me</span>
                </label>
                <a href="#" class="text-sm text-primary hover:underline">Forgot password?</a>
            </div>

            <button type="submit" class="w-full py-3 rounded-lg bg-gradient-to-r from-primary to-accent font-semibold hover:opacity-90 transition">
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-500 text-sm">
                Demo: admin@jenq.com / password
            </p>
        </div>
    </div>
</body>
</html>
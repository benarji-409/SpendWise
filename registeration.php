<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>SpendWise Registration</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

  <script>
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#38bdf8",
            "background-light": "#f0f9ff",
            "background-dark": "#0f172a",
            "surface-dark": "#1e293b",
            "input-dark": "#334155",
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "2xl": "1rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .glass-effect {
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 8px 32px rgba(56, 189, 248, 0.1);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .glass-effect:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 40px rgba(56, 189, 248, 0.15);
    }
    .gradient-glow {
      background: radial-gradient(circle at center, rgba(56, 189, 248, 0.2) 0%, transparent 70%);
      animation: pulse-glow 4s ease-in-out infinite;
    }
    @keyframes pulse-glow {
      0%, 100% { opacity: 0.3; }
      50% { opacity: 0.6; }
    }
    .form-input {
      transition: all 0.3s ease;
    }
    .form-input:focus {
      box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
      border-color: rgba(56, 189, 248, 0.5);
    }
    .btn-primary {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
      transition: all 0.3s ease;
    }
    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.6s;
    }
    .btn-primary:hover::before {
      left: 100%;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(56, 189, 248, 0.3);
    }
    .floating-icon {
      animation: float-icon 6s ease-in-out infinite;
    }
    @keyframes float-icon {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 h-screen overflow-hidden flex flex-col font-display">

<!-- Main Content Area -->
<main class="flex-1 flex flex-col md:flex-row h-full overflow-hidden">

  <!-- Left Visual Panel (Visible on desktop) -->
  <div class="hidden md:flex md:w-1/2 relative bg-[#0f172a] items-center justify-center overflow-hidden">

    <!-- Decorative Glows -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-primary/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 flex flex-col items-center text-center px-12">

      <!-- Branding in Visual Panel -->
      <div class="mb-12 flex items-center gap-3">
        <div class="p-2 bg-primary/20 rounded-lg">
          <span class="material-symbols-outlined text-primary text-3xl">account_balance_wallet</span>
        </div>
        <h2 class="text-white text-3xl font-extrabold tracking-tight">SpendWise</h2>
      </div>

      <!-- Illustration Area -->
      <div class="relative w-80 h-80 flex items-center justify-center mb-8">
        <div class="absolute inset-0 bg-primary/5 rounded-full animate-pulse"></div>

        <div class="glass-effect w-64 h-64 rounded-3xl flex items-center justify-center relative overflow-hidden shadow-2xl">
          <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/30 rounded-full blur-2xl"></div>
          <span class="material-symbols-outlined text-primary text-8xl opacity-80">savings</span>
        </div>

        <div class="absolute -top-4 -right-4 glass-effect p-4 rounded-2xl shadow-lg">
          <span class="material-symbols-outlined text-primary">trending_up</span>
        </div>

        <div class="absolute bottom-0 -left-6 glass-effect p-4 rounded-2xl shadow-lg">
          <span class="material-symbols-outlined text-primary">insights</span>
        </div>
      </div>

      <h1 class="text-white text-4xl font-bold mb-4 tracking-tight">
        Smart tracking for a smarter future
      </h1>

      <p class="text-slate-400 text-lg max-w-md leading-relaxed">
        Experience professional financial oversight with sleek visualizations and automated insights.
      </p>
    </div>

    <!-- Background Image Pattern -->
    <div class="absolute inset-0 opacity-10 pointer-events-none"
      style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAfuUuZk-3JK-tbYqCPHh3IeSuTzC2cOSMGVs8rEWDVuF2pH_xoeFXUX7lSK_cz2H0vLo0ly_Qy7bXDcn-9bVJ4Xz7EdcIGGymFWdx4rLz3SXO6FqbHl6dq1phx3lhmo278AXIQvviRQshd_kuD11zQXv8ge66whJtOPjPAo2Mgd2W6y-aAC8puWaVE2vsCc2ZffMImK1fCFaZdoODI6nTfzSGSQn9m08PllDl5duw9Bzo_w4W0cS3hf9aZk72jhjIQW3kLkKJZ8N4');">
    </div>
  </div>

  <!-- Right Registration Panel -->
  <div class="w-full md:w-1/2 overflow-y-auto bg-background-light dark:bg-background-dark">
    <div class="min-h-full flex items-center justify-center p-6 md:p-8">
      <div class="w-full max-w-md space-y-6">

      <!-- Mobile Branding -->
      <div class="md:hidden flex items-center gap-2 mb-8">
        <span class="material-symbols-outlined text-primary text-2xl">account_balance_wallet</span>
        <span class="text-xl font-bold tracking-tight">SpendWise</span>
      </div>

      <div>
        <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mb-2">Create Account</h2>
        <p class="text-slate-500 dark:text-slate-400">
          Join thousands of users managing their wealth better.
        </p>
      </div>

      <form action="register_process.php" class="space-y-5" method="POST">

        <!-- Full Name -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300" for="full-name">
            Full Name
          </label>
          <div class="relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-primary">
              <span class="material-symbols-outlined text-xl">person</span>
            </span>
            <input class="block w-full pl-10 pr-3 py-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-input-dark text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-200"
              id="full-name" name="full_name" placeholder="John Doe" required type="text"/>
          </div>
        </div>

        <!-- Email Address -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300" for="email">
            Email Address
          </label>
          <div class="relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-primary">
              <span class="material-symbols-outlined text-xl">mail</span>
            </span>
            <input class="block w-full pl-10 pr-3 py-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-input-dark text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-200"
              id="email" name="email" placeholder="name@company.com" required type="email"/>
          </div>
        </div>

        <!-- Password -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300" for="password">
            Password
          </label>
          <div class="relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-primary">
              <span class="material-symbols-outlined text-xl">lock</span>
            </span>
            <input class="block w-full pl-10 pr-10 py-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-input-dark text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-200"
              id="password" name="password" placeholder="••••••••" required type="password"/>

            <button class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-200" type="button" onclick="togglePassword('password','eye1')">
              <span class="material-symbols-outlined text-xl" id="eye1">visibility</span>
            </button>
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300" for="confirm-password">
            Confirm Password
          </label>
          <div class="relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-primary">
              <span class="material-symbols-outlined text-xl">shield</span>
            </span>
            <input class="block w-full pl-10 pr-10 py-3 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-input-dark text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-200"
              id="confirm-password" name="confirm_password" placeholder="••••••••" required type="password"/>

            <button class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-200" type="button" onclick="togglePassword('confirm-password','eye2')">
              <span class="material-symbols-outlined text-xl" id="eye2">visibility</span>
            </button>
          </div>
        </div>

        <!-- T&C -->
        <div class="flex items-center">
          <input class="h-4 w-4 text-primary focus:ring-primary border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-input-dark"
            id="terms" name="terms" required type="checkbox"/>
          <label class="ml-2 block text-sm text-slate-600 dark:text-slate-400" for="terms">
            I agree to the <a class="text-primary hover:underline" href="#">Terms of Service</a> and
            <a class="text-primary hover:underline" href="#">Privacy Policy</a>
          </label>
        </div>

        <!-- Register Button -->
        <button class="w-full flex justify-center items-center gap-2 py-4 px-4 border border-transparent rounded-lg shadow-lg text-base font-bold text-slate-900 bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all transform active:scale-[0.98]" type="submit">
          <span class="material-symbols-outlined">person_add</span>
          Get Started
        </button>

      </form>

      <div class="mt-8 text-center">
        <p class="text-sm text-slate-500 dark:text-slate-400">
          Already have an account?
          <a class="font-bold text-primary hover:text-primary/80 transition-colors ml-1" href="login.php">
            Log in here
          </a>
        </p>
      </div>

      </div>
    </div>
  </div>

</main>


<script>
  function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (input.type === "password") {
      input.type = "text";
      icon.innerText = "visibility_off";
    } else {
      input.type = "password";
      icon.innerText = "visibility";
    }
  }
</script>

</body>
</html>

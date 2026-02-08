<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>SpendWise | Secure Login</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>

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
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>

  <style type="text/tailwindcss">
    body {
      font-family: 'Inter', sans-serif;
    }
    .glass-panel {
      background: rgba(30, 41, 59, 0.7);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(56, 189, 248, 0.15);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }
    .gradient-mesh {
      background-color: #0f172a;
      background-image:
        radial-gradient(at 0% 0%, hsla(200, 84%, 12%, 1) 0, transparent 50%),
        radial-gradient(at 50% 0%, hsla(210, 85%, 20%, 1) 0, transparent 50%),
        radial-gradient(at 100% 0%, hsla(200, 84%, 12%, 1) 0, transparent 50%);
      animation: mesh-shift 20s ease-in-out infinite;
    }
    @keyframes mesh-shift {
      0%, 100% { background-position: 0% 0%; }
      50% { background-position: 100% 100%; }
    }
    .glass-card-effect {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.08));
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .glass-card-effect:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 50px rgba(56, 189, 248, 0.25);
    }
    .floating-coin {
      filter: drop-shadow(0 0 20px rgba(56, 189, 248, 0.4));
      animation: float-coin 8s ease-in-out infinite;
    }
    @keyframes float-coin {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      25% { transform: translateY(-10px) rotate(90deg); }
      50% { transform: translateY(0px) rotate(180deg); }
      75% { transform: translateY(-5px) rotate(270deg); }
    }
    .form-input {
      transition: all 0.3s ease;
    }
    .form-input:focus {
      box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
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
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white h-screen overflow-hidden flex flex-col font-display">

<main class="flex-1 flex h-full overflow-hidden">
  <div class="flex w-full h-full">
    <!-- Left Column: Branding -->
    <div class="hidden md:flex flex-col justify-center items-center w-1/2 bg-[#0f172a] p-8">
      <div class="text-center">
        <span class="material-symbols-outlined text-primary text-8xl mb-4">login</span>
        <h1 class="text-4xl font-bold text-slate-900 dark:text-white mb-2">SpendWise</h1>
        <p class="text-lg text-slate-600 dark:text-slate-300">Expense Tracker & Financial Management</p>
        <p class="text-base text-slate-500 dark:text-slate-400 mt-4">Securely manage your finances with ease.</p>
      </div>
    </div>

    <!-- Right Column: Login Form -->
    <div class="flex flex-col justify-center items-center w-full md:w-1/2 p-8 bg-[#0f172a] overflow-y-auto">
      <div class="w-full max-w-[440px]">
        <div class="text-center md:text-left mb-10">
          <h2 class="text-3xl font-bold mb-2 text-slate-900 dark:text-white">Welcome Back</h2>
          <p class="text-slate-500 dark:text-slate-400">Enter your credentials to access your account.</p>
        </div>

        <form class="space-y-6" method="POST" action="login_process.php">
          <div>
            <label class="block text-sm font-semibold mb-2 text-slate-700 dark:text-slate-300" for="email">
              Email Address
            </label>
            <div class="relative">
              <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">mail</span>
              <input name="email" class="w-full pl-12 pr-4 py-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-[#1e293b] text-slate-900 dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none transition-all" id="email" placeholder="name@company.com" type="email" required/>
            </div>
          </div>

          <div>
            <div class="flex justify-between items-center mb-2">
              <label class="text-sm font-semibold text-slate-700 dark:text-slate-300" for="password">
                Password
              </label>
            </div>
            <div class="relative">
              <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">lock</span>
              <input name="password" class="w-full pl-12 pr-12 py-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-[#1e293b] text-slate-900 dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary outline-none form-input" id="password" placeholder="••••••••" type="password" required/>
              <button class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200" type="button" onclick="togglePassword()">
                <span class="material-symbols-outlined text-xl" id="eyeIcon">visibility</span>
              </button>
            </div>
          </div>

          <button class="w-full bg-primary hover:bg-primary/90 text-slate-900 font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2 active:scale-[0.98]" type="submit">
            <span>Sign In</span>
            <span class="material-symbols-outlined text-xl">arrow_forward</span>
          </button>
        </form>

        <p class="mt-10 text-center text-slate-500 dark:text-slate-400">
          Don't have an account?
          <a class="text-primary font-bold hover:underline ml-1" href="registeration.php">Sign up for free</a>
        </p>

        <div class="mt-8 text-center text-xs text-slate-400 flex flex-col gap-2">
          <div class="flex justify-center gap-4">
            <a class="hover:text-primary transition-colors" href="#">Privacy</a>
            <a class="hover:text-primary transition-colors" href="#">Terms</a>
            <a class="hover:text-primary transition-colors" href="#">Security</a>
          </div>
          <p>© 2024 SpendWise Inc.</p>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function togglePassword() {
    const pass = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if (pass.type === "password") {
      pass.type = "text";
      icon.innerText = "visibility_off";
    } else {
      pass.type = "password";
      icon.innerText = "visibility";
    }
  }
</script>

</body>
</html>

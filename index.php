<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>SpendWise | Master Your Finances</title>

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
            "border-dark": "#334155",
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
        },
      },
    }
  </script>

  <style type="text/tailwindcss">
    @layer base {
      body {
        @apply bg-background-dark text-white antialiased font-display;
        scroll-behavior: smooth;
      }
    }
    .hero-pattern {
      background-image: radial-gradient(circle at 2px 2px, rgba(56, 189, 248, 0.05) 1px, transparent 0);
      background-size: 40px 40px;
    }
    .glass-nav {
      background: rgba(15, 23, 42, 0.9);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(56, 189, 248, 0.1);
    }
    .gradient-text {
      background: linear-gradient(135deg, #ffffff 0%, #38bdf8 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .abstract-shape {
      filter: blur(100px);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }
    .feature-card {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(56, 189, 248, 0.15);
    }
    .cta-button {
      position: relative;
      overflow: hidden;
    }
    .cta-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    .cta-button:hover::before {
      left: 100%;
    }
  </style>
</head>

<body class="bg-background-dark">

  <nav class="fixed top-0 left-0 right-0 z-50 glass-nav border-b border-border-dark/30">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 h-20 flex items-center justify-between">

      <div class="flex items-center gap-2 group cursor-pointer">
        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-slate-900 transition-transform group-hover:scale-110">
          <span class="material-symbols-outlined font-bold">query_stats</span>
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white">SpendWise</h1>
      </div>

      <div class="hidden md:flex items-center gap-8">
        <a class="text-sm font-medium text-slate-400 hover:text-primary transition-colors" href="#features">Features</a>
        <a class="text-sm font-medium text-slate-400 hover:text-primary transition-colors" href="#about">About</a>
        <a class="text-sm font-medium text-slate-400 hover:text-primary transition-colors" href="#contact">Contact</a>
      </div>

      <div class="flex items-center gap-4">
        <a href="login.php">
          <button class="px-5 py-2 text-sm font-bold text-white hover:text-primary transition-colors">
            Login
          </button>
        </a>

        <a href="registeration.php">
          <button class="bg-primary hover:bg-primary/90 text-slate-900 px-6 py-2.5 rounded-lg text-sm font-bold transition-all transform hover:scale-105 active:scale-95 shadow-[0_0_20px_rgba(56,189,248,0.3)]">
            Sign Up
          </button>
        </a>
      </div>

    </div>
  </nav>

  <main class="relative pt-32 pb-0 overflow-hidden hero-pattern">
    <div class="absolute top-0 right-0 w-full h-full opacity-20 pointer-events-none">
      <svg class="absolute top-20 right-0 w-1/2 h-full" fill="none" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 300C50 280 100 320 150 250C200 180 250 220 300 120C350 20 400 80 400 80" stroke="#38bdf8" stroke-width="2"></path>
        <path d="M0 350C80 340 120 380 180 300C240 220 300 280 350 180C400 80 450 120 450 120" stroke="#38bdf8" stroke-dasharray="8 8" stroke-width="1"></path>
      </svg>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
      <div class="flex flex-col items-center text-center max-w-4xl mx-auto">

        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 px-4 py-1.5 rounded-full mb-8">
          <span class="flex h-2 w-2 rounded-full bg-primary"></span>
          <span class="text-xs font-bold text-primary tracking-widest uppercase">The Next Gen Financial Hub</span>
        </div>

        <h1 class="text-5xl md:text-7xl font-black leading-tight tracking-tight mb-8">
          Take Control of Your Wealth with <span class="gradient-text">SpendWise</span>
        </h1>

        <p class="text-lg md:text-xl text-slate-400 leading-relaxed mb-12 max-w-2xl">
          The all-in-one expense tracker designed for modern professionals. Monitor spending, set budgets, and achieve your financial goals with bank-grade security.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 w-full justify-center mb-16">
          <a href="registeration.php">
            <button class="bg-primary hover:bg-primary/90 text-slate-900 px-10 py-4 rounded-xl text-lg font-bold transition-all transform hover:translate-y-[-2px] shadow-[0_10px_30px_rgba(56,189,248,0.25)]">
              Register Now
            </button>
          </a>
        </div>

      </div>
    </div>
  </main>

  <section class="py-24 bg-background-dark relative" id="features">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="grid md:grid-cols-3 gap-8">

        <div class="feature-card group p-8 rounded-2xl bg-surface-dark border border-border-dark hover:border-primary/40">
          <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:bg-primary group-hover:text-slate-900 transition-all duration-300 group-hover:scale-110">
            <span class="material-symbols-outlined text-3xl">edit_note</span>
          </div>
          <h3 class="text-xl font-bold mb-4">Expense Logging</h3>
          <p class="text-slate-400 leading-relaxed text-sm">Easily record your daily income and expenses manually to keep accurate track of your cash flow.</p>
        </div>

        <div class="feature-card group p-8 rounded-2xl bg-surface-dark border border-border-dark hover:border-primary/40">
          <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:bg-primary group-hover:text-slate-900 transition-all duration-300 group-hover:scale-110">
            <span class="material-symbols-outlined text-3xl">monitoring</span>
          </div>
          <h3 class="text-xl font-bold mb-4">Visual Analytics</h3>
          <p class="text-slate-400 leading-relaxed text-sm">Visualize your financial health with interactive charts and graphs to understand spending patterns.</p>
        </div>

        <div class="feature-card group p-8 rounded-2xl bg-surface-dark border border-border-dark hover:border-primary/40">
          <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary mb-6 group-hover:bg-primary group-hover:text-slate-900 transition-all duration-300 group-hover:scale-110">
            <span class="material-symbols-outlined text-3xl">history</span>
          </div>
          <h3 class="text-xl font-bold mb-4">Transaction History</h3>
          <p class="text-slate-400 leading-relaxed text-sm">Access a detailed history of all your past transactions to review and manage your financial records.</p>
        </div>

      </div>
    </div>
  </section>

  <section class="py-24 relative overflow-hidden bg-background-dark" id="about">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
      <div class="flex flex-col lg:flex-row items-center gap-16">

        <div class="lg:w-1/2">
          <h2 class="text-4xl font-extrabold mb-6 leading-tight">Empowering Your Financial Future</h2>
          <p class="text-lg text-slate-400 mb-8 leading-relaxed">
            SpendWise was founded on the principle that financial freedom should be accessible to everyone. Our platform simplifies the complexity of personal accounting.
          </p>

          <ul class="space-y-4">
            <li class="flex items-center gap-3">
              <span class="material-symbols-outlined text-primary">check_circle</span>
              <span class="text-slate-300 font-medium">Automatic monthly budget reconciliation</span>
            </li>
            <li class="flex items-center gap-3">
              <span class="material-symbols-outlined text-primary">check_circle</span>
              <span class="text-slate-300 font-medium">Multi-currency support for global citizens</span>
            </li>
            <li class="flex items-center gap-3">
              <span class="material-symbols-outlined text-primary">check_circle</span>
              <span class="text-slate-300 font-medium">Exportable tax-ready financial reports</span>
            </li>
          </ul>
        </div>

        <div class="lg:w-1/2 relative">
          <div class="absolute -inset-4 bg-primary/10 blur-3xl rounded-full opacity-30"></div>
          <div class="relative bg-surface-dark border border-border-dark p-2 rounded-2xl">
            <img src="money.png" alt="Expense Tracking Visualization" class="w-full h-auto rounded-xl shadow-2xl border border-border-dark/50">
          </div>
        </div>

      </div>
    </div>
  </section>

  <section class="py-24 bg-background-dark">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <h2 class="text-4xl font-black text-white mb-6">Ready to reach your financial goals?</h2>
      <p class="text-xl text-slate-400 mb-10 font-medium">Join 50,000+ users who have saved an average of $450/month with SpendWise.</p>

      <a href="login.php">
        <button class="cta-button bg-primary text-slate-900 hover:bg-primary/90 px-12 py-4 rounded-xl text-xl font-bold transition-all shadow-xl">
          Get Started for Free
        </button>
      </a>

      <p class="mt-6 text-sm text-slate-500 font-semibold uppercase tracking-wider">No credit card required</p>
    </div>
  </section>

  <footer class="bg-background-dark pt-20 pb-10 border-t border-border-dark/50" id="contact">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

      <div class="grid md:grid-cols-2 gap-24 mb-16">
        <div class="col-span-1">
          <div class="flex items-center gap-2 mb-6">
            <div class="w-8 h-8 bg-primary rounded flex items-center justify-center text-slate-900">
              <span class="material-symbols-outlined text-sm font-bold">query_stats</span>
            </div>
            <h2 class="text-xl font-bold text-white tracking-tight">SpendWise</h2>
          </div>

          <p class="text-slate-400 text-sm leading-relaxed mb-6">
            Redefining wealth management for modern professionals. Secure, smart, and intuitive.
          </p>
        </div>

        <div>
          <h4 class="text-white font-bold mb-6 text-sm uppercase tracking-widest">Contact Us</h4>
          <ul class="space-y-4 text-sm text-slate-400">
            <li class="flex items-start gap-3">
              <span class="material-symbols-outlined text-primary text-xl">mail</span>
              <div>
                <span class="block text-white font-medium">Email Support</span>
                <span class="text-slate-500">benarjikumarinkuri@gmail.com</span>
              </div>
            </li>

            <li class="flex items-start gap-3">
              <span class="material-symbols-outlined text-primary text-xl">location_on</span>
              <div>
                <span class="block text-white font-medium">Headquarters</span>
                <span class="text-slate-500">Aitam college, tekkali,<br/>srikakulam district, andhra pradesh</span>
              </div>
            </li>

            <li class="flex items-start gap-3">
              <span class="material-symbols-outlined text-primary text-xl">call</span>
              <div>
                <span class="block text-white font-medium">Phone</span>
                <span class="text-slate-500">7569379979</span>
              </div>
            </li>
          </ul>
        </div>
      </div>

    </div>
  </footer>

</body>
</html>

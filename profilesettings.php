<?php 
include("auth.php"); 
include("db.php");

// Fetch logged-in user details
$user_id = $_SESSION['user_id'] ?? 0;

$full_name = "User";
$email = "Not Available";

if ($user_id > 0) {

    $stmt = $conn->prepare("SELECT full_name, email, profile_pic FROM users WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $full_name = $user['full_name'] ?? "User";
        $email = $user['email'] ?? "Not Available";
        $profile_pic = $user['profile_pic'];
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>SpendWise | Profile Settings</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet"/>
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
            "surface-dark": "#1e293b",
            "border-dark": "#334155",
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

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }

    .glass-nav {
      background: rgba(15, 23, 42, 0.9);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(56, 189, 248, 0.1);
    }

    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
      background: rgba(56, 189, 248, 0.05);
      border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    input[type="password"] {
      letter-spacing: 0.2em;
    }

    .sidebar-btn {
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar-btn:hover {
      transform: translateX(4px);
      box-shadow: 0 4px 20px rgba(56, 189, 248, 0.1);
    }
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white min-h-screen">

<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">

  <!-- NAVBAR -->
  <nav class="fixed top-0 left-0 right-0 z-50 glass-nav">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 h-20 flex items-center justify-between">

      <!-- Logo -->
      <div class="flex items-center gap-2">
        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-background-dark font-black">
          SW
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white">SpendWise</h1>
      </div>

      <!-- Nav Links -->
      <div class="hidden md:flex items-center gap-10">
        <a class="text-sm font-medium text-slate-400 hover:text-white transition-colors" href="dashboard.php">Dashboard</a>
        <a class="text-sm font-medium text-slate-400 hover:text-white transition-colors" href="financialreports.php">Financial Reports</a>
        <a class="text-sm font-bold text-primary border-b-2 border-primary pb-1" href="profilesettings.php">Profile Settings</a>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
          <a class="text-sm font-medium text-emerald-400 hover:text-emerald-300 transition-colors" href="admin_dashboard.php">Admin Portal</a>
        <?php endif; ?>
      </div>

      <!-- Right Side -->
      <div class="flex items-center gap-6">
        <div class="text-right hidden sm:block">
          <p class="text-xs font-bold text-white"><?php echo htmlspecialchars($full_name); ?></p>
          <p class="text-[10px] text-primary font-medium">Personal Account</p>
        </div>

        <a href="logout.php" class="text-slate-400 hover:text-white transition-colors text-sm font-bold">
          Logout
        </a>
      </div>

    </div>
  </nav>

  <!-- MAIN LAYOUT -->
  <div class="flex flex-1 pt-20 min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-[#0f172a] flex flex-col border-r border-border-dark">

      <nav class="flex-1 px-4 py-6 space-y-2">

        <button onclick="showSection('account')" id="btn-account"
          class="sidebar-btn flex items-center gap-3 px-4 py-3 w-full rounded-lg bg-primary/20 text-primary font-bold">
          <span class="material-symbols-outlined text-[20px]">person</span>
          <span class="text-sm">Account</span>
        </button>

        <button onclick="showSection('security')" id="btn-security"
          class="sidebar-btn flex items-center gap-3 px-4 py-3 w-full rounded-lg text-slate-400 hover:bg-primary/10 hover:text-white transition-all font-semibold">
          <span class="material-symbols-outlined text-[20px]">shield</span>
          <span class="text-sm">Security</span>
        </button>

        <button onclick="showSection('preferences')" id="btn-preferences"
          class="sidebar-btn flex items-center gap-3 px-4 py-3 w-full rounded-lg text-slate-400 hover:bg-primary/10 hover:text-white transition-all font-semibold">
          <span class="material-symbols-outlined text-[20px]">settings</span>
          <span class="text-sm">Preferences</span>
        </button>

        <button onclick="showSection('help')" id="btn-help"
          class="sidebar-btn flex items-center gap-3 px-4 py-3 w-full rounded-lg text-slate-400 hover:bg-primary/10 hover:text-white transition-all font-semibold">
          <span class="material-symbols-outlined text-[20px]">help</span>
          <span class="text-sm">Help & Support</span>
        </button>

      </nav>

      <div class="px-4 py-4 border-t border-border-dark">
        <a href="logout.php">
          <button class="flex items-center gap-3 px-4 py-3 w-full rounded-lg text-red-400 hover:bg-red-500/10 transition-all font-semibold">
            <span class="material-symbols-outlined text-[20px]">logout</span>
            <span class="text-sm">Logout</span>
          </button>
        </a>
      </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 overflow-y-auto custom-scrollbar bg-background-light dark:bg-background-dark px-6 md:px-10 py-10">

      <!-- ACCOUNT SECTION -->
      <section id="section-account" class="max-w-5xl mx-auto">

        <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
          <div>
            <h2 class="text-3xl font-black tracking-tight text-slate-900 dark:text-white">Account Settings</h2>
            <p class="text-sm text-slate-400 font-medium mt-1">Manage your personal information and preferences</p>
          </div>
        </header>

        <section class="mb-10">
          <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-surface-dark p-8 rounded-xl border border-slate-200 dark:border-border-dark">
            <div class="flex flex-col md:flex-row items-center gap-8">

              <div class="relative group">
                <div id="profile-preview" class="w-32 h-32 rounded-full border-4 border-border-dark overflow-hidden bg-cover bg-center"
                  style="background-image: url('<?php echo !empty($profile_pic) ? htmlspecialchars($profile_pic) : "https://lh3.googleusercontent.com/aida-public/AB6AXuA64Gj1K6EFie6QKbOKUiZk-3CknTT57P6PGDIjnSy8GILbKSTPjJLpckz7kZ0U7vvN8CEzm2F5GxM9msXAOBPpbzTb-jF4pRhvks1m3RBmqrkPu6eL0ihEb0JHL254sNjFeQY7Z0Acl6wwcGv-DFA6u04jaiPAndT36vmkWNFkOO9K-UeXxlNnQEQPx6V3y9PAbUVL8tjB20ciOlPkscvShB04yYPo-9yfxR_pfCW8nXXdFxqf0II8Ctn263BLMINMH7giCcxBO4Q"; ?>')">
                </div>
                <label for="profile_upload" class="absolute bottom-0 right-0 w-10 h-10 bg-primary text-slate-900 rounded-full flex items-center justify-center border-4 border-surface-dark shadow-xl hover:scale-105 transition-transform cursor-pointer">
                  <span class="material-symbols-outlined text-[18px]">edit</span>
                </label>
                <input type="file" id="profile_upload" name="profile_pic" class="hidden" accept="image/*" onchange="previewImage(event)">
              </div>

              <div class="text-center md:text-left">
                <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-1">
                  <?php echo htmlspecialchars($full_name); ?>
                </h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">
                  <?php echo htmlspecialchars($email); ?>
                </p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">
              <label class="flex flex-col gap-2">
                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Full Name</span>
                <input
                  class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-lg py-3.5 px-4 text-slate-900 dark:text-white"
                  type="text"
                  name="full_name"
                  value="<?php echo htmlspecialchars($full_name); ?>"
                />
              </label>

              <label class="flex flex-col gap-2">
                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Email Address</span>
                <input
                  class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-lg py-3.5 px-4 text-slate-900 dark:text-white"
                  type="email"
                  name="email"
                  value="<?php echo htmlspecialchars($email); ?>"
                />
              </label>
            </div>

            <div class="mt-8 flex justify-end">
              <button type="submit" class="bg-primary hover:bg-primary/90 text-slate-900 font-bold py-3 px-8 rounded-xl transition-all shadow-lg shadow-primary/20">
                Save Changes
              </button>
            </div>
          </form>
        </section>
      </section>

      <!-- SECURITY SECTION -->
      <section id="section-security" class="hidden max-w-3xl mx-auto">
        <h2 class="text-3xl font-black mb-6">Security Settings</h2>

        <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-8">
          <h3 class="text-xl font-bold mb-6">Change Password</h3>

          <form class="grid md:grid-cols-2 gap-6" method="POST" action="update_password.php">
            <div class="md:col-span-2">
              <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Current Password</label>
              <input name="current_password" class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-lg px-4 py-3" type="password" required/>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">New Password</label>
              <input name="new_password" class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-lg px-4 py-3" type="password" required/>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Confirm Password</label>
              <input name="confirm_password" class="w-full bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark rounded-lg px-4 py-3" type="password" required/>
            </div>

            <div class="md:col-span-2 flex justify-end">
              <button class="bg-primary hover:bg-primary/90 text-slate-900 font-bold py-3 px-8 rounded-xl transition-all" type="submit">
                Update Password
              </button>
            </div>
          </form>
        </div>
      </section>

      <!-- PREFERENCES SECTION -->
      <section id="section-preferences" class="hidden max-w-3xl mx-auto">
        <h2 class="text-3xl font-black mb-6">Preferences</h2>

        <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-8">
          <h3 class="text-xl font-bold mb-4">Theme Settings</h3>
          
          <div class="flex gap-4">
            <label class="cursor-pointer">
              <input type="radio" name="theme" value="light" class="peer sr-only" onclick="toggleTheme('light')">
              <div class="w-32 p-4 rounded-xl border-2 border-slate-200 dark:border-border-dark peer-checked:border-primary peer-checked:bg-primary/5 hover:bg-slate-50 dark:hover:bg-white/5 transition-all flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl text-slate-600 dark:text-slate-400">light_mode</span>
                <span class="font-bold text-sm text-slate-900 dark:text-white">Light</span>
              </div>
            </label>

            <label class="cursor-pointer">
              <input type="radio" name="theme" value="dark" class="peer sr-only" onclick="toggleTheme('dark')">
              <div class="w-32 p-4 rounded-xl border-2 border-slate-200 dark:border-border-dark peer-checked:border-primary peer-checked:bg-primary/5 hover:bg-slate-50 dark:hover:bg-white/5 transition-all flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-2xl text-slate-600 dark:text-slate-400">dark_mode</span>
                <span class="font-bold text-sm text-slate-900 dark:text-white">Dark</span>
              </div>
            </label>
          </div>
        </div>
      </section>

      <!-- HELP SECTION -->
      <section id="section-help" class="hidden max-w-4xl mx-auto">
        <h2 class="text-3xl font-black mb-6">Help & Support</h2>

        <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-8">
        <div class="grid gap-6">
          <!-- FAQ -->
          <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-8">
            <h3 class="text-xl font-bold mb-6">Frequently Asked Questions</h3>
            
            <div class="space-y-4">
              <details class="group">
                <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-slate-900 dark:text-white">
                  <span>How do I reset my password?</span>
                  <span class="transition group-open:rotate-180">
                    <span class="material-symbols-outlined">expand_more</span>
                  </span>
                </summary>
                <p class="text-slate-500 dark:text-slate-400 mt-3 group-open:animate-fadeIn text-sm leading-relaxed">
                  Go to the Security tab in Profile Settings. Enter your current password and your new password to update it securely.
                </p>
              </details>
              <hr class="border-slate-100 dark:border-border-dark">

              <details class="group">
                <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-slate-900 dark:text-white">
                  <span>Can I export my financial data?</span>
                  <span class="transition group-open:rotate-180">
                    <span class="material-symbols-outlined">expand_more</span>
                  </span>
                </summary>
                <p class="text-slate-500 dark:text-slate-400 mt-3 group-open:animate-fadeIn text-sm leading-relaxed">
                  Yes! Navigate to the Financial Reports page and click the "Download Report" button to get a CSV file of your transactions.
                </p>
              </details>
              <hr class="border-slate-100 dark:border-border-dark">

              <details class="group">
                <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-slate-900 dark:text-white">
                  <span>Is my data secure?</span>
                  <span class="transition group-open:rotate-180">
                    <span class="material-symbols-outlined">expand_more</span>
                  </span>
                </summary>
                <p class="text-slate-500 dark:text-slate-400 mt-3 group-open:animate-fadeIn text-sm leading-relaxed">
                  Absolutely. We use industry-standard encryption to protect your personal information and financial records.
                </p>
              </details>
            </div>
          </div>

          <!-- Contact Info -->
          <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-8">
            <h3 class="text-xl font-bold mb-6">Contact Support</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6">
              Need further assistance? Our support team is here to help you 24/7.
            </p>

            <div class="grid md:grid-cols-2 gap-6">
              <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark">
                <div class="p-2 bg-primary/10 rounded-lg text-primary">
                  <span class="material-symbols-outlined">mail</span>
                </div>
                <div>
                  <p class="text-xs font-bold uppercase text-slate-500 tracking-widest mb-1">Email Us</p>
                  <a href="mailto:benarjikumarinkuri@gmail.com" class="font-bold text-slate-900 dark:text-white hover:text-primary transition-colors break-all">
                    benarjikumarinkuri@gmail.com
                  </a>
                </div>
              </div>

              <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark">
                <div class="p-2 bg-primary/10 rounded-lg text-primary">
                  <span class="material-symbols-outlined">call</span>
                </div>
                <div>
                  <p class="text-xs font-bold uppercase text-slate-500 tracking-widest mb-1">Call Us</p>
                  <a href="tel:7569379979" class="font-bold text-slate-900 dark:text-white hover:text-primary transition-colors">
                    7569379979
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

    </main>
  </div>
</div>

<!-- JAVASCRIPT -->
<script>
  function showSection(section) {
    const sections = ["account", "security", "preferences", "help"];

    sections.forEach(sec => {
      document.getElementById("section-" + sec).classList.add("hidden");
      document.getElementById("btn-" + sec).classList.remove("bg-primary/20", "text-primary", "font-bold");
      document.getElementById("btn-" + sec).classList.add("text-slate-400");
    });

    document.getElementById("section-" + section).classList.remove("hidden");
    document.getElementById("btn-" + section).classList.add("bg-primary/20", "text-primary", "font-bold");
    document.getElementById("btn-" + section).classList.remove("text-slate-400");
  }

  function toggleTheme(mode) {
    if (mode === 'dark') {
      document.documentElement.classList.add('dark');
      localStorage.setItem('theme', 'dark');
    } else {
      document.documentElement.classList.remove('dark');
      localStorage.setItem('theme', 'light');
    }
  }

  const currentTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
  const radio = document.querySelector(`input[name="theme"][value="${currentTheme}"]`);
  if (radio) radio.checked = true;

  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
      const output = document.getElementById('profile-preview');
      output.style.backgroundImage = `url('${reader.result}')`;
    };
    reader.readAsDataURL(event.target.files[0]);
  }
</script>

</body>
</html>

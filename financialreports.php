<?php
include("auth.php");
include("db.php");

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];

$view = isset($_GET["view"]) ? $_GET["view"] : "month";
$today = date("Y-m-d");

if ($view == "day") {
    $start_date = $today;
    $end_date = $today;
} elseif ($view == "year") {
    $start_date = date("Y-01-01");
    $end_date = date("Y-12-31");
} else {
    $start_date = date("Y-m-01");
    $end_date = date("Y-m-t");
}

if (isset($_POST["set_budget"])) {
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    $budget_amount = floatval($_POST["budget_amount"]);

    $check = mysqli_query($conn, "SELECT id FROM category_budgets WHERE user_id='$user_id' AND category='$category'");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE category_budgets SET budget_amount='$budget_amount' WHERE user_id='$user_id' AND category='$category'");
    } else {
        mysqli_query($conn, "INSERT INTO category_budgets (user_id, category, budget_amount) VALUES ('$user_id', '$category', '$budget_amount')");
    }
}

if (isset($_GET["export"]) && $_GET["export"] == "csv") {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=financial_report_$view.csv");

    $output = fopen("php://output", "w");
    fputcsv($output, ["Type", "Amount", "Category", "Note", "Date"]);

    $exportQuery = mysqli_query($conn, "
        SELECT type, amount, category, note, transaction_date 
        FROM transactions 
        WHERE user_id='$user_id' AND transaction_date BETWEEN '$start_date' AND '$end_date'
        ORDER BY transaction_date DESC
    ");

    while ($row = mysqli_fetch_assoc($exportQuery)) {
        fputcsv($output, [$row["type"], $row["amount"], $row["category"], $row["note"], $row["transaction_date"]]);
    }

    fclose($output);
    exit();
}

$incomeQuery = mysqli_query($conn, "
    SELECT SUM(amount) AS total_income 
    FROM transactions 
    WHERE user_id='$user_id' AND type='income' 
    AND transaction_date BETWEEN '$start_date' AND '$end_date'
");
$incomeRow = mysqli_fetch_assoc($incomeQuery);
$total_income = $incomeRow["total_income"] ? $incomeRow["total_income"] : 0;

$expenseQuery = mysqli_query($conn, "
    SELECT SUM(amount) AS total_expense 
    FROM transactions 
    WHERE user_id='$user_id' AND type='expense' 
    AND transaction_date BETWEEN '$start_date' AND '$end_date'
");
$expenseRow = mysqli_fetch_assoc($expenseQuery);
$total_expense = $expenseRow["total_expense"] ? $expenseRow["total_expense"] : 0;

$remaining_balance = $total_income - $total_expense;

$transactionsQuery = mysqli_query($conn, "
    SELECT * FROM transactions 
    WHERE user_id='$user_id' AND transaction_date BETWEEN '$start_date' AND '$end_date'
    ORDER BY transaction_date DESC
    LIMIT 8
");

$categoriesQuery = mysqli_query($conn, "
    SELECT category, SUM(amount) AS spent
    FROM transactions
    WHERE user_id='$user_id' AND type='expense'
    AND transaction_date BETWEEN '$start_date' AND '$end_date'
    GROUP BY category
    ORDER BY spent DESC
");

$budgetQuery = mysqli_query($conn, "
    SELECT category, budget_amount 
    FROM category_budgets 
    WHERE user_id='$user_id'
");

$budgets = [];
while ($b = mysqli_fetch_assoc($budgetQuery)) {
    $budgets[$b["category"]] = $b["budget_amount"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>SpendWise Financial Reports</title>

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

  <script>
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
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white min-h-screen">

<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">

  <!-- NAVBAR -->
  <nav class="fixed top-0 left-0 right-0 z-50 glass-nav">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 h-20 flex items-center justify-between">

      <div class="flex items-center gap-2">
        <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-background-dark font-black">
          SW
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white">SpendWise</h1>
      </div>

      <div class="hidden md:flex items-center gap-10">
        <a class="text-sm font-medium text-slate-400 hover:text-white transition-colors" href="dashboard.php">Dashboard</a>
        <a class="text-sm font-bold text-primary border-b-2 border-primary pb-1" href="financialreports.php">Financial Reports</a>
        <a class="text-sm font-medium text-slate-400 hover:text-white transition-colors" href="profilesettings.php">Profile Settings</a>
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
          <a class="text-sm font-medium text-emerald-400 hover:text-emerald-300 transition-colors" href="admin_dashboard.php">Admin Portal</a>
        <?php endif; ?>
      </div>

      <div class="flex items-center gap-6">
        <div class="text-right hidden sm:block">
          <p class="text-xs font-bold text-white"><?php echo htmlspecialchars($user_name); ?></p>
          <p class="text-[10px] text-primary font-medium">Personal Account</p>
        </div>

        <a href="logout.php" class="text-slate-400 hover:text-white transition-colors text-sm font-bold">
          Logout
        </a>
      </div>

    </div>
  </nav>

  <!-- Main -->
  <main class="flex-1 px-4 md:px-10 lg:px-32 pt-28 pb-12 space-y-10">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
      <div>
        <h1 class="text-4xl font-black tracking-tight">Reports & Analytics</h1>
      </div>

      <div class="flex gap-3">
        <a href="financialreports.php?view=<?php echo $view; ?>&export=csv"
           class="px-5 py-3 rounded-xl bg-primary text-slate-900 font-bold hover:bg-primary/90 transition-all flex items-center gap-2">
          <span class="material-symbols-outlined text-lg">download</span>
          Download Report
        </a>
      </div>
    </div>

    <!-- Filters -->
    <div class="flex max-w-sm">
      <div class="flex h-11 w-full items-center justify-center rounded-xl bg-slate-200 dark:bg-surface-dark p-1 shadow-inner">
        <a href="financialreports.php?view=day"
           class="flex h-full grow items-center justify-center rounded-lg px-2 text-sm font-bold <?php echo ($view=="day") ? "bg-white dark:bg-background-dark text-slate-900 dark:text-white shadow-sm" : "text-slate-500 dark:text-slate-400"; ?>">
          Day
        </a>
        <a href="financialreports.php?view=month"
           class="flex h-full grow items-center justify-center rounded-lg px-2 text-sm font-bold <?php echo ($view=="month") ? "bg-white dark:bg-background-dark text-slate-900 dark:text-white shadow-sm" : "text-slate-500 dark:text-slate-400"; ?>">
          Month
        </a>
        <a href="financialreports.php?view=year"
           class="flex h-full grow items-center justify-center rounded-lg px-2 text-sm font-bold <?php echo ($view=="year") ? "bg-white dark:bg-background-dark text-slate-900 dark:text-white shadow-sm" : "text-slate-500 dark:text-slate-400"; ?>">
          Year
        </a>
      </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <div class="p-6 rounded-2xl bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark shadow-sm">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Income</p>
        <h2 class="text-3xl font-black mt-2 text-emerald-500">$<?php echo number_format($total_income, 2); ?></h2>
      </div>

      <div class="p-6 rounded-2xl bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark shadow-sm">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Expenses</p>
        <h2 class="text-3xl font-black mt-2 text-red-400">$<?php echo number_format($total_expense, 2); ?></h2>
      </div>

      <div class="p-6 rounded-2xl bg-primary/10 dark:bg-primary/5 border border-primary/20 rounded-2xl shadow-sm">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-500 dark:text-slate-300">Remaining Balance</p>
        <h2 class="text-3xl font-black mt-2">$<?php echo number_format($remaining_balance, 2); ?></h2>
      </div>

    </div>

    <!-- Category Spending Visualization -->
    <section class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-6 shadow-sm">
      <h3 class="text-xl font-black mb-6">Category Spending Breakdown</h3>

      <div class="space-y-5">
        <?php 
        if (mysqli_num_rows($categoriesQuery) > 0) {
            while($cat = mysqli_fetch_assoc($categoriesQuery)) { 
                $category = $cat["category"];
                $spent = $cat["spent"];
                $percentage = ($total_expense > 0) ? ($spent / $total_expense) * 100 : 0;
        ?>
          <div class="p-5 rounded-xl border border-slate-200 dark:border-border-dark bg-slate-50 dark:bg-background-dark/40">
            <div class="flex justify-between items-center mb-2">
              <p class="font-bold text-slate-900 dark:text-white"><?php echo htmlspecialchars($category); ?></p>
              <p class="text-sm font-black text-slate-900 dark:text-white">$<?php echo number_format($spent,2); ?></p>
            </div>

            <div class="w-full h-3 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
              <div class="h-3 bg-primary rounded-full" style="width: <?php echo $percentage; ?>%"></div>
            </div>
            <p class="text-xs text-slate-500 mt-2 text-right"><?php echo number_format($percentage, 1); ?>% of total expenses</p>
          </div>
        <?php 
            } 
        } else {
            echo '<p class="text-slate-500 font-medium">No expenses recorded for this period.</p>';
        }
        ?>
      </div>
    </section>

    <!-- Transactions -->
    <section class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl overflow-hidden shadow-sm">
      <div class="p-6 border-b border-slate-200 dark:border-border-dark">
        <h3 class="text-xl font-black">Recent Transactions</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
          Latest transactions based on selected filter
        </p>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50 dark:bg-background-dark/50 text-slate-500 uppercase text-xs font-black tracking-widest">
            <tr>
              <th class="px-6 py-4">Type</th>
              <th class="px-6 py-4">Category</th>
              <th class="px-6 py-4">Note</th>
              <th class="px-6 py-4">Date</th>
              <th class="px-6 py-4 text-right">Amount</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 dark:divide-border-dark">
            <?php while($t = mysqli_fetch_assoc($transactionsQuery)) { ?>
              <tr class="hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                <td class="px-6 py-4 font-bold capitalize <?php echo ($t["type"]=="income") ? "text-emerald-400" : "text-red-400"; ?>">
                  <?php echo htmlspecialchars($t["type"]); ?>
                </td>
                <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                  <?php echo htmlspecialchars($t["category"]); ?>
                </td>
                <td class="px-6 py-4 text-slate-500">
                  <?php echo htmlspecialchars($t["note"]); ?>
                </td>
                <td class="px-6 py-4 text-slate-500 font-semibold">
                  <?php echo htmlspecialchars($t["transaction_date"]); ?>
                </td>
                <td class="px-6 py-4 text-right font-black <?php echo ($t["type"]=="income") ? "text-emerald-400" : "text-red-400"; ?>">
                  $<?php echo number_format($t["amount"],2); ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>

  <footer class="border-t border-slate-200 dark:border-border-dark py-8 text-center">
    <p class="text-slate-500 text-sm font-medium">
      © 2024 SpendWise Financial Reports. All rights reserved.
    </p>
  </footer>

</div>

</body>
</html>

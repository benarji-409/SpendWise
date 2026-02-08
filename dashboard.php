<?php
include("auth.php");
include("db.php");

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"];

// Download CSV Report FIRST (Before Any HTML Output)
if (isset($_GET["download"]) && $_GET["download"] == "csv") {

    header("Content-Type: text/csv; charset=UTF-8");
    header("Content-Disposition: attachment; filename=spendwise_report.csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    $output = fopen("php://output", "w");

    fputcsv($output, ["Type", "Amount", "Category", "Note", "Date"]);

    $query = $conn->prepare("SELECT type, amount, category, note, transaction_date FROM transactions WHERE user_id=? ORDER BY transaction_date DESC");
    $query->bind_param("i", $user_id);
    $query->execute();
    $result = $query->get_result();

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row["type"],
            $row["amount"],
            $row["category"],
            $row["note"],
            $row["transaction_date"]
        ]);
    }

    fclose($output);
    exit();
}

// Handle Add Transaction
if (isset($_POST["add_transaction"])) {
    $type = $_POST["type"];
    $amount = floatval($_POST["amount"]);
    $category = $_POST["category"];
    $note = $_POST["note"];
    $date = $_POST["transaction_date"];

    if ($amount > 0 && !empty($category) && !empty($date)) {
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, amount, category, note, transaction_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isdsss", $user_id, $type, $amount, $category, $note, $date);
        $stmt->execute();
        $stmt->close();

        header("Location: dashboard.php");
        exit();
    }
}

// Handle Budget Save
if (isset($_POST["save_budget"])) {
    $budget_category = $_POST["budget_category"];
    $budget_amount = floatval($_POST["budget_amount"]);

    if ($budget_amount > 0 && !empty($budget_category)) {
        $check = $conn->prepare("SELECT id FROM category_budgets WHERE user_id=? AND category=? LIMIT 1");
        $check->bind_param("is", $user_id, $budget_category);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $update = $conn->prepare("UPDATE category_budgets SET budget_amount=? WHERE user_id=? AND category=?");
            $update->bind_param("dis", $budget_amount, $user_id, $budget_category);
            $update->execute();
            $update->close();
        } else {
            $insert = $conn->prepare("INSERT INTO category_budgets (user_id, category, budget_amount) VALUES (?, ?, ?)");
            $insert->bind_param("isd", $user_id, $budget_category, $budget_amount);
            $insert->execute();
            $insert->close();
        }

        $check->close();
        header("Location: dashboard.php");
        exit();
    }
}

// Total Income
$incomeQuery = $conn->prepare("SELECT SUM(amount) AS total_income FROM transactions WHERE user_id=? AND type='income'");
$incomeQuery->bind_param("i", $user_id);
$incomeQuery->execute();
$incomeResult = $incomeQuery->get_result()->fetch_assoc();
$total_income = $incomeResult["total_income"] ?? 0;
$incomeQuery->close();

// Total Expense
$expenseQuery = $conn->prepare("SELECT SUM(amount) AS total_expense FROM transactions WHERE user_id=? AND type='expense'");
$expenseQuery->bind_param("i", $user_id);
$expenseQuery->execute();
$expenseResult = $expenseQuery->get_result()->fetch_assoc();
$total_expense = $expenseResult["total_expense"] ?? 0;
$expenseQuery->close();

$remaining_balance = $total_income - $total_expense;

// Recent Transactions
$recentQuery = $conn->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY transaction_date DESC LIMIT 8");
$recentQuery->bind_param("i", $user_id);
$recentQuery->execute();
$recentTransactions = $recentQuery->get_result();
$recentQuery->close();

// Category Budgets with spending
$budgetQuery = $conn->prepare("
    SELECT b.category, b.budget_amount,
    IFNULL(SUM(t.amount), 0) AS spent_amount
    FROM category_budgets b
    LEFT JOIN transactions t 
    ON b.user_id = t.user_id 
    AND b.category = t.category
    AND t.type='expense'
    WHERE b.user_id=?
    GROUP BY b.category, b.budget_amount
");
$budgetQuery->bind_param("i", $user_id);
$budgetQuery->execute();
$budgetData = $budgetQuery->get_result();
$budgetQuery->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SpendWise Dashboard</title>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
      }
    }
  }
}
</script>

<style>
body { font-family: 'Inter', sans-serif; }
.glass-nav {
  background: rgba(15, 23, 42, 0.9);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(56, 189, 248, 0.1);
}
</style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white min-h-screen font-display">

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
      <a class="text-sm font-bold text-primary border-b-2 border-primary pb-1" href="dashboard.php">Dashboard</a>
      <a class="text-sm font-medium text-slate-400 hover:text-white transition-colors" href="financialreports.php">Financial Reports</a>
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

<main class="flex-1 px-6 lg:px-12 py-10 pt-28 max-w-7xl mx-auto w-full">

  <!-- HEADER -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
      <h1 class="text-4xl font-black tracking-tight">Dashboard</h1>
      <p class="text-slate-500 dark:text-slate-400 mt-1">
        Welcome back, <?php echo htmlspecialchars($user_name); ?>
      </p>
    </div>

    <div class="flex gap-3">
      <a href="dashboard.php?download=csv"
         class="bg-primary text-slate-900 px-6 py-3 rounded-xl text-sm font-black hover:opacity-90 transition-all">
        Download Report
      </a>
    </div>
  </div>

  <!-- STATS -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    <div class="p-6 rounded-2xl bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark">
      <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Income</p>
      <h2 class="text-3xl font-black mt-2 text-emerald-500">₹<?php echo number_format($total_income, 2); ?></h2>
    </div>

    <div class="p-6 rounded-2xl bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark">
      <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Total Expense</p>
      <h2 class="text-3xl font-black mt-2 text-red-400">₹<?php echo number_format($total_expense, 2); ?></h2>
    </div>

    <div class="p-6 rounded-2xl bg-primary/10 dark:bg-primary/5 border border-primary/20 rounded-2xl">
      <p class="text-xs font-bold uppercase tracking-widest text-slate-500 dark:text-slate-300">Remaining Balance</p>
      <h2 class="text-3xl font-black mt-2 text-primary">₹<?php echo number_format($remaining_balance, 2); ?></h2>
    </div>

  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- TRANSACTION FORM -->
    <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-6">
      <h2 class="text-lg font-black mb-6">Add Transaction</h2>

      <form method="POST" class="space-y-5">

        <div class="grid grid-cols-2 gap-3">
          <label class="cursor-pointer">
            <input type="radio" name="type" value="income" class="peer sr-only" checked>
            <div class="text-center py-3 rounded-xl border border-slate-200 dark:border-border-dark peer-checked:bg-emerald-500 peer-checked:text-white font-bold">
              Add Income
            </div>
          </label>

          <label class="cursor-pointer">
            <input type="radio" name="type" value="expense" class="peer sr-only">
            <div class="text-center py-3 rounded-xl border border-slate-200 dark:border-border-dark peer-checked:bg-red-500 peer-checked:text-white font-bold">
              Log Expense
            </div>
          </label>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Amount</label>
          <input type="number" step="0.01" name="amount" required
                 class="w-full rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark px-4 py-3 font-bold">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Category</label>
          <select name="category" required
                  class="w-full rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark px-4 py-3 font-bold">
            <option>Food</option>
            <option>Rent</option>
            <option>Shopping</option>
            <option>Travel</option>
            <option>Entertainment</option>
            <option>Education</option>
            <option>Salary</option>
            <option>Others</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Note</label>
          <input type="text" name="note"
                 class="w-full rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark px-4 py-3">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Date</label>
          <input type="date" name="transaction_date" required
                 class="w-full rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark px-4 py-3 font-bold">
        </div>

        <button type="submit" name="add_transaction"
                class="w-full bg-primary text-slate-900 font-black py-4 rounded-xl hover:opacity-90 transition-all">
          Save Transaction
        </button>
      </form>
    </div>

    <!-- RECENT TRANSACTIONS -->
    <div class="lg:col-span-2 bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl overflow-hidden">
      <div class="p-6 border-b border-slate-100 dark:border-border-dark flex justify-between items-center">
        <h2 class="text-lg font-black">Transaction History</h2>
        <p class="text-xs text-slate-400 font-bold"><?php echo date("F Y"); ?></p>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-slate-50 dark:bg-background-dark text-slate-500 uppercase text-xs font-bold">
            <tr>
              <th class="px-6 py-4 text-left">Type</th>
              <th class="px-6 py-4 text-left">Category</th>
              <th class="px-6 py-4 text-left">Note</th>
              <th class="px-6 py-4 text-left">Date</th>
              <th class="px-6 py-4 text-right">Amount</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-border-dark">

            <?php if ($recentTransactions->num_rows > 0) { ?>
              <?php while ($row = $recentTransactions->fetch_assoc()) { ?>
                <tr class="hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                  <td class="px-6 py-4 font-bold <?php echo ($row["type"] == "income") ? "text-emerald-500" : "text-red-400"; ?>">
                    <?php echo strtoupper($row["type"]); ?>
                  </td>
                  <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($row["category"]); ?></td>
                  <td class="px-6 py-4 text-slate-500"><?php echo htmlspecialchars($row["note"]); ?></td>
                  <td class="px-6 py-4 text-slate-500"><?php echo htmlspecialchars($row["transaction_date"]); ?></td>
                  <td class="px-6 py-4 text-right font-black">
                    ₹<?php echo number_format($row["amount"], 2); ?>
                  </td>
                </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="5" class="px-6 py-10 text-center text-slate-500 font-bold">
                  No transactions yet. Add your first transaction.
                </td>
              </tr>
            <?php } ?>

          </tbody>
        </table>
      </div>
    </div>

  </div>

  <!-- BUDGET SECTION -->
  <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl p-6">
      <h2 class="text-lg font-black mb-6">Set Category Budget</h2>

      <form method="POST" class="space-y-5">
        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Category</label>
          <input type="text" name="budget_category" required
                 class="w-full rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark px-4 py-3 font-bold"
                 placeholder="Example: Food">
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Budget Amount</label>
          <input type="number" step="0.01" name="budget_amount" required
                 class="w-full rounded-xl bg-slate-50 dark:bg-background-dark border border-slate-200 dark:border-border-dark px-4 py-3 font-bold"
                 placeholder="Example: 5000">
        </div>

        <button type="submit" name="save_budget"
                class="w-full bg-primary text-slate-900 font-black py-4 rounded-xl hover:opacity-90 transition-all">
          Save Budget
        </button>
      </form>
    </div>

    <div class="lg:col-span-2 bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark rounded-2xl overflow-hidden">
      <div class="p-6 border-b border-slate-100 dark:border-border-dark">
        <h2 class="text-lg font-black">Category Budgets</h2>
      </div>

      <div class="divide-y divide-slate-100 dark:divide-border-dark">

        <?php if ($budgetData->num_rows > 0) { ?>
          <?php while ($b = $budgetData->fetch_assoc()) { 
              $budget = $b["budget_amount"];
              $spent = $b["spent_amount"];
              $percent = ($budget > 0) ? min(100, ($spent / $budget) * 100) : 0;
              $status = ($spent > $budget) ? "Above Limit" : "Below Limit";
              $statusColor = ($spent > $budget) ? "text-red-400" : "text-emerald-500";
          ?>
            <div class="p-6">
              <div class="flex justify-between items-center mb-2">
                <h3 class="font-black text-white"><?php echo htmlspecialchars($b["category"]); ?></h3>
                <span class="font-black <?php echo $statusColor; ?>"><?php echo $status; ?></span>
              </div>

              <p class="text-sm text-slate-400 mb-3">
                Spent: ₹<?php echo number_format($spent, 2); ?> / Budget: ₹<?php echo number_format($budget, 2); ?>
              </p>

              <div class="w-full bg-slate-200 dark:bg-background-dark rounded-full h-3 overflow-hidden">
                <div class="bg-primary h-3 rounded-full" style="width: <?php echo $percent; ?>%"></div>
              </div>
            </div>
          <?php } ?>
        <?php } else { ?>
          <div class="p-10 text-center text-slate-500 font-bold">
            No budgets set yet.
          </div>
        <?php } ?>

      </div>
    </div>

  </div>

</main>

</div>
</body>
</html>

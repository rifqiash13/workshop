<?php

$file = '/Users/muhammadrifqiashari/development/laravel/workshop/resources/views/dashboard/admin/pages/pos.blade.php';
$content = file_get_contents($file);

// Replace common light/dark combos with pure dark premium classes
$replacements = [
    'rounded-2xl border border-zinc-200 bg-white p-12 text-center shadow-sm dark:border-zinc-800 dark:bg-zinc-900' => 'rounded-2xl border border-white/5 bg-[#0D1018] p-12 text-center shadow-lg',
    'rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm hover:border-orange-500/30 dark:border-zinc-800 dark:bg-zinc-900' => 'rounded-2xl border border-white/5 bg-[#0D1018] p-5 shadow-lg hover:border-orange-500/30',
    'rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900' => 'rounded-2xl border border-white/5 bg-[#0D1018] p-5 shadow-lg',
    'bg-zinc-100 dark:bg-zinc-800' => 'bg-[#111520]',
    'text-zinc-600 dark:text-zinc-400' => 'text-zinc-400',
    'border-zinc-200 dark:border-zinc-700' => 'border-white/10',
    'text-zinc-900 dark:text-white' => 'text-white',
    'text-zinc-500 dark:text-zinc-400' => 'text-zinc-400',
    'bg-zinc-50 dark:bg-zinc-800/40' => 'bg-[#111520]',
    'bg-zinc-50 dark:bg-zinc-850' => 'bg-[#111520]',
    'border-zinc-150 dark:border-zinc-800' => 'border-white/5',
    'text-zinc-550 dark:text-zinc-500' => 'text-zinc-500',
    'text-zinc-700 dark:text-zinc-300' => 'text-zinc-300',
    'bg-white dark:border-zinc-800 dark:bg-zinc-900' => 'bg-[#0D1018] border-white/5',
    'bg-zinc-100 border border-zinc-200' => 'bg-[#111520] border-white/5',
    'bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700' => 'bg-[#111520] hover:bg-white/5',
    'text-zinc-900 dark:text-zinc-150' => 'text-zinc-300',
    'bg-zinc-50 border border-zinc-200' => 'bg-[#111520] border-white/5',
    'bg-zinc-100 border border-zinc-250' => 'bg-[#111520] border-white/5',
    'border-zinc-200 dark:border-zinc-800' => 'border-white/5',
    'dark:bg-zinc-800/40' => 'bg-[#111520]',
    'dark:bg-zinc-900/60' => 'bg-[#080A0F]',
    'text-zinc-650 dark:text-zinc-400' => 'text-zinc-400',
    'text-zinc-950 dark:text-zinc-200' => 'text-zinc-200',
    'border-zinc-100 dark:border-zinc-850' => 'border-white/5',
    'border border-zinc-200 dark:border-zinc-700 hover:border-orange-500 dark:hover:border-orange-500' => 'border border-white/10 hover:border-orange-500',
    'bg-zinc-100 hover:bg-orange-500 dark:bg-zinc-800 dark:hover:bg-orange-500' => 'bg-[#111520] hover:bg-orange-500',
    'text-zinc-900 dark:text-zinc-100 hover:text-white dark:hover:text-white' => 'text-zinc-300 hover:text-white',
    'bg-zinc-100 dark:bg-zinc-850' => 'bg-[#111520]',
    'bg-zinc-200 dark:bg-zinc-700' => 'bg-white/10',
    'text-zinc-800 dark:text-zinc-200' => 'text-white',
    
    // Proportionality and Layout Adjustments
    'xl:grid-cols-3' => 'xl:grid-cols-4',
    'xl:col-span-2' => 'xl:col-span-3',
];

foreach ($replacements as $search => $replace) {
    $content = str_replace($search, $replace, $content);
}

// Remove remaining rogue bg-white and dark: classes except in the QRIS mockup
$content = preg_replace('/bg-white(?!\s+rounded-xl\s+inline-block|\s+!important)/', 'bg-[#0D1018]', $content);
$content = preg_replace('/dark:[a-z0-9\-]+/', '', $content);

file_put_contents($file, $content);
echo "POS theme fixed successfully.";
?>

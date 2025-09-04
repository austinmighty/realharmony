<?php
function showTailwindAlert($type, $message) {
    $styles = [
        'success' => 'bg-green-100 text-green-800 border-green-300',
        'error'   => 'bg-red-100 text-red-800 border-red-300',
        'info'    => 'bg-blue-100 text-blue-800 border-blue-300'
    ];

    $icon = [
        'success' => '✅',
        'error'   => '❌',
        'info'    => 'ℹ️'
    ];

    if (!isset($styles[$type])) return;

    echo "<div class='w-full max-w-3xl mx-auto mt-4 border-l-4 p-4 rounded shadow-sm {$styles[$type]}'>
            <div class='flex items-center gap-3'>
                <span class='text-xl'>{$icon[$type]}</span>
                <div><strong class='capitalize'>$type:</strong> $message</div>
            </div>
          </div>";
}

if (isset($_GET['created']) && $_GET['created'] == 1) {
    showTailwindAlert('success', 'Created successfully.');
}

if (isset($_GET['updated']) && $_GET['updated'] == 1) {
    showTailwindAlert('success', 'Updated successfully.');
}

if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
    showTailwindAlert('success', 'Deleted successfully.');
}

if (isset($_GET['error'])) {
    $msg = htmlspecialchars($_GET['error']);
    showTailwindAlert('error', $msg ?: 'An unexpected error occurred.');
}
?>

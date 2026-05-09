<?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);

$nav = [
    ['label' => 'Burials', 'href' => 'index.php',  'roles' => ['admin', 'staff', 'viewer']],
    ['label' => 'Users',   'href' => 'users.php',   'roles' => ['admin']],
];
?>

<aside class="w-64 bg-gray-900 border-r border-gray-800 min-h-screen flex flex-col fixed top-0 left-0">

  <!-- Logo -->
  <div class="px-6 py-6 border-b border-gray-800">
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 bg-gray-700 rounded-lg flex items-center justify-center">
        <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path>
        </svg>
      </div>
      <div>
        <h1 class="text-sm font-semibold text-white">Funeral System</h1>
        <p class="text-xs text-gray-500">Management</p>
      </div>
    </div>
  </div>

  <!-- User info -->
  <div class="px-6 py-4 border-b border-gray-800">
    <p class="text-xs text-gray-500 mb-1">Logged in as</p>
    <p class="text-sm font-medium text-white"><?= htmlspecialchars(get_username()) ?></p>
    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium
      <?= get_role() === 'admin' ? 'bg-purple-900 text-purple-300' : '' ?>
      <?= get_role() === 'staff' ? 'bg-green-900 text-green-300'   : '' ?>
      <?= get_role() === 'viewer'? 'bg-gray-700 text-gray-300'     : '' ?>
    ">
      <?= htmlspecialchars(get_role()) ?>
    </span>
  </div>

  <!-- Nav -->
  <nav class="flex-1 px-4 py-4">
    <?php foreach ($nav as $item): ?>
      <?php if (in_array(get_role(), $item['roles'])): ?>
        <a href="/funeral-system/<?= $item['href'] ?>"
          class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium mb-1 transition
          <?= $current_page === $item['href']
            ? 'bg-gray-700 text-white'
            : 'text-gray-400 hover:bg-gray-800 hover:text-white'
          ?>"
        >
          <?= $item['label'] ?>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <!-- Logout -->
  <div class="px-4 py-4 border-t border-gray-800">
    <a href="/funeral-system/logout.php"
      class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-400 hover:bg-gray-800 hover:text-red-400 transition"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
      </svg>
      Logout
    </a>
  </div>

</aside><?php
// includes/sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);

$nav = [
    ['label' => 'Burials', 'href' => 'index.php', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'roles' => ['admin', 'staff', 'viewer']],
    ['label' => 'Users', 'href' => 'users.php', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'roles' => ['admin']],
];
?>

<aside class="w-64 bg-gray-900 border-r border-gray-800 min-h-screen flex flex-col fixed top-0 left-0">
    
    <!-- Logo Section with improved styling -->
    <div class="px-6 py-6 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500/20 to-gray-800 border border-amber-500/30 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-sm font-bold text-white tracking-tight">Funeral<span class="text-amber-400">System</span></h1>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Management Portal</p>
            </div>
        </div>
    </div>

    <!-- User Info Section with better visual hierarchy -->
    <div class="px-6 py-5 border-b border-gray-800">
        <p class="text-[11px] text-gray-500 uppercase tracking-wider mb-2">Authenticated User</p>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-white"><?= htmlspecialchars(get_username()) ?></p>
                <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-md text-xs font-medium
                    <?= get_role() === 'admin' ? 'bg-purple-900 text-purple-300 border border-purple-700/50' : '' ?>
                    <?= get_role() === 'staff' ? 'bg-emerald-900 text-emerald-300 border border-emerald-700/50' : '' ?>
                    <?= get_role() === 'viewer' ? 'bg-gray-700 text-gray-300 border border-gray-600' : '' ?>
                ">
                    <?= htmlspecialchars(get_role()) ?>
                </span>
            </div>
            <div class="w-8 h-8 rounded-full bg-gray-800 border border-gray-700 flex items-center justify-center">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Navigation with improved icons and active states -->
    <nav class="flex-1 px-3 py-6 space-y-1">
        <?php foreach ($nav as $item): ?>
            <?php if (in_array(get_role(), $item['roles'])): ?>
                <a href="/funeral-system/<?= $item['href'] ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 group
                   <?= $current_page === $item['href']
                       ? 'bg-gray-800 text-white border-l-2 border-amber-500'
                       : 'text-gray-400 hover:bg-gray-800/50 hover:text-white'
                   ?>"
                >
                    <svg class="w-5 h-5 <?= $current_page === $item['href'] ? 'text-amber-400' : 'text-gray-500 group-hover:text-gray-300' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?= $item['icon'] ?>"/>
                    </svg>
                    <?= $item['label'] ?>
                    <?php if ($current_page === $item['href']): ?>
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <!-- System Status & Footer -->
    <div class="px-4 py-4 border-t border-gray-800">
        <div class="mb-4 px-2 py-2 bg-gray-800/30 rounded-lg border border-gray-800">
            <div class="flex items-center justify-between text-xs">
                <span class="text-gray-500">System Status</span>
                <span class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-emerald-400 text-[10px]">Online</span>
                </span>
            </div>
            <div class="mt-2 text-[10px] text-gray-600">v3.2.0 • Active</div>
        </div>
        
        <!-- Logout Button with improved design -->
        <a href="/funeral-system/logout.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-all duration-200 group"
        >
            <svg class="w-5 h-5 text-gray-500 group-hover:text-red-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span>Sign Out</span>
            <kbd class="ml-auto text-[10px] text-gray-600 group-hover:text-red-400/60">⌘Q</kbd>
        </a>
    </div>
</aside>

<style>
    /* Smooth scrolling and transitions */
    aside * {
        transition-property: background-color, border-color, color, fill, stroke;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }
    
    /* Custom scrollbar for sidebar */
    aside::-webkit-scrollbar {
        width: 4px;
    }
    
    aside::-webkit-scrollbar-track {
        background: #1f2937;
    }
    
    aside::-webkit-scrollbar-thumb {
        background: #4b5563;
        border-radius: 4px;
    }
</style>
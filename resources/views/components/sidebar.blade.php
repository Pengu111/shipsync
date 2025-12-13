@php
    $navItems = [
        // MAIN
        ['label'=>'Dashboard', 'route'=>'dashboard', 'icon'=>'squares-2x2'],
        ['label'=>'Orders',    'route'=>'orders.index',    'icon'=>'document-text'],
        ['label'=>'Invoices',  'route'=>'invoices.index',  'icon'=>'clipboard-document-list'],
        ['label'=>'Customers', 'route'=>'customers.index', 'icon'=>'users'],
        ['label'=>'Services',  'route'=>'services.index',  'icon'=>'wrench-screwdriver'],
        ['label'=>'user',      'route'=>'users.index',     'icon'=>'user-circle'],

        // GROUP: DRIVERS
        [
            'label'   => 'Drivers',
            'icon'    => 'user-group',
            'children'=> [
                ['label'=>'Drivers', 'route'=>'drivers.index',       'icon'=>'user-group'],
                ['label'=>'Payroll', 'route'=>'driver-salary.index', 'icon'=>'banknotes'],
            ],
        ],

        // GROUP: TRUCKS
        [
            'label'   => 'Trucks',
            'icon'    => 'truck',
            'children'=> [
                ['label'=>'Trucks',        'route'=>'trucks.index',       'icon'=>'truck'],
                ['label'=>'Depreciation',  'route'=>'depreciation.index', 'icon'=>'archive-box'],
                ['label'=>'Maintenance',   'route'=>'expenses.index',     'icon'=>'wrench'],
            ],
        ],

        // GROUP: ACCOUNTING
        [
            'label'   => 'Accounting',
            'icon'    => 'wallet',
            'children'=> [
                ['label'=>'Cash', 'route'=>'cash.index', 'icon'=>'wallet'],
            ],
        ],

        // GROUP: REPORTS
        [
            'label'   => 'Reports',
            'icon'    => 'document-chart-bar',
            'children'=> [
                ['label'=>'Profit / Loss',   'route'=>'reports.profit_loss',    'icon'=>'chart-bar'],
                ['label'=>'Balance Sheet',   'route'=>'reports.balance_sheet',  'icon'=>'presentation-chart-bar'],
                ['label'=>'Equity Changes',  'route'=>'reports.equity_changes', 'icon'=>'receipt-percent'],
                ['label'=>'Cash Flow',       'route'=>'reports.cash_flow',      'icon'=>'credit-card']
            ],
        ],
    ];
@endphp

<aside class="w-64 bg-[#0B3B91] text-white min-h-dvh flex flex-col no-print">
  {{-- Logo --}}
  <div class="p-5 flex items-center gap-3">
    <div class="size-10 rounded-xl bg-white flex items-center justify-center">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
           stroke-width="2" stroke="#0B3B91" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 13.5V8.25A2.25 2.25 0 015.25 6h7.5A2.25 2.25 0 0115 8.25V13.5M15 13.5h2.25a2.25 2.25 0 012.25 2.25V18a1.5 1.5 0 01-1.5 1.5h-.75M6 19.5h9" />
      </svg>
    </div>
    <span class="font-semibold text-lg tracking-wide">ShipSync</span>
  </div>

  {{-- Menu --}}
  <nav class="mt-2 px-2 space-y-1">
    @foreach ($navItems as $item)
      @php
        $hasChildren = isset($item['children']);
      @endphp

      @if (! $hasChildren)
        @php
          $has   = Route::has($item['route']);
          $url   = $has ? route($item['route']) : '#';
          $active = $has ? request()->routeIs($item['route'].'*') : false;

          $base = 'flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition';
          $on   = 'bg-white text-[#0B3B91] shadow-sm';
          $off  = 'text-white/90 hover:bg-white/10';
        @endphp

        <a href="{{ $url }}" class="{{ $base }} {{ $active ? $on : $off }}"
           aria-current="{{ $active ? 'page' : 'false' }}">
          <x-dynamic-component :component="'heroicon-o-'.$item['icon']"
            class="size-5 {{ $active ? 'text-[#0B3B91]' : 'text-white' }}" />
          <span>{{ $item['label'] }}</span>
        </a>

      @else
        @php
          $children = $item['children'];

          // cek active di anak-anak
          $groupActive = false;
          foreach ($children as $child) {
              if (Route::has($child['route']) && request()->routeIs($child['route'].'*')) {
                  $groupActive = true;
                  break;
              }
          }

          $parentBase = 'flex items-center justify-between gap-3 px-3 py-2 rounded-xl text-sm transition w-full';
          $parentOn   = 'text-white/90 hover:bg-white/10';
          $parentOff  = 'text-white/90 hover:bg-white/10';
        @endphp

        <div x-data="{ open: {{ $groupActive ? 'true' : 'false' }} }" class="space-y-1">
          {{-- parent --}}
          <button type="button"
                  @click="open = !open"
                  class="{{ $parentBase }} {{ $groupActive ? $parentOn : $parentOff }}">
            <div class="flex items-center gap-3">
              <x-dynamic-component :component="'heroicon-o-'.$item['icon']"
                class="size-5 " />
              <span>{{ $item['label'] }}</span>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                 class="size-4 transform transition"
                 :class="open ? 'rotate-90' : ''">
              <path fill-rule="evenodd"
                    d="M7.21 14.77a.75.75 0 01-.02-1.06L10.17 10 7.2 6.29A.75.75 0 018.3 5.23l3.75 4a.75.75 0 010 1.04l-3.75 4a.75.75 0 01-1.09 0z"
                    clip-rule="evenodd" />
            </svg>
          </button>

          {{-- children --}}
          <div x-show="open" class="space-y-1 pl-8">
            @foreach ($children as $child)
              @php
                $has   = Route::has($child['route']);
                $url   = $has ? route($child['route']) : '#';
                $active = $has ? request()->routeIs($child['route'].'*') : false;

                $base = 'flex items-center gap-3 px-3 py-1.5 rounded-lg text-sm transition';
                $on   = 'bg-white text-[#0B3B91] shadow-sm';
                $off  = 'text-white/80 hover:bg-white/10';
              @endphp

              <a href="{{ $url }}" class="{{ $base }} {{ $active ? $on : $off }}">
                <x-dynamic-component :component="'heroicon-o-'.$child['icon']"
                  class="size-4 {{ $active ? 'text-[#0B3B91]' : 'text-white' }}" />
                <span>{{ $child['label'] }}</span>
              </a>
            @endforeach
          </div>
        </div>
      @endif
    @endforeach
  </nav>

  <div class="mt-auto p-4 text-xs text-white/70 border-t border-white/10">
    © {{ date('Y') }} ShipSync
  </div>
</aside>

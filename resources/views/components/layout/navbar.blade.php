@php
    $guestItems = [
        ['label' => 'Home', 'route' => 'home', 'active' => ['home']],
        ['label' => 'Documentation', 'route' => 'documentation.index', 'active' => ['documentation.index']],
        ['label' => 'About', 'route' => 'about', 'active' => ['about']],
        ['label' => 'Login', 'route' => 'login', 'active' => ['login']],
        ['label' => 'Register', 'route' => 'register', 'active' => ['register']],
    ];

    $authItems = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => ['dashboard']],
        [
            'label' => 'Generate',
            'route' => 'recommendation.create',
            'active' => ['recommendation.index', 'recommendation.create', 'recommendation.generate'],
        ],
        [
            'label' => 'History',
            'route' => 'recommendation.history',
            'active' => ['recommendation.history', 'recommendation.show'],
        ],
        ['label' => 'Documentation', 'route' => 'documentation.index', 'active' => ['documentation.index']],
        ['label' => 'Chatbot', 'route' => 'chatbot.index', 'active' => ['chatbot.index']],
    ];

    $linkBase = 'ui-nav-link';
    $linkActive = 'ui-nav-link-active';
    $linkIdle = '';

    $guestLogin = 'ui-button ui-button-secondary';
    $guestRegister = 'ui-button ui-button-primary';
@endphp

<header
    x-data="{ open: false, userMenuOpen: false, showLogoutModal: false }"
    @keydown.escape.window="showLogoutModal = false"
    class="relative z-50 border-b border-slate-700 bg-slate-950/90"
>
    <div class="mx-auto w-full max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="group flex items-center gap-3">
                <span class="sw-icon-tile h-12 w-12 border-transparent bg-transparent">
                    <img
                        src="{{ asset('images/StackWise_Logo.png') }}"
                        alt="StackWise AI Logo"
                        class="sw-icon-float h-12 w-12 shrink-0 object-contain"
                        width="48"
                        height="48"
                    />
                </span>
                <div>
                    <p class="text-sm font-semibold tracking-wide text-white">StackWise AI</p>
                    <p class="text-xs text-slate-400">Tech stack decision support system</p>
                </div>
            </a>

            <button
                type="button"
                class="ui-button ui-button-secondary md:hidden"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-label="Toggle navigation"
            >
                Menu
            </button>

            @auth
                <nav class="hidden flex-wrap items-center justify-end gap-2 md:flex">
                    @foreach ($authItems as $item)
                        @php
                            $isActive = request()->routeIs(...$item['active']);
                            $isGenerate = $item['route'] === 'recommendation.create';
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="{{ $isGenerate ? 'ui-nav-link ui-nav-generate' : $linkBase.' '.($isActive ? $linkActive : $linkIdle) }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    <form x-ref="logoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>

                    <div class="relative">
                        <button
                            type="button"
                            class="ui-nav-link gap-3"
                            @click="userMenuOpen = ! userMenuOpen"
                            :aria-expanded="userMenuOpen.toString()"
                            aria-label="Open user menu"
                        >
                            <x-ui.user-avatar :name="auth()->user()->name" size="sm" />
                            <div class="hidden min-w-0 sm:block">
                                <p class="max-w-[12rem] truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                                <p class="max-w-[12rem] truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                            </div>
                            <svg class="h-4 w-4 text-slate-400 transition group-hover:text-slate-200" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div
                            x-show="userMenuOpen"
                            x-cloak
                            @click.away="userMenuOpen = false"
                            class="ui-card absolute right-0 mt-3 w-72 overflow-hidden p-0"
                        >
                            <div class="flex items-center gap-3 border-b border-slate-700 px-4 py-4">
                                <x-ui.user-avatar :name="auth()->user()->name" size="md" />
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                                    <p class="mt-1 text-[11px] text-slate-500">
                                        Member since {{ auth()->user()->created_at?->format('M Y') }}
                                        <span class="mx-2 text-slate-600">•</span>
                                        <span class="inline-flex items-center gap-1 text-emerald-200/90">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                            Active
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="p-2">
                                <a href="{{ route('profile.edit') }}" class="ui-nav-link">
                                    <span class="text-slate-400">Profile</span>
                                </a>
                                <a href="{{ route('profile.edit') }}" class="ui-nav-link">
                                    <span class="text-slate-400">Settings</span>
                                </a>
                                <a href="{{ route('recommendation.history') }}" class="ui-nav-link">
                                    <span class="text-slate-400">Recommendation History</span>
                                </a>
                            </div>

                            <div class="border-t border-slate-700 p-2">
                                <button
                                    type="button"
                                    class="ui-button ui-button-danger w-full"
                                    @click="userMenuOpen = false; showLogoutModal = true"
                                >
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                </nav>
            @endauth

            @guest
                <nav class="hidden flex-wrap items-center justify-end gap-2 md:flex">
                    @foreach ($guestItems as $item)
                        @php
                            $isActive = request()->routeIs(...$item['active']);
                        @endphp

                        @if ($item['route'] === 'login')
                            <a href="{{ route($item['route']) }}" class="{{ $guestLogin }}">
                                {{ $item['label'] }}
                            </a>
                        @elseif ($item['route'] === 'register')
                            <a href="{{ route($item['route']) }}" class="{{ $guestRegister }}">
                                {{ $item['label'] }}
                            </a>
                        @else
                            <a
                                href="{{ route($item['route']) }}"
                                class="{{ $linkBase }} {{ $isActive ? $linkActive : $linkIdle }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endif
                    @endforeach
                </nav>
            @endguest
        </div>

        @auth
            <nav x-show="open" x-cloak class="mt-4 grid gap-2 md:hidden">
                <div class="ui-card">
                    <div class="flex items-center gap-3">
                        <x-ui.user-avatar :name="auth()->user()->name" size="md" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">Member since {{ auth()->user()->created_at?->format('M Y') }}</p>
                        </div>
                    </div>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        <a href="{{ route('profile.edit') }}" class="ui-nav-link">
                            Profile
                        </a>
                        <a href="{{ route('recommendation.history') }}" class="ui-nav-link">
                            History
                        </a>
                    </div>
                </div>

                @foreach ($authItems as $item)
                    @php
                        $isActive = request()->routeIs(...$item['active']);
                        $isGenerate = $item['route'] === 'recommendation.create';
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="{{ $isGenerate ? 'ui-nav-link ui-nav-generate' : 'ui-nav-link '.($isActive ? 'ui-nav-link-active' : '') }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <form method="POST" action="{{ route('logout') }}" class="hidden">
                    @csrf
                </form>

                <button
                    type="button"
                    class="ui-nav-link w-full justify-start"
                    @click="showLogoutModal = true"
                >
                    Logout
                </button>
            </nav>
        @endauth

        @guest
            <nav x-show="open" x-cloak class="mt-4 grid gap-2 md:hidden">
                @foreach ($guestItems as $item)
                    @php
                        $isActive = request()->routeIs(...$item['active']);
                    @endphp

                    @if ($item['route'] === 'login')
                        <a
                            href="{{ route($item['route']) }}"
                            class="ui-button ui-button-secondary"
                        >
                            {{ $item['label'] }}
                        </a>
                    @elseif ($item['route'] === 'register')
                        <a
                            href="{{ route($item['route']) }}"
                            class="ui-button ui-button-primary"
                        >
                            {{ $item['label'] }}
                        </a>
                    @else
                        <a
                            href="{{ route($item['route']) }}"
                            class="ui-nav-link {{ $isActive ? 'ui-nav-link-active' : '' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>
        @endguest
    </div>

    @auth
        <div
            x-show="showLogoutModal"
            x-cloak
            class="fixed inset-0 z-[60] flex items-center justify-center px-4 py-8"
            aria-live="polite"
        >
            <div
                class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm"
                aria-hidden="true"
                @click="showLogoutModal = false"
            ></div>

            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="logout-modal-title"
                class="ui-card relative w-full max-w-md"
                @click.away="showLogoutModal = false"
            >
                <div class="p-1 sm:p-2">
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-2">
                            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-300/70">
                                Confirmation
                            </p>
                            <h2 id="logout-modal-title" class="text-xl font-semibold tracking-tight text-white">
                                Are you sure you want to log out?
                            </h2>
                        </div>

                        <button
                            type="button"
                            class="ui-button ui-button-secondary"
                            @click="showLogoutModal = false"
                            aria-label="Close logout confirmation"
                        >
                            Close
                        </button>
                    </div>

                    <p class="mt-4 text-sm leading-6 text-slate-300">
                        You will need to log in again to access your StackWise workspace.
                    </p>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            class="ui-button ui-button-secondary"
                            @click="showLogoutModal = false"
                        >
                            Cancel
                        </button>

                        <button
                            type="button"
                            class="ui-button ui-button-danger"
                            @click="$refs.logoutForm?.submit()"
                        >
                            Log out
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</header>

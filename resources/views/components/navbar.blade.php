<nav class="bg-gray-800">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 items-center justify-between">

      <div class="flex items-center">
        <div class="shrink-0">
          <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company"
            class="h-8 w-8" />
        </div>
        <div class="hidden md:block">
          <div class="ml-10 flex items-baseline space-x-4">
            <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
            <x-nav-link href="/students" :active="request()->is('students*')">Students</x-nav-link>
            <x-nav-link href="/guardian" :active="request()->is('guardian*')">Guardian</x-nav-link>
            <x-nav-link href="/classroom" :active="request()->is('classroom*')">Classroom</x-nav-link>
            <x-nav-link href="/teacher" :active="request()->is('teacher*')">Teacher</x-nav-link>
            <x-nav-link href="/subject" :active="request()->is('subject*')">Subject</x-nav-link>
          </div>
        </div>
      </div>

      <div class="relative ml-3">
        {{-- GUEST --}}
        @guest
          <a href="/login" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
            Login
          </a>
        @endguest

        {{-- AUTH --}}
        @auth
          <button id="profileBtn" class="flex rounded-full bg-gray-800 text-sm focus:outline-none">
            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
              alt="User">
          </button>

          <div id="profileDropdown"
            class="hidden absolute right-0 top-full mt-2 w-56 rounded-md bg-white shadow-lg border z-50">

            <div class="px-4 py-3">
              <p class="text-sm font-semibold text-gray-900">
                {{ Auth::user()->name }}
              </p>
              <p class="text-sm text-gray-500 truncate">
                {{ Auth::user()->email }}
              </p>
            </div>

            <div class="border-t">
              <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                  Logout
                </button>
              </form>
            </div>
          </div>
        @endauth
      </div>


      <div class="flex md:hidden">
        <button id="mobile-menu-button" type="button"
          class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none">
          <span class="sr-only">Open main menu</span>
          <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>
  </div>

  <div class="hidden md:hidden bg-gray-800" id="mobile-menu">
    <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
      <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
      <x-nav-link href="/students" :active="request()->is('students*')">Students</x-nav-link>
      <x-nav-link href="/guardian" :active="request()->is('guardian*')">Guardian</x-nav-link>
      <x-nav-link href="/teacher" :active="request()->is('teacher*')">Teacher</x-nav-link>
    </div>

    <div class="border-t border-gray-700 pt-4 pb-3">
      <div class="flex items-center px-5">
        <div class="shrink-0">
          @auth
            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
              alt="">
          @else
            <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=Guest" alt="">
          @endauth
        </div>
        <div class="ml-3">
          <div class="text-base font-medium text-white">{{ Auth::user()->name ?? 'Guest' }}</div>
          <div class="text-sm font-medium text-gray-400">{{ Auth::user()->email ?? '' }}</div>
        </div>
      </div>
      <div class="mt-3 space-y-1 px-2">
        @auth
          <a href="/profile"
            class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Your
            Profile</a>
          <form method="POST" action="/logout">
            @csrf
            <button type="submit"
              class="block w-full text-left rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Sign
              out</button>
          </form>
        @else
          <a href="/login"
            class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Login</a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<script>
  document.getElementById("mobile-menu-button").addEventListener("click", function () {
    const menu = document.getElementById("mobile-menu");
    const icons = this.querySelectorAll("svg");
    menu.classList.toggle("hidden");
    icons[0].classList.toggle("hidden"); // Menu icon
    icons[1].classList.toggle("hidden"); // Close icon
  });
</script>

<script>
  const profileBtn = document.getElementById('profileBtn');
  const profileDropdown = document.getElementById('profileDropdown');

  if (profileBtn) {
    profileBtn.addEventListener('click', () => {
      profileDropdown.classList.toggle('hidden');
    });
  }

  // klik di luar = nutup
  document.addEventListener('click', (e) => {
    if (profileBtn && !profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
      profileDropdown.classList.add('hidden');
    }
  });
</script>
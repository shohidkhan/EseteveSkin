


<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modern Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            primary: '#6366f1',
            darkbg: '#0f172a',
            lightbg: '#f1f5f9'
          }
        }
      }
    }
  </script>
  <style>
    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-image: url({{ asset('frontend/hexellence.png') }});
      opacity: 0.2;
      z-index: -1;
      background-size: 120px;
      animation: moveBG 30s linear infinite;
    }
    @keyframes moveBG {
      0% { background-position: 0 0; }
      100% { background-position: 2000px 0; }
    }
  </style>
</head>
<body class="transition duration-500 ease-in-out bg-lightbg dark:bg-darkbg">
  <!-- Dark Mode Toggle Button -->
  <button id="theme-toggle" aria-label="Toggle Dark Mode"
    class="z-10 fixed top-6 right-6 flex items-center justify-center w-12 h-12 rounded-full bg-primary text-white shadow-lg transition-transform duration-300 hover:scale-110 focus:outline-none">
    <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M6.05 6.05L4.636 4.636m12.728 0l-1.414 1.414M6.05 17.95l-1.414 1.414M12 7a5 5 0 100 10 5 5 0 000-10z" />
    </svg>
    <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
    </svg>
  </button>

  <!-- Login Container -->
  <div class="flex items-center justify-center min-h-screen px-4">
    <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-2xl p-8 max-w-sm w-full">
      <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-6">Welcome Back</h2>
      <form class="space-y-4" action="{{ route('login') }}" method="POST">
        @csrf
        @if (session('status'))
           <div class="mb-6 px-4 py-3 rounded-md bg-green-100 text-green-800 text-sm font-medium border border-green-300 shadow-sm">
                {{ session('status') }}
            </div>
        @endif
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
          <input type="email" placeholder="you@example.com" name="email" value="{{ old('email') }}"
            class="w-full mt-1 px-4 py-2 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white border
               focus:outline-none focus:ring-2 focus:ring-blue-500
               @error('email') border-red-500 ring-red-300  @enderror" />
        @error('email')
            <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span>
        @enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
          <input type="password" placeholder="••••••••" name="password"
            class="w-full mt-1 px-4 py-2 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-primary  focus:ring-2 focus:ring-blue-500
               @error('password') border-red-500 ring-red-300 @enderror" />
            @error('password')
                <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit"
          class="w-full bg-primary text-white py-2 rounded-xl hover:opacity-90 transition">Login</button>

      </form>
    </div>
  </div>

  <script>
    const toggleBtn = document.getElementById('theme-toggle');
    const iconSun = document.getElementById('icon-sun');
    const iconMoon = document.getElementById('icon-moon');
    const html = document.documentElement;

    function updateIcon() {
      if (html.classList.contains('dark')) {
        iconSun.classList.add('hidden');
        iconMoon.classList.remove('hidden');
      } else {
        iconSun.classList.remove('hidden');
        iconMoon.classList.add('hidden');
      }
    }

    toggleBtn.addEventListener('click', () => {
      html.classList.toggle('dark');
      localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
      updateIcon();
    });

    (function () {
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        html.classList.add('dark');
      } else {
        html.classList.remove('dark');
      }
      updateIcon();
    })();
  </script>
</body>
</html>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Property Management System - Jim's Residence</title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet"/>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
              theme: {
                extend: {
                  colors: {
                    primary: '#4b7c3b',
                    'primary-dark': '#3a6130',
                    'primary-light': '#deebd8',
                  },
                  fontFamily: {
                    serif: ['DM Serif Display', 'serif'],
                    mono: ['DM Mono', 'monospace'],
                  }
                }
              }
            }
        </script>
    </head>
    <body class="bg-stone-50 text-stone-800 font-mono min-h-screen flex">
        <!-- Left Panel -->
        <div class="hidden lg:flex w-1/2 bg-primary flex-col justify-between p-12">
            <div>
                <p class="text-xs tracking-widest uppercase text-green-300 mb-1">Property Management System</p>
                <h1 class="font-serif text-4xl text-white leading-tight">Jim's<br/>Residence</h1>
            </div>
            <div class="space-y-8">
                <div class="border-l-2 border-green-400 pl-5">
                    <p class="font-serif text-2xl text-white leading-snug">"Such nice place<br/>you'll call it home."</p>
                </div>  
            </div>
            <p class="text-xs text-green-400 tracking-widest">© {{ date('Y') }} PT Bali Investa Griya</p>
        </div>
        <!-- Right Panel / Form -->
        <div class="flex-1 flex items-center justify-center px-8 py-12 bg-stone-50">
            <div class="w-full max-w-sm">
                <div class="mb-10">
                    <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Staff Portal</p>
                    <h2 class="font-serif text-3xl text-stone-800">Sign in</h2>
                    <p class="text-xs text-stone-400 mt-1">Access the property management system</p>
                </div>
                
                <form method="POST" action="{{ route('login.post') }}">
                    @error('email')
                        <!-- Error Alert (hidden by default) -->
                        <div id="error-alert" class="bg-red-50 border-l-4 border-red-400 px-4 py-3 mb-6">
                            <p class="text-xs text-red-500 font-medium">Invalid credentials. Please try again.</p>
                        </div>
                    @enderror
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-500 mb-1.5">Email</label>
                            <input name="email" id="staff-id" type="email" placeholder="Your email" class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary"/>
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-500 mb-1.5">Password</label>
                            <div class="relative">
                                <input name="password" id="password" type="password" placeholder="••••••••" class="w-full border border-stone-300 px-3 py-2.5 text-sm bg-white text-stone-800 placeholder-stone-300 focus:outline-none focus:border-primary pr-16"/>
                                <button onclick="togglePass()" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-stone-400 hover:text-primary tracking-wide">Show</button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" id="remember" class="accent-primary w-3.5 h-3.5"/>
                            <span class="text-stone-500">Keep me signed in</span>
                            </label>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-2.5 text-sm tracking-widest uppercase hover:bg-primary-dark">Sign In</button>
                    </div>
                </form>
                <div class="mt-8 pt-6 border-t border-stone-200 text-xs text-stone-400 space-y-1">
                    <p>Need access? Contact your <span class="text-primary">system administrator</span>.</p>
                </div>
            </div>
        </div>
        <script>
            function togglePass() {
              const pw = document.getElementById('password');
              pw.type = pw.type === 'password' ? 'text' : 'password';
            }
        </script>
    </body>
</html>
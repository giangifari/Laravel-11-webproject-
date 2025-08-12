
<html class="h-full bg-gray-900">
<body class="h-full">
<div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-md flex flex-col items-center">
    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="h-10 w-auto mx-auto block" style="max-width: 150px; height: auto; display: block; margin-left: auto; margin-right: auto;">
</div>
  <div class="sm:mx-auto sm:w-full sm:max-w-md flex flex-col items-center">
    <form id="loginForm"> 
      <div>
        <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Sign in </h2>
        <label for="email" class="block text-sm/6 font-medium text-gray-100">Email address</label>
        <div class="mt-2">
          <input id="email" type="email" name="email" required autocomplete="email" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
        </div>
      </div>
      <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Sign in</button>
      </div>
    </form>
  </div>
</div>
<script src="{{ asset('js/signin.js') }}"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Warung Bu Sri - Login Sistem Kasir</title>
  @include('components.app-head')
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body class="m-0 p-0 font-sans min-h-screen flex items-center justify-center bg-gradient-to-b from-[#3f4748] to-[#8ca6b0] box-border">
  <div class="flex rounded-lg overflow-hidden w-full max-w-[600px] bg-[#8ca6b0] h-80">
    <div class="left-img">
      <img src="{{ asset('logo/warung.jpg') }}" alt="Login Image" class="h-full w-40 object-cover">
    </div>
    <div class="flex-1 p-8 flex flex-col items-center justify-center box-border h-full">
      <img src="{{ asset('logo/logo_login.jpg') }}" alt="Logo" class="w-12 h-11 bg-white rounded-full flex items-center justify-center overflow-hidden mb-2 object-contain"/>
      <p class="mb-4 text-sm text-black">LOGIN</p>
      @if(!empty($error))
        <div class="bg-red-100 text-red-600 text-xs p-2 border border-red-600 rounded mb-2 text-center w-full">{{ $error }}</div>
      @endif
      @if(session('error'))
        <div class="bg-red-100 text-red-600 text-xs p-2 border border-red-600 rounded mb-2 text-center w-full">{{ session('error') }}</div>
      @endif
      <form method="POST" action="{{ route('login.post') }}" class="w-full max-w-[240px] flex flex-col gap-3">
        @csrf
        <div class="relative">
          <i class="fas fa-user absolute left-2 top-1/2 transform -translate-y-1/2 text-xs text-black"></i>
          <input type="text" name="username" placeholder="username" required class="w-full py-1.5 px-2 pl-7 text-xs border border-black rounded bg-[rgba(140,166,176,0.7)] text-black box-border" />
        </div>
        <div class="relative">
          <i class="fas fa-lock absolute left-2 top-1/2 transform -translate-y-1/2 text-xs text-black"></i>
          <input type="password" name="password" placeholder="password" required class="w-full py-1.5 px-2 pl-7 text-xs border border-black rounded bg-[rgba(140,166,176,0.7)] text-black box-border" />
        </div>
        <button type="submit" class="w-full py-1.5 text-xs bg-[#6f7f85] text-black border-none rounded cursor-pointer">LOGIN</button>
      </form>
    </div>
  </div>
</body>
</html>



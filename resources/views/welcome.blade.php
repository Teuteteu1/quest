@extends('layouts.main')

@section('title', '😃')

@section('content')
  <!-- Header -->
  <header class="fixed top-0 left-0 w-full h-16 bg-white shadow flex items-center justify-between px-4 z-10">
    <div class="text-xl font-bold">Logo</div>
    <input type="text" placeholder="Buscar..." class="border rounded px-2 py-1 w-1/3">
    <div class="flex gap-4">
      @if($user)
        <a href="">Profile</a>
        <a href="{{ route('questionnaire.create') }}">Create questionnaire</a>
        <form action="{{ route('logout') }}" method="POST">  
          @csrf
          <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit()" >Logout</a>
        </form>
      @else
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
      @endif
    </div>
  </header>

  <!-- Sidebar -->
  <aside class="fixed top-16 left-0 w-64 h-[calc(100vh-4rem)] bg-gray-100 p-4 overflow-y-auto">
    <ul class="space-y-2">
      <li><a href="#" class="block hover:text-blue-600">Categoria 1</a></li>
      <li><a href="#" class="block hover:text-blue-600">Categoria 2</a></li>
      <li><a href="#" class="block hover:text-blue-600">Categoria 3</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <main class="ml-64 mt-16 p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <div class="p-4 shadow rounded hover:bg-gray-100 cursor-pointer">
      <h2 class="text-lg font-bold">Questionário 1</h2>
      <p class="text-sm text-gray-600">Descrição breve...</p>
    </div>
    <div class="p-4 shadow rounded hover:bg-gray-100 cursor-pointer">
      <h2 class="text-lg font-bold">Questionário 2</h2>
      <p class="text-sm text-gray-600">Descrição breve...</p>
    </div>
    <div class="p-4 shadow rounded hover:bg-gray-100 cursor-pointer">
      <h2 class="text-lg font-bold">Questionário 3</h2>
      <p class="text-sm text-gray-600">Descrição breve...</p>
    </div>
    <!-- Repita os cards conforme necessário -->
  </main>
@endsection

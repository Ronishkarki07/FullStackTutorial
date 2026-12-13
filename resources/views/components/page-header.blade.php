@props([
'title',
'description' => null
])

<div class="page-header">
    <div>
        <h1>{{ $title }}</h1>

        @if($description)
        <p>{{ $description }}</p>
        @endif
    </div>
    <nav>
       @auth
	{{--Task Links--}}
       <div class="nav-link">{{ auth()->user()->name }}</div>
       <form action="{{ route('logout') }}" method="POST">
           @csrf
           <x-button type="submit" variant="outline">Log out</x-button>
       </form>
       @endauth
       @guest
       <a href="{{ route('login') }}" class="nav-link">Log in</a>
       <a href="{{ route('register') }}" class="nav-link">Register</a>
       @endguest
   </nav>


    <div>
        {{$slot}}
    </div>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>chat application</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body>
    <style>
        .btn-logout {
            padding: 0.25rem 0.6rem;
            font-size: 0.85rem;
            border-radius: 20px;
            transition: all 0.2s ease;
             margin-left: 50px;
        }

        .btn-logout:hover {
            background-color: #dc3545;
            color: white;
            margin-left: 10px;
           
        }

    </style>
    

<nav class="navbar navbar-expand-lg bg-white shadow-sm ">
  <div class="container">                    <!-- container fluid means it takes full width -->
    <a class="navbar-brand" href="{{ route('dashboard') }}" style="color: #2e477cff; font-size: 30px;" >ChatApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route('chat' , auth()->user()->id)  }}">Chat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
 <!-- User Icon + Name/Email -->
@auth

<!-- logout button -->
       <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm btn-logout">Logout</button>
                </form>
    </div>
    
  </div>
  

<div class="d-flex align-itmes-center ms-3">
  <i class="bi bi-person-circle fs-4 me-2 text-primary"></i>
  <span class="me-3 fw-semibold">
    {{ Auth::user()->name ?? Auth::user()->email}}
  </span>

</div>



</nav>
@endauth




@extends('layouts.app')

@section('content')

<div class="d-flex" style="height: 100vh; overflow: hidden;">
    @include('chat.sidebar', ['users' => $users]) <!-- ✅ Static sidebar -->

    <div class="flex-grow-1 d-flex flex-column" 
         id="chat-window"
         data-current-user-id="{{ auth()->id() }}"
         data-chatting-with-id="{{ $user->id }}"
         data-send-message-url="{{ route('send.message') }}"
         style="flex-grow:1; display:flex; flex-direction:column;">
         
         @include('chat.chat-window',['user' => $user, 'messages' => $messages] )

    </div>

</div>

@endsection




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
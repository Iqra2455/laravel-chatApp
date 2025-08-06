<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Chat UI</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-fluid {
            height: 60vh;
            background-color: #f1f4f9;
            width: 80%;
            border-radius: 30px;

            
        }

        /* Sidebar */
        

     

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

        /* User card */
        .user-card {
            display: flex;
            align-items: center;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
            padding: 0.75rem 1rem;
            text-decoration: none;
            color: #000;
            transition: all 0.3s ease;
            width: 25%;
            height: 150px;
        }

        .user-card:hover {
            background-color: #d9fdd3 !important; /* WhatsApp green */
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }

        .user-card img {
            border: 2px solid #128C7E;
            object-fit: cover;
        }

        .user-info .fw-bold {
            font-size: 16px;
            color: #333;
        }

     

       

        .btn-start {
            padding: 0.6rem 1.5rem;
            font-size: 1rem;
            border-radius: 25px;
            background-color: #25d366;
            border: none;
            color: #fff;
            transition: background-color 0.3s ease;
            
        }

        .btn-start:hover {
            background-color: #128C7E;
        }

        .streak-days .streak-icon {
    font-size: 24px;
    color: #ffffff90;
    padding: 10px;
}

.streak-days .streak-icon.active {
    background-color: #ffffff20;
    color: white;
    border-radius: 50%;
    font-weight: bold;
}


button:hover {
  background-color: #45a049;
}

    </style>
</head>
<body>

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

       <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm btn-logout">Logout</button>
                </form>
    </div>
  </div>
  
</nav>

<br>
<br>

  @auth
<div class="card shadow-sm p-3 mb-3" style="background-color: #0a9b4e; color: white; border-radius: 15px;">
    <h4 class="fw-bold">
        Welcome <span style="color: #d4f8df;">{{ Auth::user()->name }}</span>
    </h4>

    <div class="d-flex align-items-center my-2">
        <span class="me-2">⚡</span>
        <span class="fw-bold">1 Day Login Streak!</span>
        <i class="bi bi-info-circle ms-auto"></i>
    </div>

    <div class="d-flex justify-content-between mt-3 text-center streak-days">
        @php
            $days = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
            $today = now()->format('w'); // 0 = Sunday, 6 = Saturday
        @endphp

        @foreach ($days as $i => $day)
            <div class="flex-fill">
                <div class="streak-icon {{ $i == $today ? 'active' : '' }}">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div>{{ $day }}</div>
            </div>
        @endforeach
    </div>
</div>

@endauth

<br>
<br>
<br>




     <div class="container-fluid">
    

        <!-- Sidebar -->
       



            <div class="d-flex flex-row flex-warp gap-3 p-3  row g-3">
               
                @foreach($users as $user)
                    <a href="{{ route('chat', $user->id) }}" class="user-card">
                        <img src="{{ asset('images/profile icon.png') }}" class="rounded-circle me-3" width="55" height="55">
                        <div class="user-info">
                            <div style="color: #0a9b4e; font-size: 23px; " class="fw-bold">{{ $user->name }}</div>
                            
                            <small style="color: #0a9b4e;" >Tap to chat</small>
                            <br>
                            <br>
                        <button style="
  margin-left: 120px; 
  background-color: #4CAF50; 
  color: white; 
  padding: 10px 20px; 
  border: none; 
  border-radius: 5px; 
  font-size: 16px; 
  cursor: pointer; 
  transition: background-color 0.3s ease;
">
  Message
</button>

                        </div>
                    </a>

                    
                @endforeach
            </div>
        </div>

      
        
    


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
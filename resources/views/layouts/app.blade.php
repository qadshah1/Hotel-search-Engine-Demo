<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking Engine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
	
	
	
	<style>
        .object-fit-cover {
            object-fit: cover;
        }

        .card {
            border-radius: 16px;
        }

        .btn-dark {
            background-color: #0f172a;
            border: none;
        }

        .btn-dark:hover {
            background-color: #1e293b;
        }

        .card:hover {
            transform: translateY(-2px);
            transition: 0.2s ease;
        }
		
		.card:hover {
			transform: translateY(-2px);
			transition: 0.2s ease;
		}
		
		
		
		
		body {
    background: #f8fafc;
    font-family: 'Inter', sans-serif;
    padding-top: 70px;
}

/* Navbar */
.custom-navbar {
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(10px);
}

/* Cards */
.card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: all 0.25s ease;
}

.card:hover {
    transform: translateY(-5px) scale(1.01);
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
}

/* Buttons */
.btn-dark {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border: none;
    border-radius: 10px;
    padding: 10px 18px;
}

.btn-dark:hover {
    opacity: 0.9;
}

/* Page container */
main {
    padding-top: 20px;
}

/* Smooth animations */
* {
    transition: all 0.2s ease-in-out;
}
		
		
		
		
    </style>
	
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
	
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            Zotel Hotel Booking
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link active" href="/">Search</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('inventory.page') }}">Inventory</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('discount.page') }}">Discount</a>
                </li>
            </ul>
        </div>
    </div>
</nav>



<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
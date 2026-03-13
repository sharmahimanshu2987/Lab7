<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="py-4 position-relative">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="display-4">Animals</h1>
                    </div>
                </div>
                
                <!-- Theme Toggle -->
                <div class="position-absolute top-0 end-0 p-3">
                    <div class="theme-toggle-container">
                        <button class="theme-toggle-btn" id="themeToggleBtn">
                            <span class="theme-option dark-theme">Dark</span>
                            <span class="theme-option light-theme">Light</span>
                        </button>
                    </div>
                </div>
                
                <!-- Search Bar -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search Animals" aria-label="Search Animals">
                            <button class="btn btn-outline-secondary" type="button">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Navigation and Theme Toggle -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Adaptations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="php/behavior.php">Behavior</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Conservation</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Diversity</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Animal Cards -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="animal-image mb-3">
                            <img src="Penguins.png" 
                                 class="rounded-circle" alt="Penguins" width="150" height="150">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="animal-image mb-3">
                            <img src="Puppies.png" 
                                 class="rounded-circle" alt="Puppies" width="150" height="150">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="animal-image mb-3">
                            <img src="Kitten.png" 
                                 class="rounded-circle" alt="Kitten" width="150" height="150">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>

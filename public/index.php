<?php
// Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the database configuration
require_once __DIR__ . '/../config/database.php';

// Simple Native PHP Router
$request = $_SERVER['REQUEST_URI'];
$base_path = '/family-tree-app/public'; // Adjust this if your XAMPP folder structure differs

// Strip the base path from the request for clean routing
$route = str_replace($base_path, '', $request);
$route = strtok($route, '?'); // Remove query strings

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Tree Application</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#2563eb',
                            gray: '#f3f4f6',
                            white: '#ffffff'
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-gray text-gray-800 font-sans antialiased">

    <nav class="bg-brand-blue text-white p-4 shadow-md" x-data="{ open: false }">
        <div class="container mx-auto flex justify-between items-center">
            <a href="<?php echo $base_path; ?>/" class="text-xl font-bold">🌳 Family Tree</a>
            
            <button @click="open = !open" class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>

            <div class="hidden md:flex space-x-6">
                <a href="<?php echo $base_path; ?>/" class="hover:text-gray-200">Dashboard</a>
                <a href="<?php echo $base_path; ?>/members" class="hover:text-gray-200">Members</a>
                <a href="<?php echo $base_path; ?>/tree" class="hover:text-gray-200">View Tree</a>
            </div>
        </div>

        <div x-show="open" class="md:hidden mt-2 space-y-2 pb-3">
            <a href="<?php echo $base_path; ?>/" class="block hover:bg-blue-700 p-2 rounded">Dashboard</a>
            <a href="<?php echo $base_path; ?>/members" class="block hover:bg-blue-700 p-2 rounded">Members</a>
            <a href="<?php echo $base_path; ?>/tree" class="block hover:bg-blue-700 p-2 rounded">View Tree</a>
        </div>
    </nav>

    <main class="container mx-auto p-4 md:p-6 lg:p-8 mt-4">
        <?php
        // Route handling mapping directly to PRD core features
        switch ($route) {
            case '/':
            case '':
                // Load the new Dashboard Controller
                require __DIR__ . '/../src/Controllers/DashboardController.php';
                $controller = new DashboardController();
                $controller->index();
                break;
                
            case '/members':
                require __DIR__ . '/../src/Controllers/MemberController.php';
                $controller = new MemberController();
                
                // Handle form submissions
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store($_POST);
                } else {
                    // Show the UI
                    $controller->index();
                }
                break;
                
            case '/tree':
                require __DIR__ . '/../src/Controllers/TreeController.php';
                $controller = new TreeController();
                $controller->index();
                break;
                
            default:
                http_response_code(404);
                echo "<div class='text-center mt-10'><h1 class='text-4xl font-bold text-red-500'>404</h1><p>Page Not Found</p></div>";
                break;
        }
        ?>
    </main>

</body>
</html>
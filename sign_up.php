<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $telephone = $_POST['telephone'];

    $query = "INSERT INTO sign_up (nom, email, passworD, telephone)
              VALUES ('$nom', '$email', '$password', '$telephone')";

    if (mysqli_query($conn, $query)) {
        echo " vous étes inscrit avec succées";
    } else {
        echo "erreur veuillez reesayer  " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sign Up - SmileCare Dental</title>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect" />
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Inter:wght@400;500;700;900"
        onload="this.rel='stylesheet'" rel="stylesheet" />
    <style type="text/tailwindcss">
        @layer base {
            :root {
                --primary: 25 179 230;
                --background-light: 246 247 248;
                --background-dark: 17 29 33;
            }
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "rgb(var(--primary) / <alpha-value>)",
                        "background-light": "rgb(var(--background-light) / <alpha-value>)",
                        "background-dark": "rgb(var(--background-dark) / <alpha-value>)",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                },
            },
        };
    </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <header class="absolute top-0 z-50 w-full">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="size-6 text-primary">
                            <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M42.4379 44C42.4379 44 36.0744 33.9038 41.1692 24C46.8624 12.9336 42.2078 4 42.2078 4L7.01134 4C7.01134 4 11.6577 12.932 5.96912 23.9969C0.876273 33.9029 7.27094 44 7.27094 44L42.4379 44Z"
                                    fill="currentColor"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">SmileCare</h2>
                    </div>
                    <nav class="flex items-center gap-4">
                        <a class="text-sm font-medium text-slate-700 hover:text-primary dark:text-slate-300 dark:hover:text-primary transition-colors"
                            href="#">Log In</a>
                        <button
                            class="flex items-center justify-center rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold shadow-sm hover:bg-primary/90 transition-all">
                            <span>Sign Up</span>
                        </button>
                    </nav>
                </div>
            </div>
        </header>
        <main class="flex-grow flex items-center justify-center px-4 py-24 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <div class="text-center">
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Create your Account
                    </h1>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">Start your journey to a brighter smile
                        today.</p>
                </div>
                <div
                    class="mt-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm">
                    <div class="p-6 sm:p-8">
                        <form class="space-y-6" method="POST">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                    for="nom">Full Name</label>
                                <div class="mt-1">
                                    <input autocomplete="name"
                                        class="block w-full rounded-lg border-slate-300 bg-background-light dark:bg-background-dark dark:border-slate-700 shadow-sm focus:border-primary focus:ring-primary sm:text-sm"
                                        id="nom" name="nom" placeholder="John Doe" required=""
                                        type="text" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                    for="email">Email address</label>
                                <div class="mt-1">
                                    <input autocomplete="email"
                                        class="block w-full rounded-lg border-slate-300 bg-background-light dark:bg-background-dark dark:border-slate-700 shadow-sm focus:border-primary focus:ring-primary sm:text-sm"
                                        id="email" name="email" placeholder="you@example.com" required=""
                                        type="email" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                    for="password">Password</label>
                                <div class="mt-1">
                                    <input autocomplete="new-password"
                                        class="block w-full rounded-lg border-slate-300 bg-background-light dark:bg-background-dark dark:border-slate-700 shadow-sm focus:border-primary focus:ring-primary sm:text-sm"
                                        id="password" name="password" placeholder="••••••••" required=""
                                        type="password" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                        for="telephone">Phone Number</label>
                                    <span class="text-sm text-slate-500 dark:text-slate-400">Optional</span>
                                </div>
                                <div class="mt-1">
                                    <input autocomplete="tel"
                                        class="block w-full rounded-lg border-slate-300 bg-background-light dark:bg-background-dark dark:border-slate-700 shadow-sm focus:border-primary focus:ring-primary sm:text-sm"
                                        id="telephone" name="telephone" placeholder="+1 (555) 123-4567"
                                        type="tel" />
                                </div>
                            </div>
                            <div>
                                <button
                                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all"
                                    type="submit">
                                     <a class="font-medium text-primary hover:text-primary/90" href="index.html">
                                sign.up
                            </a>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div
                        class="border-t border-slate-200 dark:border-slate-800 bg-background-light dark:bg-slate-900/50 px-6 py-4 sm:px-8 rounded-b-xl">
                        <p class="text-center text-sm text-slate-600 dark:text-slate-400">
                            Already have an account?
                            <a class="font-medium text-primary hover:text-primary/90" href="log_in.php">
                                Log In
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>

</html>
<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $phon = $_POST['phon'];
    $messag = $_POST['messag'];
    $query = "INSERT INTO contact (nom, email, phon, messag) 
              VALUES ('$nom', '$email', '$phon', '$messag')";

    if (mysqli_query($conn, $query)) {
        echo "message ajouté avec succès !";
    } else {
        echo "Erreur réessayer  " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" nom="viewport" />
    <title>Clinique dentaire - Contactez nous</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap"
        rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13c8ec",
                        "background-light": "#f6f8f8",
                        "background-dark": "#101f22",
                    },
                    fontFamily: {
                        "display": ["Inter"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        .form-input {
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
        }

        .form-input:focus {
            --tw-ring-color: transparent;
            border-color: #13c8ec;
        }
    </style>
</head>

<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <header
            class="sticky top-0 z-10 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm border-b border-slate-200 dark:border-slate-800">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="size-8 text-primary">
                            <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M39.5563 34.1455V13.8546C39.5563 15.708 36.8773 17.3437 32.7927 18.3189C30.2914 18.916 27.263 19.2655 24 19.2655C20.737 19.2655 17.7086 18.916 15.2073 18.3189C11.1227 17.3437 8.44365 15.708 8.44365 13.8546V34.1455C8.44365 35.9988 11.1227 37.6346 15.2073 38.6098C17.7086 39.2069 20.737 39.5564 24 39.5564C27.263 39.5564 30.2914 39.2069 32.7927 38.6098C36.8773 37.6346 39.5563 35.9988 39.5563 34.1455Z"
                                    fill="currentColor"></path>
                                <path clip-rule="evenodd"
                                    d="M10.4485 13.8519C10.4749 13.9271 10.6203 14.246 11.379 14.7361C12.298 15.3298 13.7492 15.9145 15.6717 16.3735C18.0007 16.9296 20.8712 17.2655 24 17.2655C27.1288 17.2655 29.9993 16.9296 32.3283 16.3735C34.2508 15.9145 35.702 15.3298 36.621 14.7361C37.3796 14.246 37.5251 13.9271 37.5515 13.8519C37.5287 13.7876 37.4333 13.5973 37.0635 13.2931C36.5266 12.8516 35.6288 12.3647 34.343 11.9175C31.79 11.0295 28.1333 10.4437 24 10.4437C19.8667 10.4437 16.2099 11.0295 13.657 11.9175C12.3712 12.3647 11.4734 12.8516 10.9365 13.2931C10.5667 13.5973 10.4713 13.7876 10.4485 13.8519ZM37.5563 18.7877C36.3176 19.3925 34.8502 19.8839 33.2571 20.2642C30.5836 20.9025 27.3973 21.2655 24 21.2655C20.6027 21.2655 17.4164 20.9025 14.7429 20.2642C13.1498 19.8839 11.6824 19.3925 10.4436 18.7877V34.1275C10.4515 34.1545 10.5427 34.4867 11.379 35.027C12.298 35.6207 13.7492 36.2054 15.6717 36.6644C18.0007 37.2205 20.8712 37.5564 24 37.5564C27.1288 37.5564 29.9993 37.2205 32.3283 36.6644C34.2508 36.2054 35.702 35.6207 36.621 35.027C37.4573 34.4867 37.5485 34.1546 37.5563 34.1275V18.7877ZM41.5563 13.8546V34.1455C41.5563 36.1078 40.158 37.5042 38.7915 38.3869C37.3498 39.3182 35.4192 40.0389 33.2571 40.5551C30.5836 41.1934 27.3973 41.5564 24 41.5564C20.6027 41.5564 17.4164 41.1934 14.7429 40.5551C12.5808 40.0389 10.6502 39.3182 9.20848 38.3869C7.84205 37.5042 6.44365 36.1078 6.44365 34.1455L6.44365 13.8546C6.44365 12.2684 7.37223 11.0454 8.39581 10.2036C9.43325 9.3505 10.8137 8.67141 12.343 8.13948C15.4203 7.06909 19.5418 6.44366 24 6.44366C28.4582 6.44366 32.5797 7.06909 35.657 8.13948C37.1863 8.67141 38.5667 9.3505 39.6042 10.2036C40.6278 11.0454 41.5563 12.2684 41.5563 13.8546Z"
                                    fill="currentColor" fill-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h1 class="text-xl font-bold text-slate-900 dark:text-white">Dental Clinic</h1>
                    </div>
                    <nav class="hidden md:flex items-center gap-8">
                        <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors"
                            href="service.html">Services</a>
                        <a class="text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary transition-colors"
                            href="contact.php">Contact</a>
                        <a class="text-sm font-medium hover:text-primary transition-colors"
                            href="index.html">Accueil</a>
                    </nav>
                    <a class="hidden md:inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white shadow-sm transition-colors hover:bg-primary/80"
                        href="rendezvous.php">
                        rondez-vous
                    </a>
                </div>
            </div>
        </header>
        <main class="container mx-auto flex-grow px-4 sm:px-6 lg:px-8 py-12 md:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <div class="space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                            Contacter nous</h2>
                        <p class="text-lg text-slate-500 dark:text-slate-400">Nous sommes là pour vous aider. Contactez-nous pour toute question ou pour prendre rendez-vous.
                           </p>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white"> notre localisation</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3197.361096210255!2d5.053534025799401!3d36.73790277121142!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128d33f1b889dabb%3A0xfd8558e48ba36635!2zSW5zaW0gQsOpamHDr2E!5e0!3m2!1sar!2sdz!4v1764595091183!5m2!1sar!2sdz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">Contact Information</h3>
                        <div class="space-y-4 divide-y divide-slate-200 dark:divide-slate-800">
                            <div class="pt-4 flex justify-between">
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Address</p>
                                <p class="text-sm text-slate-700 dark:text-slate-300 text-right">INSIM Bejaia, 2ème étage, Tour Génie sider, Rue de la Liberté, Béjaïa 06000,
                                    Wellness City</p>
                            </div>
                            <div class="pt-4 flex justify-between">
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Phon</p>
                                <p class="text-sm text-slate-700 dark:text-slate-300">(555) 123-4567</p>
                            </div>
                            <div class="pt-4 flex justify-between">
                                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Email</p>
                                <p class="text-sm text-slate-700 dark:text-slate-300">info@dentalclinic.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-background-light dark:bg-background-dark p-8 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <form action="#" class="space-y-6" method="POST">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">General Inquiries</h3>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                for="nom">Name</label>
                            <div class="mt-1">
                                <input
                                    class="form-input block w-full rounded border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-primary focus:ring-primary"
                                    id="name" name="nom" placeholder="Your Name" type="text" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                for="email">Email</label>
                            <div class="mt-1">
                                <input
                                    class="form-input block w-full rounded border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-primary focus:ring-primary"
                                    id="email" name="email" placeholder="Your Email" type="email" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                for="phon">Phone</label>
                            <div class="mt-1">
                                <input
                                    class="form-input block w-full rounded border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-primary focus:ring-primary"
                                    id="phon" name="phon" placeholder="Your Phone" type="tel" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                                for="messag">Message</label>
                            <div class="mt-1">
                                <textarea
                                    class="form-input block w-full rounded border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-primary focus:ring-primary"
                                    id="messag" name="messag" placeholder="Your Message" rows="4"></textarea>
                            </div>
                        </div>
                        <div>
                            <button
                                class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-primary hover:bg-primary/80 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
                                type="submit">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <footer class="bg-background-light dark:bg-background-dark border-t border-slate-200 dark:border-slate-800">
            <div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
                    <div class="flex gap-6">
                        <a class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary dark:hover:text-primary transition-colors"
                            href="#">Privacy Policy</a>
                        <a class="text-sm text-slate-500 dark:text-slate-400 hover:text-primary dark:hover:text-primary transition-colors"
                            href="#">Terms of Service</a>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">© 2023 Dental Clinic. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

</body>

</html>
<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nom = $_POST['nom'];

  $email = $_POST['email'];
  $date_rdv = $_POST['date_rdv'];
  $heure_rdv = $_POST['heure_rdv'];
  $phon = $_POST['phon'];
  $service = $_POST['service'];
  
  $query = "INSERT INTO rendez_vous (nom, email, date_rdv, heure_rdv, phon, service)
              VALUES ('$nom', '$email', '$date_rdv', '$heure_rdv', '$phon', '$service')";
  if (mysqli_query($conn, $query)) {
     header("Location: resultat.html");
  } else {
    echo "Erreur: " . mysqli_error($conn);
  }
}

// Déterminer le mois et l'année actuels
$currentYear = date('Y');
$currentMonth = date('n');
$currentDay = date('j');

// Vérifier si des paramètres de mois/année sont passés
if (isset($_GET['month']) && isset($_GET['year'])) {
    $displayMonth = intval($_GET['month']);
    $displayYear = intval($_GET['year']);
} else {
    $displayMonth = $currentMonth;
    $displayYear = $currentYear;
}

// Nom du mois en anglais
$monthNames = [
    1 => 'Janvier', 2 => 'Fevrier', 3 => 'Mars', 4 => 'Avril',
    5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Aout',
    9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Decembre'
];

// Calculer le premier jour du mois
$firstDayOfMonth = mktime(0, 0, 0, $displayMonth, 1, $displayYear);
$daysInMonth = date('t', $firstDayOfMonth);
$firstDayOfWeek = date('w', $firstDayOfMonth); // 0 = Dimanche, 1 = Lundi, etc.

// Pour commencer la semaine par Lundi
if ($firstDayOfWeek == 0) {
    $firstDayOfWeek = 6; // Si dimanche, on décale à la fin
} else {
    $firstDayOfWeek--; // Sinon on ajuste (1 = lundi, 2 = mardi, etc.)
}

// Mois précédent et suivant
$prevMonth = $displayMonth - 1;
$prevYear = $displayYear;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $displayMonth + 1;
$nextYear = $displayYear;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

// Date sélectionnée par défaut (aujourd'hui)
$selectedDate = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Dental Care Appointment</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&amp;display=swap" rel="stylesheet" />
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#19b3e6",
            "background-light": "#f6f7f8",
            "background-dark": "#111d21",
          },
          fontFamily: {
            display: ["Inter", "sans-serif"],
          },
          borderRadius: {
            DEFAULT: "0.25rem",
            lg: "0.5rem",
            xl: "0.75rem",
            full: "9999px",
          },
        },
      },
    };
  </script>
  <style>
    .form-select {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
      background-position: right 0.5rem center;
      background-repeat: no-repeat;
      background-size: 1.5em 1.5em;
      padding-right: 2.5rem;
      -webkit-print-color-adjust: exact;
      color-adjust: exact;
    }
  </style>
  <script>
    let selectedDate = '<?php echo $selectedDate; ?>';
    
    function selectDate(year, month, day) {
      // Enlever la sélection précédente
      document.querySelectorAll('.date-cell').forEach(cell => {
        cell.classList.remove('bg-primary', 'text-white');
        cell.classList.add('hover:bg-primary/20', 'dark:hover:bg-primary/30');
      });
      
      // Ajouter la sélection à la nouvelle date
      event.target.classList.add('bg-primary', 'text-white');
      event.target.classList.remove('hover:bg-primary/20', 'dark:hover:bg-primary/30');
      
      // Mettre à jour la date sélectionnée
      selectedDate = year + '-' + ('0' + month).slice(-2) + '-' + ('0' + day).slice(-2);
      
      // Mettre à jour le champ caché
      document.getElementById('selected_date').value = selectedDate;
    }
    
    function changeMonth(direction) {
      const url = new URL(window.location.href);
      const currentMonth = <?php echo $displayMonth; ?>;
      const currentYear = <?php echo $displayYear; ?>;
      
      let newMonth = currentMonth;
      let newYear = currentYear;
      
      if (direction === 'prev') {
        newMonth = currentMonth - 1;
        if (newMonth < 1) {
          newMonth = 12;
          newYear = currentYear - 1;
        }
      } else {
        newMonth = currentMonth + 1;
        if (newMonth > 12) {
          newMonth = 1;
          newYear = currentYear + 1;
        }
      }
      
      url.searchParams.set('month', newMonth);
      url.searchParams.set('year', newYear);
      window.location.href = url.toString();
    }
    
    // Sélectionner la date actuelle au chargement si c'est le mois/année en cours
    document.addEventListener('DOMContentLoaded', function() {
      const currentYear = <?php echo $currentYear; ?>;
      const currentMonth = <?php echo $currentMonth; ?>;
      const displayYear = <?php echo $displayYear; ?>;
      const displayMonth = <?php echo $displayMonth; ?>;
      const currentDay = <?php echo $currentDay; ?>;
      
      // Si on affiche le mois/année en cours, sélectionner aujourd'hui
      if (currentYear === displayYear && currentMonth === displayMonth) {
        const cell = document.querySelector('[data-day="' + currentDay + '"]');
        if (cell) {
          cell.click();
        }
      } else {
        // Sinon sélectionner le premier jour du mois
        const cell = document.querySelector('[data-day="1"]');
        if (cell) {
          cell.click();
        }
      }
    });
  </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-gray-800 dark:text-gray-200">
  <div class="flex flex-col min-h-screen">
    <header
      class="bg-background-light dark:bg-background-dark/80 backdrop-blur-sm sticky top-0 z-20 border-b border-gray-200 dark:border-gray-700">
      <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a class="flex items-center gap-3" href="#">
          <svg class="h-8 w-8 text-primary" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_6_535)">
              <path clip-rule="evenodd"
                d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z"
                fill="currentColor" fill-rule="evenodd"></path>
            </g>
            <defs>
              <clipPath id="clip0_6_535">
                <rect fill="white" height="48" width="48"></rect>
              </clipPath>
            </defs>
          </svg>
          <h1 class="text-xl font-bold text-gray-900 dark:text-white">Soins dentaires</h1>
        </a>
        <div class="hidden md:flex items-center gap-8">
          <a class="text-sm font-medium hover:text-primary transition-colors" href="index.html">Accueil</a>
          <a class="text-sm font-medium hover:text-primary transition-colors" href="service.html">Services</a>
          <a class="text-sm font-medium hover:text-primary transition-colors" href="contact.php">Contact</a>
        </div>
      </nav>
    </header>
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
      <div
        class="w-full max-w-4xl mx-auto bg-background-light dark:bg-background-dark p-8 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
        <form class="grid grid-cols-1 md:grid-cols-2 gap-12" method="POST">
          <div class="flex flex-col gap-8">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">prenez votre rendez-vous</h2>
            <div>
              <label class="sr-only" for="service">Sélectionner un service</label>
              <select
                class="form-select w-full py-3 px-4 bg-background-light dark:bg-background-dark border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-primary focus:border-primary"
                id="service" name="service" required>
                <option value="">Selectioner service </option>
                <option value="nettoyage dentaire">nettoyage dentaire </option>
                <option value="blanchiment dentaire">blanchiment des dents </option>
                <option value="plombage dentaire">plombage dentaire </option>
                <option value="Orthopédie dento-faciale(ODF)">Orthopédie dento-faciale(ODF) </option>
              </select>
            </div>
            <div class="bg-primary/5 dark:bg-primary/10 p-4 rounded-lg">
              <div class="flex items-center justify-between mb-4">
                <button type="button" onclick="changeMonth('prev')" class="p-2 rounded-full hover:bg-primary/20 dark:hover:bg-primary/30 transition-colors">
                  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M165.66,202.34a8,8,0,0,1-11.32,11.32l-80-80a8,8,0,0,1,0-11.32l80-80a8,8,0,0,1,11.32,11.32L91.31,128Z">
                    </path>
                  </svg>
                </button>
                <p class="font-bold text-lg text-gray-900 dark:text-white">
                  <?php echo $monthNames[$displayMonth] . ' ' . $displayYear; ?>
                </p>
                <button type="button" onclick="changeMonth('next')" class="p-2 rounded-full hover:bg-primary/20 dark:hover:bg-primary/30 transition-colors">
                  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M181.66,133.66l-80,80a8,8,0,0,1-11.32-11.32L164.69,128,90.34,53.66a8,8,0,0,1,11.32-11.32l80,80A8,8,0,0,1,181.66,133.66Z">
                    </path>
                  </svg>
                </button>
              </div>
              <div class="grid grid-cols-7 gap-1 text-center text-sm">
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">L</div>
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">M</div>
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">M</div>
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">J</div>
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">V</div>
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">S</div>
                <div class="font-bold text-gray-600 dark:text-gray-400 py-2">D</div>
                
                <?php
                // Jours du mois précédent
                $prevMonthDays = date('t', mktime(0, 0, 0, $displayMonth - 1, 1, $displayYear));
                for ($i = $firstDayOfWeek; $i > 0; $i--) {
                    $day = $prevMonthDays - $i + 1;
                    echo '<div class="p-2 text-gray-400 dark:text-gray-600">' . $day . '</div>';
                }
                
                // Jours du mois actuel
                $todaySelected = false;
             for ($day = 1; $day <= $daysInMonth; $day++) {

    $dateLoop = sprintf('%04d-%02d-%02d', $displayYear, $displayMonth, $day);
    $today = date('Y-m-d');

    // يوم سابق
    $isPast = ($dateLoop < $today);

    $classes = 'date-cell p-2 rounded-full transition-colors ';
    
    if ($isPast) {
        // يوم غير قابل للاختيار
        $classes .= 'text-gray-400 cursor-not-allowed';
        echo '<div class="'.$classes.'">'.$day.'</div>';
        continue;
    }

    $classes .= 'cursor-pointer hover:bg-primary/20 dark:hover:bg-primary/30';

    echo '<div 
            data-day="'.$day.'" 
            onclick="selectDate('.$displayYear.', '.$displayMonth.', '.$day.')" 
            class="'.$classes.'">'.$day.'
          </div>';
}
 
                // Jours du mois suivant
                $nextMonthStartDay = 1;
                $cellsUsed = $daysInMonth + $firstDayOfWeek;
                $remainingCells = 42 - $cellsUsed; // 6 lignes * 7 jours
                
                if ($remainingCells > 0) {
                    for ($i = 1; $i <= $remainingCells; $i++) {
                        echo '<div class="p-2 text-gray-400 dark:text-gray-600">' . $i . '</div>';
                    }
                }
                ?>
              </div>
              <input type="hidden" id="selected_date" name="date_rdv" value="<?php echo $selectedDate; ?>" required>
            </div>
            <div>
              <label class="sr-only" for="heure_rdv">Select Time</label>
              <select
                class="form-select w-full py-3 px-4 bg-background-light dark:bg-background-dark border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-primary focus:border-primary"
                id="heure_rdv" name="heure_rdv" required>
                <option value="">Sélectionner l’heure</option>
                <option value="08:00:00">08:00 AM</option>
                <option value="10:00:00">10:00 AM</option>
                <option value="11:00:00">11:00 AM</option>
                <option value="13:00:00">01:00 PM</option>
                <option value="16:00:00">04:00 PM</option>
              </select>
            </div>
          </div>
          <div class="flex flex-col justify-center">
            <div class="bg-primary/5 dark:bg-primary/10 p-8 rounded-lg flex flex-col gap-6">
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Details du Patient</h3>
              <div class="space-y-4">
                <div>
                  <label class="sr-only" for="nom">Full Name</label>
                  <input
                    class="w-full py-3 px-4 bg-background-light dark:bg-background-dark border border-gray-300 dark:border-gray-600 rounded-lg placeholder-gray-500 focus:ring-primary focus:border-primary"
                    id="nom" name="nom" placeholder="nom" type="text" required />
                </div>
                <div>
                  <label class="sr-only" for="email">Email</label>
                  <input
                    class="w-full py-3 px-4 bg-background-light dark:bg-background-dark border border-gray-300 dark:border-gray-600 rounded-lg placeholder-gray-500 focus:ring-primary focus:border-primary"
                    id="email" name="email" placeholder="Email" type="email" required />
                </div>
                <div>
                  <label class="sr-only" for="phon">telephone</label>
                  <input
                    class="w-full py-3 px-4 bg-background-light dark:bg-background-dark border border-gray-300 dark:border-gray-600 rounded-lg placeholder-gray-500 focus:ring-primary focus:border-primary"
                    id="phon" name="phon" placeholder="Telephone" type="tel" required />
                </div>
                <button
                  class="w-full bg-primary text-white font-bold text-base py-3 px-6 rounded-lg hover:opacity-90 transition-opacity"
                  type="submit">Confirmer le rendez-vous</button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </main>
  </div>
</body>
</html>
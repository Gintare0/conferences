<?php

return [
    'app_name' => 'Konferencijų sistema',

    'nav' => [
        'home' => 'Pagrindinis',
        'client' => 'Klientas',
        'employee' => 'Darbuotojas',
        'admin' => 'Administratorius',
        'logout' => 'Atsijungti',
    ],

    'home' => [
        'title' => 'Konferencijų registracijos sistema',
        'student' => 'Studentas',
        'name' => 'Vardas, pavardė',
        'group' => 'Grupė',
        'choose_role' => 'Pasirinkite posistemį',
        'client_description' => 'Planuojamos konferencijos ir registracija į jas.',
        'employee_description' => 'Visos konferencijos ir užsiregistravę klientai.',
        'admin_description' => 'Konferencijų ir naudotojų duomenų valdymas.',
        'open' => 'Atidaryti',
    ],

    'roles' => [
        'client' => 'Kliento posistemis',
        'employee' => 'Darbuotojo posistemis',
        'admin' => 'Administratoriaus posistemis',
    ],

    'conference' => [
        'title' => 'Pavadinimas',
        'description' => 'Aprašymas',
        'speakers' => 'Lektoriai',
        'date' => 'Data',
        'time' => 'Laikas',
        'address' => 'Adresas',
        'status' => 'Būsena',
        'planned' => 'Planuojama',
        'past' => 'Įvykusi',
    ],

    'actions' => [
        'actions' => 'Veiksmai',
        'view' => 'Peržiūrėti',
        'register' => 'Registruotis',
        'edit' => 'Redaguoti',
        'delete' => 'Ištrinti',
        'create' => 'Nauja konferencija',
        'save' => 'Išsaugoti',
        'back' => 'Atgal',
    ],

    'client' => [
        'conferences_title' => 'Planuojamos konferencijos',
        'no_conferences' => 'Planuojamų konferencijų nėra.',
        'registered' => 'Sėkmingai užsiregistravote į konferenciją „:title“.',
        'cannot_register_past' => 'Į įvykusią konferenciją užsiregistruoti negalima.',
    ],

    'employee' => [
        'conferences_title' => 'Visos konferencijos',
        'registered_clients' => 'Užsiregistravę klientai',
        'no_registrations' => 'Į šią konferenciją dar niekas neužsiregistravo.',
    ],

    'admin' => [
        'manage_users' => 'Naudotojų valdymas',
        'manage_users_description' => 'Sistemos naudotojų sąrašas ir jų duomenų redagavimas.',
        'manage_conferences' => 'Konferencijų valdymas',
        'manage_conferences_description' => 'Konferencijų kūrimas, redagavimas ir šalinimas.',
    ],

    'users' => [
        'title' => 'Sistemos naudotojai',
        'edit_title' => 'Naudotojo redagavimas',
        'first_name' => 'Vardas',
        'last_name' => 'Pavardė',
        'email' => 'El. pašto adresas',
        'updated' => 'Naudotojo duomenys atnaujinti.',
    ],

    'conferences' => [
        'title' => 'Konferencijų valdymas',
        'create_title' => 'Naujos konferencijos kūrimas',
        'edit_title' => 'Konferencijos redagavimas',
        'created' => 'Konferencija sukurta.',
        'updated' => 'Konferencija atnaujinta.',
        'deleted' => 'Konferencija ištrinta.',
        'cannot_delete_past' => 'Įvykusios konferencijos ištrinti negalima.',
        'delete_disabled_hint' => 'Įvykusių konferencijų trinti negalima',
    ],
];

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Brand;
use App\Models\CarNew;
use App\Models\CarUsed;
use App\Models\ForumTopic;
use App\Models\ForumComment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────
        User::create([
            'first_name' => 'Admin',
            'last_name'  => 'AutoMoto',
            'name' => 'Admin AutoMoto',
            'email'      => 'admin@auto.com',
            // 'password'   => Hash::make('password'),
            'password' => bcrypt('password'),
            'role'       => 'admin',
        ]);

        // ── Clients ────────────────────────────────────────────────────────
        $clients = [
            ['Jean',    'Dupont',   'jean.dupont@email.com',  '06 12 34 56 78'],
            ['Marie',   'Martin',   'marie.m@email.com',      '06 98 76 54 32'],
            ['Pierre',  'Bernard',  'pierre.b@email.com',     '07 11 22 33 44'],
            ['Sophie',  'Lefebvre', 'sophie.l@email.com',     '06 55 44 33 22'],
            ['Lucas',   'Thomas',   'lucas.t@email.com',      '07 99 88 77 66'],
            ['Camille', 'Petit',    'camille.p@email.com',    '06 00 11 22 33'],
            ['Alex',    'Moreau',   'alex75@email.com',       '06 11 55 44 33'],
            ['Julie',   'Robert',   'julie.m@email.com',      '07 22 33 44 55'],
        ];

        foreach ($clients as [$fn, $ln, $email, $phone]) {
            User::create([
                'first_name' => $fn,
                'last_name'  => $ln,
                'name'       => $fn . ' ' . $ln,
                'email'      => $email,
                'password'   => Hash::make('password'),
                'role'       => 'client',
                'phone'      => $phone,
                'is_active'  => !in_array($email, ['pierre.b@email.com', 'camille.p@email.com']),
            ]);
        }

        // ── Brands ─────────────────────────────────────────────────────────
        $brandsData = [
            ['Toyota',       'Japon',      '#EF4444'],
            ['BMW',          'Allemagne',  '#3B82F6'],
            ['Mercedes-Benz','Allemagne',  '#6B7280'],
            ['Renault',      'France',     '#F59E0B'],
            ['Peugeot',      'France',     '#3B82F6'],
            ['Audi',         'Allemagne',  '#1F2937'],
            ['Ford',         'USA',        '#3B82F6'],
            ['Volkswagen',   'Allemagne',  '#3B82F6'],
        ];

        $brands = [];
        foreach ($brandsData as [$name, $country, $color]) {
            $brands[$name] = Brand::create(['name' => $name, 'country' => $country, 'color' => $color]);
        }

        // ── New Cars ───────────────────────────────────────────────────────
        $newCars = [
            [
                'brand' => 'Toyota', 'model' => 'Yaris', 'year' => 2024,
                'fuel_type' => 'Hybride', 'horsepower' => 116, 'price' => 22000,
                'description' => 'La Toyota Yaris Hybride 2024 est la référence des citadines hybrides. Pionnière de la technologie hybride, elle offre une fiabilité légendaire et une consommation exemplaire.',
                'consumption' => 3.8, 'torque' => 185, 'transmission' => 'Automatique',
                'doors' => 5, 'seats' => 5, 'trunk_volume' => 286,
                'color' => 'Rouge Vermillon', 'mileage' => 15, 'warranty_years' => 3,
                'options' => ['Caméra de recul', 'Apple CarPlay', 'Android Auto', 'Détection fatigue'],
            ],
            [
                'brand' => 'BMW', 'model' => 'Série 3', 'year' => 2024,
                'fuel_type' => 'Essence', 'horsepower' => 184, 'price' => 45900,
                'description' => 'La BMW Série 3 incarne le plaisir de conduire par excellence. Berline sportive par nature, elle allie performances, technologie et confort au quotidien.',
                'consumption' => 6.5, 'torque' => 300, 'transmission' => 'Automatique',
                'doors' => 4, 'seats' => 5, 'trunk_volume' => 480,
                'color' => 'Blanc Alpin', 'mileage' => 0, 'warranty_years' => 2,
                'options' => ['GPS', 'Caméra de recul', 'Climatisation', 'Sièges chauffants', 'Toit ouvrant'],
            ],
            [
                'brand' => 'Mercedes-Benz', 'model' => 'GLC', 'year' => 2024,
                'fuel_type' => 'Diesel', 'horsepower' => 220, 'price' => 62000,
                'description' => 'Le Mercedes GLC est le SUV premium par excellence. Alliant luxe, technologie de pointe et confort, il redéfinit les standards du segment.',
                'consumption' => 5.2, 'torque' => 440, 'transmission' => 'Automatique',
                'doors' => 5, 'seats' => 5, 'trunk_volume' => 620,
                'color' => 'Gris Sélénite', 'mileage' => 50, 'warranty_years' => 3,
                'options' => ['Toit ouvrant', 'Sièges chauffants', 'GPS', 'Aide au stationnement'],
            ],
            [
                'brand' => 'Renault', 'model' => 'Clio', 'year' => 2024,
                'fuel_type' => 'Hybride', 'horsepower' => 145, 'price' => 18500,
                'description' => 'La nouvelle Renault Clio E-Tech hybride allie économie de carburant et plaisir de conduire. Citadine moderne au design affirmé.',
                'consumption' => 4.2, 'torque' => 205, 'transmission' => 'Automatique',
                'doors' => 5, 'seats' => 5, 'trunk_volume' => 300,
                'color' => 'Bleu Iron', 'mileage' => 10, 'warranty_years' => 3,
                'options' => ['Bluetooth', 'Régulateur de vitesse', 'Aide au stationnement'],
            ],
            [
                'brand' => 'Peugeot', 'model' => '3008', 'year' => 2024,
                'fuel_type' => 'Hybride', 'horsepower' => 180, 'price' => 38000,
                'description' => 'Le Peugeot 3008 Hybrid redéfinit le SUV familial. Avec son i-Cockpit signature et ses technologies avancées, il s\'impose comme la référence du marché.',
                'consumption' => 4.8, 'torque' => 360, 'transmission' => 'Automatique',
                'doors' => 5, 'seats' => 5, 'trunk_volume' => 520,
                'color' => 'Gris Platinium', 'mileage' => 25, 'warranty_years' => 2,
                'options' => ['Cockpit 3D', 'Caméra 360°', 'Massage sièges', 'Toit panoramique'],
            ],
            [
                'brand' => 'Audi', 'model' => 'A4', 'year' => 2024,
                'fuel_type' => 'Diesel', 'horsepower' => 204, 'price' => 52000,
                'description' => 'L\'Audi A4 TDI Quattro représente le summum de la berline premium allemande. Technologie, performance et raffinement pour les conducteurs exigeants.',
                'consumption' => 5.5, 'torque' => 400, 'transmission' => 'Automatique',
                'doors' => 4, 'seats' => 5, 'trunk_volume' => 460,
                'color' => 'Noir Mythic', 'mileage' => 100, 'warranty_years' => 3,
                'options' => ['Virtual Cockpit', 'Matrix LED', 'Quattro AWD', 'Bang & Olufsen'],
            ],
        ];

        foreach ($newCars as $carData) {
            $brandName = $carData['brand'];
            unset($carData['brand']);
            $carData['brand_id'] = $brands[$brandName]->id;
            CarNew::create($carData);
        }

        // ── Used Cars ──────────────────────────────────────────────────────
        $jean   = User::where('email', 'jean.dupont@email.com')->first();
        $sophie = User::where('email', 'sophie.l@email.com')->first();
        $pierre = User::where('email', 'pierre.b@email.com')->first();
        $marie  = User::where('email', 'marie.m@email.com')->first();
        $lucas  = User::where('email', 'lucas.t@email.com')->first();
        $julie  = User::where('email', 'julie.m@email.com')->first();

        $usedCars = [
            ['user' => $jean,   'brand' => 'Peugeot',    'model' => '208 GT',  'year' => 2021, 'mileage' => 45000, 'price' => 15000, 'fuel_type' => 'Essence', 'city' => 'Paris, FR', 'seller_name' => 'Jean D.',  'status' => 'approved'],
            ['user' => $marie,  'brand' => 'Volkswagen', 'model' => 'Golf 7',  'year' => 2019, 'mileage' => 80000, 'price' => 18000, 'fuel_type' => 'Diesel',  'city' => 'Paris, FR', 'seller_name' => 'Marc P.',  'status' => 'approved'],
            ['user' => $sophie, 'brand' => 'Renault',    'model' => 'Captur',  'year' => 2022, 'mileage' => 32000, 'price' => 14500, 'fuel_type' => 'Essence', 'city' => 'Paris, FR', 'seller_name' => 'Sophie L.','status' => 'approved'],
            ['user' => $pierre, 'brand' => 'Audi',       'model' => 'A3 S-Line','year'=> 2020, 'mileage' => 60000, 'price' => 24000, 'fuel_type' => 'Diesel',  'city' => 'Paris, FR', 'seller_name' => 'Thomas B.','status' => 'approved'],
            ['user' => $julie,  'brand' => 'Toyota',     'model' => 'C-HR',    'year' => 2021, 'mileage' => 40000, 'price' => 21000, 'fuel_type' => 'Hybride', 'city' => 'Paris, FR', 'seller_name' => 'Julie M.', 'status' => 'approved'],
            ['user' => $lucas,  'brand' => 'Renault',    'model' => 'Fiat 500', 'year'=> 2018, 'mileage' => 55000, 'price' => 9500,  'fuel_type' => 'Essence', 'city' => 'Paris, FR', 'seller_name' => 'Paul R.',  'status' => 'approved'],
        ];

        foreach ($usedCars as $car) {
            CarUsed::create([
                'user_id'     => $car['user']->id,
                'brand_id'    => $brands[$car['brand']]->id,
                'model'       => $car['model'],
                'year'        => $car['year'],
                'mileage'     => $car['mileage'],
                'price'       => $car['price'],
                'fuel_type'   => $car['fuel_type'],
                'city'        => $car['city'],
                'seller_name' => $car['seller_name'],
                'status'      => $car['status'],
                'phone'       => '06 12 34 56 78',
            ]);
        }

        // ── Forum Topics ───────────────────────────────────────────────────
        $alex   = User::where('email', 'alex75@email.com')->first();
        $camille= User::where('email', 'camille.p@email.com')->first();

        $topics = [
            ['user' => $alex,   'title' => 'Meilleure voiture électrique 2024 ?',  'category' => 'Avis',      'likes' => 23, 'content' => 'Je cherche à acheter une électrique, j\'hésite entre la Tesla Model 3 et la Renault Megane E-Tech. Quels sont vos retours sur ces deux modèles ? Budget autour de 40 000€.'],
            ['user' => $jean,   'title' => 'Conseils entretien BMW Série 3',        'category' => 'Conseils',  'likes' => 12, 'content' => 'Quels sont vos recommandations pour l\'entretien des 100 000km sur une F30 ? Quelles pièces changer en priorité ?'],
            ['user' => $pierre, 'title' => 'Comparatif SUV familiaux',              'category' => 'Actualités','likes' => 45, 'content' => 'J\'ai testé le Peugeot 3008 et le Renault Austral pendant un week-end. Voici mon retour complet sur ces deux modèles familiaux très appréciés.'],
            ['user' => $sophie, 'title' => 'Bruit suspect au freinage',             'category' => 'Questions', 'likes' => 2,  'content' => 'J\'entends un sifflement quand je freine doucement, est-ce normal ? La voiture a 45 000 km. Cela concerne une Renault Clio 2020.'],
            ['user' => $marie,  'title' => 'Nouveautés du salon de Genève',         'category' => 'Actualités','likes' => 56, 'content' => 'Toutes les annonces importantes du salon de Genève 2024 résumées dans ce post. De nombreuses nouveautés hybrides et électriques étaient au programme.'],
            ['user' => $lucas,  'title' => 'Avis sur la nouvelle Yaris Hybride',   'category' => 'Avis',      'likes' => 34, 'content' => 'Après 5000km, je suis bluffé par la consommation de ma Yaris hybride. Seulement 3.5L/100km en ville ! Le mode EV est vraiment efficace en zone urbaine.'],
        ];

        $storedTopics = [];
        foreach ($topics as $t) {
            $storedTopics[] = ForumTopic::create([
                'user_id'  => $t['user']->id,
                'title'    => $t['title'],
                'category' => $t['category'],
                'likes'    => $t['likes'],
                'content'  => $t['content'],
            ]);
        }

        // ── Forum Comments ─────────────────────────────────────────────────
        $commentTexts = [
            'Très bon retour, merci pour le partage !',
            'J\'ai eu la même question, je penchais aussi pour la Tesla.',
            'C\'est un excellent sujet, merci pour le partage !',
            'Retour très utile, j\'allais acheter la même voiture.',
            'Même expérience de mon côté, totalement d\'accord.',
        ];

        foreach ($storedTopics as $topic) {
            ForumComment::create(['topic_id' => $topic->id, 'user_id' => $jean->id,   'content' => $commentTexts[0]]);
            ForumComment::create(['topic_id' => $topic->id, 'user_id' => $sophie->id, 'content' => $commentTexts[2]]);
        }
    }
}

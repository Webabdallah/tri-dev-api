<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer l'administrateur (pour te connecter à l'API)
        DB::table('users')->insert([
            'name' => 'ATAMAO Abdala',
            'email' => 'atamaoabdallah@gmail.com',
            'password' => Hash::make('Chabaninonda0!'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Ajouter des compétences
        $skillIds = [];
        $skills = [
            ['name' => 'TIA Portal (Siemens)', 'category' => 'Automatisme Industriel', 'description' => 'Programmation d\'automates Siemens S7-1200/1500. Maîtrise des FC, FB, DB, du diagnostic réseau PROFINET et de l\'intégration HMI.', 'tags' => json_encode(['S7-1500', 'PROFINET', 'Safety'])],
            ['name' => 'Python (Machine Learning)', 'category' => 'Machine Learning & IA', 'description' => 'Développement de modèles de machine learning pour l\'industrie : prédiction, détection d\'anomalies, vision par ordinateur.', 'tags' => json_encode(['TensorFlow', 'PyTorch', 'Scikit-learn'])],
            ['name' => 'Codesys', 'category' => 'Automatisme Industriel', 'description' => 'Environnement de programmation IEC 61131-3 pour automates de marques variées.', 'tags' => json_encode(['IEC 61131-3', 'PLC', 'Motion Control'])],
            ['name' => 'Réseaux Industriels (Modbus / Profinet)', 'category' => 'Terrain & Intégration', 'description' => 'Mise en place et diagnostic de réseaux industriels : Modbus RTU/TCP, Profinet, OPC UA.', 'tags' => json_encode(['Modbus', 'Profinet', 'OPC UA'])],
        ];

        foreach ($skills as $skill) {
            $id = DB::table('skills')->insertGetId(array_merge($skill, [
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            $skillIds[] = $id;
        }

        // 3. Ajouter des expériences
        DB::table('experiences')->insert([
            'company' => 'Siemens Algérie',
            'position' => 'Ingénieur Automatisme',
            'start_date' => '2018-09-01',
            'end_date' => '2022-06-30',
            'is_current' => false,
            'description' => 'Conception et programmation de systèmes automatisés pour l\'industrie automobile. Intégration de solutions SCADA.',
            'location' => 'Alger, Algérie',
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('experiences')->insert([
            'company' => 'Schneider Electric Tunisie',
            'position' => 'Chef de projet Automatisme & IA',
            'start_date' => '2022-09-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Pilotage de projets d\'automatisation avancée avec intégration de solutions d\'IA embarquée (maintenance prédictive, vision).',
            'location' => 'Tunis, Tunisie',
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Ajouter une certification
        DB::table('certifications')->insert([
            'title' => 'TIA Portal Programming (Siemens)',
            'issuing_organization' => 'Siemens AG',
            'image_url' => '/assets/certifications/siemens-tia.jpg',
            'sort_order' => 0,
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Ajouter le contenu "À propos"
        DB::table('abouts')->insert([
            'content' => "Passionné par l'industrie 4.0, j'aide les usines à gagner en performance en connectant les machines et la data. Curieux et terrain, j'aime comprendre un process pour ensuite l'optimiser avec le bon outil : que ce soit une boucle PID ou un réseau de neurones.",
            'profile_image_url' => '/assets/profile.jpg',
            'cv_file_url' => '/assets/cv.pdf',
            'linkedin_url' => 'https://linkedin.com/in/atamao-abdala',
            'github_url' => 'https://github.com/atamao-abdala',
            'twitter_url' => 'https://twitter.com/atamao-abdala',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Ajouter des projets
        $projectIds = [];
        $projects = [
            [
                'title' => 'Automate de sécurité PLC Siemens S7-1500',
                'slug' => 'automate-securite-siemens-s7-1500',
                'category' => 'automation',
                'description' => 'Conception et programmation d\'un système de sécurité SIL 2 pour une ligne d\'embouteillage. Réduction de 40% du temps de redémarrage après arrêt sécuritaire.',
                'image_url' => '/assets/projects/automation-1.jpg',
                'tags' => json_encode(['Siemens S7-1500', 'TIA Portal', 'PROFINET']),
                'github_url' => 'https://github.com/atamao-abdala/automate-securite',
                'is_published' => true,
            ],
            [
                'title' => 'Robot de tri des déchets par vision artificielle',
                'slug' => 'robot-tri-dechets-vision-artificielle',
                'category' => 'hybrid',
                'description' => 'Robot utilisant la vision par ordinateur pour trier les déchets sur un tapis roulant. Détection en temps réel avec OpenCV, contrôle du bras robotique via PLC Siemens.',
                'image_url' => '/assets/projects/hybrid-1.jpg',
                'tags' => json_encode(['Python', 'OpenCV', 'PLC Siemens']),
                'github_url' => 'https://github.com/atamao-abdala/robot-tri',
                'is_published' => true,
            ],
        ];

        foreach ($projects as $project) {
            $id = DB::table('projects')->insertGetId(array_merge($project, [
                'subtitle' => null,
                'video_url' => null,
                'schema_url' => null,
                'youtube_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
            $projectIds[] = $id;
        }

        // 7. Associer les projets aux compétences (table pivot)
        // Projet 1 (id 1) -> Compétences 1 (TIA) et 4 (Réseaux)
        if (!empty($skillIds) && !empty($projectIds)) {
            DB::table('project_skill')->insert([
                ['project_id' => $projectIds[0], 'skill_id' => $skillIds[0], 'created_at' => now(), 'updated_at' => now()],
                ['project_id' => $projectIds[0], 'skill_id' => $skillIds[3], 'created_at' => now(), 'updated_at' => now()],
                ['project_id' => $projectIds[1], 'skill_id' => $skillIds[1], 'created_at' => now(), 'updated_at' => now()],
                ['project_id' => $projectIds[1], 'skill_id' => $skillIds[2], 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}

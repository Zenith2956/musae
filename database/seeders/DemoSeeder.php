<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Sheet;
use App\Models\Training;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Données de démonstration pour la présentation du projet.
 * Idempotent : ne fait rien si les données de démo existent déjà.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email', 'claire@example.com')->exists()) {
            return;
        }

        // Instruments génériques (créés par DatabaseSeeder)
        $guitare = 1;
        $piano = 2;
        $violon = 4;

        // ---- Utilisateurs ----
        $arthur = User::where('email', 'arthur@example.com')->firstOrFail();
        $erwann = User::where('email', 'erwann@example.com')->firstOrFail();

        $claire = User::create([
            'name' => 'Claire Dubois',
            'nickname' => 'claire',
            'email' => 'claire@example.com',
            'password' => bcrypt('password123'),
            'role_id' => 2,
        ]);
        $leo = User::create([
            'name' => 'Léo Martin',
            'nickname' => 'leo',
            'email' => 'leo@example.com',
            'password' => bcrypt('password123'),
            'role_id' => 1,
        ]);
        $sarah = User::create([
            'name' => 'Sarah Benali',
            'nickname' => 'sarah',
            'email' => 'sarah@example.com',
            'password' => bcrypt('password123'),
            'role_id' => 1,
        ]);

        // ---- Partitions d'Arthur ----
        $sheetData = [
            ['Clair de Lune', 'C. Debussy', 'clair-de-lune', $piano, 66, 'Ré bémol majeur', 3, 'classical'],
            ['Gymnopédie n°1', 'E. Satie', 'gymnopedie-1', $piano, 72, 'Ré majeur', 4, 'classical'],
            ['Prélude en do majeur', 'J.-S. Bach', 'prelude-do-majeur', $piano, 80, 'Do majeur', 4, 'classical'],
            ['Lettre à Élise', 'L. van Beethoven', 'lettre-a-elise', $piano, 120, 'La mineur', 5, 'classical'],
            ['Romanza', 'Anonyme', 'romanza', $guitare, 90, 'Mi mineur', 3, 'classical'],
            ['Étude rythmique n°3', 'Exercice', 'etude-rythmique', $guitare, 100, 'Sol majeur', 2, 'pop'],
        ];
        $sheets = [];
        foreach ($sheetData as [$name, $composer, $slug, $instrument, $bpm, $gamme, $level, $style]) {
            $sheets[$slug] = Sheet::create([
                'name' => $name,
                'composer' => $composer,
                'link' => "/images/demo/{$slug}.svg",
                'instrument_id' => $instrument,
                'user_id' => $arthur->id,
                'bpm' => $bpm,
                'gamme' => $gamme,
                'proficiency_level' => $level,
                'style' => $style,
            ]);
        }

        // Partitions de la professeure (pour vérifier qu'Arthur ne les voit pas dans son calendrier)
        Sheet::create([
            'name' => 'Canon en ré', 'composer' => 'J. Pachelbel', 'link' => '/images/demo/canon-pachelbel.svg',
            'instrument_id' => $violon, 'user_id' => $claire->id, 'bpm' => 60, 'gamme' => 'Ré majeur',
            'proficiency_level' => 3, 'style' => 'classical',
        ]);
        Sheet::create([
            'name' => 'Nocturne op. 9 n°2', 'composer' => 'F. Chopin', 'link' => '/images/demo/nocturne-op9.svg',
            'instrument_id' => $piano, 'user_id' => $claire->id, 'bpm' => 70, 'gamme' => 'Mi bémol majeur',
            'proficiency_level' => 5, 'style' => 'classical',
        ]);

        // ---- Entraînements d'Arthur : passés (historique) et à venir (calendrier, dashboard) ----
        $trainings = [
            // passés
            ['Déchiffrage Clair de Lune', '2026-11-16 18:00', 45, $piano, 'clair-de-lune'],
            ['Gammes et arpèges', '2026-11-20 19:00', 30, $piano, null],
            ['Romanza — main droite', '2026-11-24 18:30', 40, $guitare, 'romanza'],
            ['Clair de Lune — mesures 1 à 14', '2026-11-28 17:00', 60, $piano, 'clair-de-lune'],
            ['Travail du rythme', '2026-12-02 18:00', 30, $guitare, 'etude-rythmique'],
            ['Gymnopédie — mise en place', '2026-12-06 10:00', 45, $piano, 'gymnopedie-1'],
            ['Prélude de Bach — lent', '2026-12-10 18:30', 50, $piano, 'prelude-do-majeur'],
            ['Romanza — enchaînement', '2026-12-14 19:00', 40, $guitare, 'romanza'],
            ['Clair de Lune — nuances', '2026-12-19 17:30', 60, $piano, 'clair-de-lune'],
            ['Gammes et arpèges', '2026-12-23 11:00', 30, $piano, null],
            ['Lettre à Élise — découverte', '2026-12-28 16:00', 45, $piano, 'lettre-a-elise'],
            ['Gymnopédie — pédale', '2027-01-02 18:00', 45, $piano, 'gymnopedie-1'],
            // à venir
            ['Clair de Lune — filage complet', '2027-01-06 18:00', 60, $piano, 'clair-de-lune'],
            ['Romanza — tempo 90', '2027-01-08 18:30', 40, $guitare, 'romanza'],
            ['Cours avec Claire', '2027-01-09 10:00', 60, $piano, 'prelude-do-majeur'],
            ['Lettre à Élise — main gauche', '2027-01-12 18:00', 45, $piano, 'lettre-a-elise'],
            ['Travail du rythme', '2027-01-14 19:00', 30, $guitare, 'etude-rythmique'],
            ['Gymnopédie — enregistrement', '2027-01-17 15:00', 60, $piano, 'gymnopedie-1'],
            ['Répétition audition', '2027-01-23 14:00', 90, $piano, 'clair-de-lune'],
        ];
        foreach ($trainings as [$name, $start, $minutes, $instrument, $slug]) {
            $startAt = Carbon::parse($start, 'Europe/Paris')->utc();
            Training::create([
                'name' => $name,
                'date_training' => $startAt,
                'end_training' => $startAt->copy()->addMinutes($minutes),
                'duration' => $minutes,
                'instrument_id' => $instrument,
                'sheet_id' => $slug ? $sheets[$slug]->id : null,
                'user_id' => $arthur->id,
            ]);
        }

        // ---- Messagerie ----
        $this->conversation([$arthur, $claire, $leo, $sarah], [
            [$claire, '2026-12-01 18:02', 'Bonjour à tous ! J’ai ajouté le Prélude de Bach pour le cours de samedi.'],
            [$leo, '2026-12-01 18:15', 'Merci ! On le travaille à quel tempo ?'],
            [$claire, '2026-12-01 18:20', 'Commencez lentement, 60 à la noire, puis montez progressivement jusqu’à 80.'],
            [$sarah, '2026-12-02 09:41', 'Je bloque sur les mesures 12 à 14, c’est normal ?'],
            [$arthur, '2026-12-02 12:30', 'Pareil pour moi, j’ai isolé la main gauche et ça va mieux.'],
            [$claire, '2026-12-02 13:05', 'Bonne idée Arthur. On reprendra ce passage ensemble samedi.'],
            [$claire, '2026-12-15 17:45', 'Rappel : l’audition aura lieu fin janvier, pensez à planifier vos répétitions dans le calendrier.'],
            [$leo, '2026-12-15 18:10', 'C’est noté, merci !'],
        ]);

        $this->conversation([$arthur, $claire], [
            [$arthur, '2026-12-10 20:12', 'Bonsoir Claire, j’ai une question sur les nuances de Clair de Lune.'],
            [$claire, '2026-12-10 20:40', 'Bien sûr, dis-moi.'],
            [$arthur, '2026-12-10 20:44', 'Au début, le pianissimo est très difficile à tenir sans perdre le son.'],
            [$claire, '2026-12-11 08:15', 'Garde les doigts près des touches et utilise un peu de pédale douce. On le travaille au prochain cours.'],
            [$arthur, '2026-12-11 08:20', 'Merci, je l’ai ajouté à mon entraînement du 19 !'],
        ]);

        $this->conversation([$arthur, $erwann], [
            [$erwann, '2026-12-05 14:00', 'Salut Arthur, tu viens à la jam session de janvier ?'],
            [$arthur, '2026-12-05 14:22', 'Oui, je prépare la Romanza à la guitare.'],
            [$erwann, '2026-12-05 14:25', 'Top, j’apporte le didgeridoo 😄'],
        ]);
    }

    /**
     * Crée une conversation entre plusieurs utilisateurs avec ses messages horodatés.
     */
    private function conversation(array $users, array $messages): void
    {
        $first = Carbon::parse($messages[0][1], 'Europe/Paris')->utc();
        $last = Carbon::parse(end($messages)[1], 'Europe/Paris')->utc();

        $conversation = Conversation::create();
        DB::table('conversations')->where('id', $conversation->id)
            ->update(['created_at' => $first, 'updated_at' => $last]);

        $conversation->users()->attach(collect($users)->pluck('id'));

        foreach ($messages as [$author, $date, $content]) {
            DB::table('messages')->insert([
                'conversation_id' => $conversation->id,
                'user_id' => $author->id,
                'content' => $content,
                'created_at' => Carbon::parse($date, 'Europe/Paris')->utc(),
                'updated_at' => Carbon::parse($date, 'Europe/Paris')->utc(),
            ]);
        }
    }
}

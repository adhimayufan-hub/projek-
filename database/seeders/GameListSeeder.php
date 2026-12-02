<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\KategoriGame;

class GameListSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Kategori Game terlebih dahulu
        $kategoriList = ['Family', 'Strategy', 'Party', 'Abstract', 'Children\'s', 'Thematic', 'Wargames'];
        foreach ($kategoriList as $kat) {
            KategoriGame::firstOrCreate(['nama' => $kat]);
        }

        // 2. Ambil ID Kategori untuk mapping
        $kategoriIds = KategoriGame::pluck('id', 'nama')->toArray();

        // 3. Data Game dari CSV (Sudah dikonversi ke Array PHP)
        $games = [
            ['nama' => '6 Nimmt!', 'age' => '8+', 'difficulty' => 'Easy', 'type' => 'Family', 'min' => 2, 'max' => 10, 'durasi' => 15, 'kategori' => 'Family'],
            ['nama' => 'A Carnivore Did It', 'age' => '8+', 'difficulty' => 'Medium', 'type' => '', 'min' => 1, 'max' => 4, 'durasi' => 20, 'kategori' => 'Strategy'],
            ['nama' => 'Avalon', 'age' => '13+', 'difficulty' => 'Hard', 'type' => 'Party', 'min' => 5, 'max' => 10, 'durasi' => 30, 'kategori' => 'Party'],
            ['nama' => 'Azul', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Abstract', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Abstract'],
            ['nama' => 'Balconia', 'age' => '10+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 2, 'durasi' => 20, 'kategori' => 'Abstract'],
            ['nama' => 'Beaver Building Fun', 'age' => '6+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 0, 'kategori' => 'Children\'s'],
            ['nama' => 'Belratti', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 3, 'max' => 7, 'durasi' => 25, 'kategori' => 'Party'],
            ['nama' => 'Betrayal at House on the Hill', 'age' => '12+', 'difficulty' => 'Veteran', 'type' => 'Thematic', 'min' => 3, 'max' => 6, 'durasi' => 60, 'kategori' => 'Thematic'],
            ['nama' => 'Bomb Busters', 'age' => '10+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 2, 'max' => 5, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Cabo 2nd Edition (2019)', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Family'],
            ['nama' => 'Captain Flip', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 5, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Cascadia', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Abstract', 'min' => 1, 'max' => 4, 'durasi' => 45, 'kategori' => 'Abstract'],
            ['nama' => 'Cash N\' Guns', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 4, 'max' => 8, 'durasi' => 30, 'kategori' => 'Party'],
            ['nama' => 'Catan', 'age' => '10+', 'difficulty' => 'Hard', 'type' => 'Strategy', 'min' => 3, 'max' => 4, 'durasi' => 120, 'kategori' => 'Strategy'],
            ['nama' => 'Catch Sketch', 'age' => '10+', 'difficulty' => 'Easy', 'type' => '', 'min' => 3, 'max' => 6, 'durasi' => 20, 'kategori' => 'Party'],
            ['nama' => 'Catch The Moon', 'age' => '6+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 1, 'max' => 6, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Cavern Cave', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Strategy', 'min' => 1, 'max' => 2, 'durasi' => 40, 'kategori' => 'Strategy'],
            ['nama' => 'Celestia', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 6, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Chess', 'age' => '-', 'difficulty' => '-', 'type' => 'Abstract', 'min' => 2, 'max' => 2, 'durasi' => 60, 'kategori' => 'Abstract'],
            ['nama' => 'Chinatown', 'age' => '12+', 'difficulty' => 'Hard', 'type' => 'Strategy', 'min' => 3, 'max' => 5, 'durasi' => 60, 'kategori' => 'Strategy'],
            ['nama' => 'Citadels', 'age' => '10+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 2, 'max' => 8, 'durasi' => 60, 'kategori' => 'Family'],
            ['nama' => 'Cockroach Poker', 'age' => '8+', 'difficulty' => 'Easy', 'type' => 'Party', 'min' => 2, 'max' => 6, 'durasi' => 20, 'kategori' => 'Party'],
            ['nama' => 'Coconuts', 'age' => '6+', 'difficulty' => 'Easy', 'type' => 'Children\'s', 'min' => 2, 'max' => 4, 'durasi' => 20, 'kategori' => 'Children\'s'],
            ['nama' => 'Codenames', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 8, 'durasi' => 15, 'kategori' => 'Party'],
            ['nama' => 'Codenames : Pictures', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 8, 'durasi' => 15, 'kategori' => 'Party'],
            ['nama' => 'Comet', 'age' => '12+', 'difficulty' => 'Hard', 'type' => 'Strategy', 'min' => 2, 'max' => 4, 'durasi' => 75, 'kategori' => 'Strategy'],
            ['nama' => 'Connect 4', 'age' => '6+', 'difficulty' => 'Easy', 'type' => 'Abstract', 'min' => 2, 'max' => 2, 'durasi' => 10, 'kategori' => 'Abstract'],
            ['nama' => 'Cookie Box', 'age' => '6+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Coup', 'age' => '13+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 6, 'durasi' => 15, 'kategori' => 'Party'],
            ['nama' => 'Difference', 'age' => '6+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 6, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Dixit', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 3, 'max' => 8, 'durasi' => 30, 'kategori' => 'Party'],
            ['nama' => 'Dixit Oddysey Edition', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 3, 'max' => 12, 'durasi' => 30, 'kategori' => 'Party'],
            ['nama' => 'Dr. Microbe', 'age' => '8+', 'difficulty' => 'Easy', 'type' => 'Children\'s', 'min' => 2, 'max' => 4, 'durasi' => 15, 'kategori' => 'Children\'s'],
            ['nama' => 'Geistes Blitz', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 8, 'durasi' => 20, 'kategori' => 'Party'],
            ['nama' => 'Get Packing', 'age' => '6+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 15, 'kategori' => 'Family'],
            ['nama' => 'Hellapagos', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 3, 'max' => 12, 'durasi' => 20, 'kategori' => 'Party'],
            ['nama' => 'Jinx-O', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 3, 'max' => 7, 'durasi' => 45, 'kategori' => 'Party'],
            ['nama' => 'King of Monster Island', 'age' => '-', 'difficulty' => '-', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Strategy'],
            ['nama' => 'King of New York', 'age' => '10+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 2, 'max' => 6, 'durasi' => 40, 'kategori' => 'Family'],
            ['nama' => 'King of Tokyo Black Edition', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 6, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Kingdomino', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 25, 'kategori' => 'Family'],
            ['nama' => 'Kyoto No Neko', 'age' => '-', 'difficulty' => '-', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 20, 'kategori' => 'Party'],
            ['nama' => 'Landmarks', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 10, 'durasi' => 25, 'kategori' => 'Party'],
            ['nama' => 'Little Soldier', 'age' => '8+', 'difficulty' => 'Hard', 'type' => 'Wargames', 'min' => 2, 'max' => 6, 'durasi' => 120, 'kategori' => 'Wargames'],
            ['nama' => 'Loopin Louie', 'age' => '4+', 'difficulty' => 'Easy', 'type' => 'Children\'s', 'min' => 2, 'max' => 4, 'durasi' => 10, 'kategori' => 'Children\'s'],
            ['nama' => 'The Lord of the Rings: The Fellowship of the Ring - Trick Taking Game', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 1, 'max' => 4, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Love Letter', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 3, 'max' => 6, 'durasi' => 20, 'kategori' => 'Party'],
            ['nama' => 'Magical Athlete', 'age' => '6+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 6, 'durasi' => 30, 'kategori' => 'Party'],
            ['nama' => 'Mandala', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 2, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Marrakech', 'age' => '6+', 'difficulty' => 'Easy', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Mascarade', 'age' => '10+', 'difficulty' => 'Hard', 'type' => 'Party', 'min' => 2, 'max' => 13, 'durasi' => 30, 'kategori' => 'Party'],
            ['nama' => 'Monopoly Chinese New Year Edition', 'age' => '8+', 'difficulty' => 'Hard', 'type' => '', 'min' => 2, 'max' => 6, 'durasi' => 60, 'kategori' => 'Family'],
            ['nama' => 'Monopoly Deal', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 5, 'durasi' => 15, 'kategori' => 'Family'],
            ['nama' => 'Moon River', 'age' => '8+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Family'],
            ['nama' => 'Mr. Wolf', 'age' => '4+', 'difficulty' => 'Easy', 'type' => 'Children\'s', 'min' => 1, 'max' => 4, 'durasi' => 10, 'kategori' => 'Children\'s'],
            ['nama' => 'Mysterium', 'age' => '10+', 'difficulty' => 'Veteran', 'type' => 'Thematic', 'min' => 2, 'max' => 7, 'durasi' => 42, 'kategori' => 'Thematic'],
            ['nama' => 'Parks Memories', 'age' => '6+', 'difficulty' => 'Hard', 'type' => '', 'min' => 2, 'max' => 8, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Perspective', 'age' => '12+', 'difficulty' => 'Veteran', 'type' => 'Thematic', 'min' => 2, 'max' => 6, 'durasi' => 90, 'kategori' => 'Thematic'],
            ['nama' => 'Perspective Blue Edition', 'age' => '12+', 'difficulty' => 'Veteran', 'type' => '', 'min' => 2, 'max' => 6, 'durasi' => 80, 'kategori' => 'Thematic'],
            ['nama' => 'Pictionary Skecth Squad!', 'age' => '13+', 'difficulty' => 'Medium', 'type' => '', 'min' => 2, 'max' => 6, 'durasi' => 60, 'kategori' => 'Party'],
            ['nama' => 'Planet', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Family'],
            ['nama' => 'Potion Explotion', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Family'],
            ['nama' => 'Power Grid', 'age' => '12+', 'difficulty' => 'Hard', 'type' => 'Strategy', 'min' => 2, 'max' => 6, 'durasi' => 60, 'kategori' => 'Strategy'],
            ['nama' => 'Project L', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 1, 'max' => 4, 'durasi' => 40, 'kategori' => 'Family'],
            ['nama' => 'Queen Domino', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 25, 'kategori' => 'Family'],
            ['nama' => 'Quorum', 'age' => '14+', 'difficulty' => 'Medium', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 45, 'kategori' => 'Strategy'],
            ['nama' => 'Quoridor Pac Man Edition', 'age' => '8+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 5, 'durasi' => 15, 'kategori' => 'Abstract'],
            ['nama' => 'Raptor', 'age' => '9+', 'difficulty' => 'Medium', 'type' => 'Strategy', 'min' => 2, 'max' => 2, 'durasi' => 30, 'kategori' => 'Strategy'],
            ['nama' => 'River Dragon', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 6, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Saboteur 2', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Party', 'min' => 2, 'max' => 12, 'durasi' => 45, 'kategori' => 'Party'],
            ['nama' => 'Sail', 'age' => '11+', 'difficulty' => 'Medium', 'type' => 'Strategy', 'min' => 2, 'max' => 2, 'durasi' => 20, 'kategori' => 'Strategy'],
            ['nama' => 'Satay Express', 'age' => '6+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Scarabya', 'age' => '8+', 'difficulty' => 'Easy', 'type' => 'Family', 'min' => 1, 'max' => 4, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Scout', 'age' => '9+', 'difficulty' => 'Easy', 'type' => 'Family', 'min' => 2, 'max' => 5, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Secret Hitler', 'age' => '13+', 'difficulty' => 'Hard', 'type' => 'Party', 'min' => 5, 'max' => 10, 'durasi' => 45, 'kategori' => 'Party'],
            ['nama' => 'Sequence', 'age' => '7+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 12, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Sheriff of Nottingham 2nd Edition', 'age' => '14+', 'difficulty' => 'Hard', 'type' => 'Party', 'min' => 3, 'max' => 6, 'durasi' => 60, 'kategori' => 'Party'],
            ['nama' => 'Sonar', 'age' => '-', 'difficulty' => '-', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 30, 'kategori' => 'Strategy'],
            ['nama' => 'Splendor', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Tales to Amaze', 'age' => '-', 'difficulty' => '-', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'That’s You!', 'age' => '10+', 'difficulty' => 'Medium', 'type' => '', 'min' => 4, 'max' => 8, 'durasi' => 45, 'kategori' => 'Party'],
            ['nama' => 'The Gang', 'age' => '12+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 3, 'max' => 6, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'The Hunger', 'age' => '12+', 'difficulty' => 'Veteran', 'type' => '', 'min' => 2, 'max' => 6, 'durasi' => 60, 'kategori' => 'Strategy'],
            ['nama' => 'Ticket to Ride Europe Edition', 'age' => '8+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 2, 'max' => 5, 'durasi' => 60, 'kategori' => 'Family'],
            ['nama' => 'Tocaido Duo', 'age' => '8+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 1, 'max' => 2, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Tokyo Highway', 'age' => '8+', 'difficulty' => 'Hard', 'type' => 'Family', 'min' => 2, 'max' => 4, 'durasi' => 30, 'kategori' => 'Family'],
            ['nama' => 'Tongues Out', 'age' => '4+', 'difficulty' => 'Easy', 'type' => '', 'min' => 2, 'max' => 4, 'durasi' => 20, 'kategori' => 'Children\'s'],
            ['nama' => 'Through The Desert', 'age' => '10+', 'difficulty' => 'Medium', 'type' => 'Strategy', 'min' => 2, 'max' => 5, 'durasi' => 45, 'kategori' => 'Strategy'],
            ['nama' => 'Tsuro : The Game of Path Anniversary Edition', 'age' => '8+', 'difficulty' => 'Medium', 'type' => 'Family', 'min' => 2, 'max' => 8, 'durasi' => 20, 'kategori' => 'Family'],
            ['nama' => 'Waveleght', 'age' => '14+', 'difficulty' => 'Easy', 'type' => 'Party', 'min' => 2, 'max' => 12, 'durasi' => 45, 'kategori' => 'Party'],
            ['nama' => 'Sekata', 'age' => '5+', 'difficulty' => 'Easy', 'type' => 'Party', 'min' => 2, 'max' => 10, 'durasi' => 15, 'kategori' => 'Party'],
        ];

        // 4. Masukkan ke Database
        foreach ($games as $g) {
            // Cari ID kategori berdasarkan nama kategori
            $kategoriId = $kategoriIds[$g['kategori']] ?? $kategoriIds['Family'];

            Game::create([
                'nama' => $g['nama'],
                'age' => $g['age'],
                'difficulty' => $g['difficulty'],
                'type' => $g['type'],
                'min_pemain' => $g['min'],
                'max_pemain' => $g['max'],
                'durasi_menit' => $g['durasi'],
                'kategori_game_id' => $kategoriId,
                'deskripsi' => 'Deskripsi untuk ' . $g['nama'] . ' akan segera hadir.',
                'foto' => null, // Biarkan kosong dulu
            ]);
        }
    }
}
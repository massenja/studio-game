<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'title' => 'Kriegsfront Tactics',
                'teknologi' => 'Unity, C#',
                'description' => 'Sebuah game strategi taktis berbasis giliran (turn-based mech tactics) yang menggabungkan elemen simulasi militer dengan gaya retro alternatif tahun 1970-an. Pemain bertindak sebagai komandan skuadron mecha yang harus mengelola pilot, memperbarui persenjataan, dan bertahan hidup di tengah konflik bersenjata daerah Asia Tenggara yang mencekam.',
                'image' => 'kriegsfronttactics.jpg',
                'release_year' => 2024,
                'platform' => 'PC (Steam)',
            ],
            [
                'title' => 'A Space for the Unbound',
                'teknologi' => 'Unity, Pixel Art',
                'description' => 'Game petualangan naratif emosional yang menceritakan perjalanan dua remaja SMA, Atma dan Raya, di pedesaan Indonesia era akhir tahun 90-an. Di balik visual pixel art-nya yang indah, game ini mengangkat tema kesehatan mental, kecemasan, dan kekuatan supernatural misterius yang mengancam keberadaan dunia mereka.',
                'image' => 'aspace.jpg',
                'release_year' => 2023,
                'platform' => 'PC, PlayStation 4, PlayStation 5, Xbox One, Nintendo Switch',
            ],
            [
                'title' => 'Necronator: Dead Wrong',
                'teknologi' => 'Unity, Card Strategy',
                'description' => 'Perpaduan unik antara game pertahanan menara (tower defense) dengan mekanisme
                penyusunan kartu (deck-building) yang dibalut atmosfer komedi segar. Pemain akan berperan sebagai 
                komandan mayat hidup pemula yang bertugas mengumpulkan monster, menyusun taktik kartu, dan menaklukkan kerajaan manusia yang sombong.',
                'image' => 'Necronator_banner.jpg',
                'release_year' => 2020,
                'platform' => 'PC (Steam)',
            ],
            [
                'title' => 'When the Past was Around',
                'teknologi' => 'Unity, Point & Click',
                'description' => 'Sebuah game teka-teki petualangan bisu tentang cinta, proses merelakan kenangan pahit, keikhlasan, serta suka duka di setiap tahap kehidupan manusia. Melalui ilustrasi indah coretan tangan tanpa dialog dan alunan musik biola yang menyentuh hati, pemain diajak menjelajahi ruangan penuh memori masa lalu.',
                'image' => 'when-thepast.jpg',
                'release_year' => 2020,
                'platform' => 'PC, PlayStation 4, Xbox One, Nintendo Switch, iOS, Android',
            ],
            [
                'title' => 'Coffee Talk',
                'teknologi' => 'Unity, Visual Novel',
                'description' => 'Game simulator menyeduh minuman hangat sambil mendengarkan keluh kesah dan kisah hidup para pelanggan di kota Seattle fantasi modern. Pemain akan berinteraksi dengan berbagai karakter unik mulai dari manusia, elf, orc, hingga alien, serta membantu menyelesaikan masalah emosional mereka lewat racikan kopi atau teh hangat.',
                'image' => 'coffeetalk.jpg',
                'release_year' => 2020,
                'platform' => 'PC, PlayStation 4, Xbox One, Nintendo Switch',
            ],
            [
                'title' => 'Infectonator 3: Apocalypse',
                'teknologi' => 'Unity, Fast-paced Strategy',
                'description' => 'Sebuah game simulasi strategi kasual berkecepatan tinggi di mana misi utama pemain adalah menghancurkan populasi manusia di seluruh bumi dengan menyebarkan virus zombie. Pemain dapat melakukan mutasi genetika pada zombie, membuka berbagai jenis pasukan mayat hidup baru, dan menaklukkan kota-kota besar secara taktis.',
                'image' => 'infectonator.jpg',
                'release_year' => 2018,
                'platform' => 'PC (Steam), iOS, Android',
            ],
            [
                'title' => 'Rage in Peace',
                'teknologi' => 'Unity, Side-scrolling Action',
                'description' => 'Game aksi petualangan side-scrolling bertempo cepat yang menceritakan tentang Timmy, seorang karyawan kantoran biasa yang memiliki keinginan unik untuk mati dengan tenang di rumahnya memakai baju tidur. Pemain harus melewati berbagai rintangan jebakan tak terduga dan menantang maut demi mewujudkan impian terakhir Timmy tersebut.',
                'image' => 'rage-in-space.jpg',
                'release_year' => 2018,
                'platform' => 'PC, Nintendo Switch',
            ],
            [
                'title' => 'Rising Hell',
                'teknologi' => 'Unity, Action Rogue-lite',
                'description' => 'Game aksi platformer vertikal rogue-lite dengan gaya visual pixel art gotik yang sangat dinamis dan menantang. Pemain harus bertarung menembus gerombolan iblis neraka yang haus darah untuk meloloskan diri, dipadukan dengan mekanisme pertempuran intens serta diiringi alunan musik heavy metal yang cadas.',
                'image' => 'rising-hell.jpg',
                'release_year' => 2021,
                'platform' => 'PC, PlayStation 4, Xbox One, Nintendo Switch',
            ],
            [
                'title' => 'She and the Light Bearer',
                'teknologi' => 'Unity, Fairytale Adventure',
                'description' => 'Sebuah perpaduan estetis antara buku cerita bergambar interaktif dengan petualangan teka-teki point-and-click. Mengikuti kisah perjalanan seekor kunang-kunang kecil yang berani menjelajahi jantung hutan kuno penuh misteri demi menemukan Ibu Bumi, sekaligus menyelamatkan ekosistem hutan dari ancaman kehancuran abadi.',
                'image' => 'she-and-the-light.jpg',
                'release_year' => 2019,
                'platform' => 'PC, Nintendo Switch, Android',
            ],
            [
                'title' => 'My Lovely Daughter',
                'teknologi' => 'Unity, Psychological Horror',
                'description' => 'Sebuah game simulator alkimia dengan tema horor psikologis kelam yang mengangkat kisah seorang ayah yang amnesia dan berusaha membangkitkan kembali jiwa anak perempuannya yang telah mati. Pemain harus bereksperimen menciptakan puluhan makhluk buatan (homunculi) lalu mengorbankan mereka demi mengumpulkan sisa jiwa sang anak.',
                'image' => 'my-lovely-daughter.jpg',
                'release_year' => 2018,
                'platform' => 'PC, PlayStation 4, Xbox One, Nintendo Switch',
            ],
        ];
        foreach ($games as $game) {
            Project::firstOrCreate(
                ['title' => $game['title']],
                $game,
            );
        }
    }
}

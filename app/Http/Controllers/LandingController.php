<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the PyQuest single-page landing page.
     */
    public function index(): View
    {
        $modules = [
            [
                'code' => 'MODUL 01',
                'count' => '5 Materi',
                'visual' => 'bars',
                'title' => 'Algoritma Sorting',
                'description' => 'Memahami cara mengurutkan data dari teknik dasar hingga metode pembagian yang efisien.',
                'tags' => ['Bubble Sort', 'Selection Sort', 'Insertion Sort', 'Merge Sort', 'Quick Sort'],
            ],
            [
                'code' => 'MODUL 02',
                'count' => '2 Materi',
                'visual' => 'search',
                'title' => 'Algoritma Searching',
                'description' => 'Mempelajari strategi pencarian data secara berurutan maupun pembagian ruang cari terurut.',
                'tags' => ['Linear Search', 'Binary Search'],
            ],
            [
                'code' => 'MODUL 03',
                'count' => '3 Materi',
                'visual' => 'tree',
                'title' => 'Graph & Tree',
                'description' => 'Mengenal struktur data hierarkis pohon biner serta teknik penelusuran simpul graf.',
                'tags' => ['BFS', 'DFS', 'Binary Tree'],
            ],
        ];

        $features = [
            [
                'image' => 'images/icon1.png',
                'title' => 'Materi Terstruktur',
                'description' => 'Penjelasan konsep algoritma berbahasa Indonesia yang ringkas, runtut, dan ramah untuk pemula.',
            ],
            [
                'image' => 'images/icon2.png',
                'title' => 'Visualisasi Dinamis',
                'description' => 'Amati perbandingan, pertukaran posisi, dan alur penelusuran data melalui animasi langkah demi langkah.',
            ],
            [
                'image' => 'images/icon3.png',
                'title' => 'Praktik Kode Python',
                'description' => 'Pelajari implementasi kode Python bersih dan lihat hasil eksekusi simulasi secara langsung.',
            ],
            [
                'image' => 'images/icon4.png',
                'title' => 'Game & Kuis Interaktif',
                'description' => 'Latih logika pemecahan masalah lewat tantangan game edukasi dan evaluasi pemahaman.',
            ],
        ];

        $learningSteps = [
            [
                'num' => '01',
                'badge' => 'PAHAMI KONSEP',
                'title' => 'Pahami Logika Sebelum Menghafal Kode',
                'description' => 'Setiap materi dimulai dari gambaran masalah dan cara kerja algoritma sebelum masuk ke sintaks Python.',
            ],
            [
                'num' => '02',
                'badge' => 'EKSPLORASI VISUAL',
                'title' => 'Amati Perubahan Data Secara Langsung',
                'description' => 'Lihat bagaimana elemen dibandingkan, ditukar, atau dicari secara bertahap agar alur berpikir lebih jelas.',
            ],
            [
                'num' => '03',
                'badge' => 'PRAKTIK & EVALUASI',
                'title' => 'Uji Pemahaman Lewat Kode & Game',
                'description' => 'Setelah memahami pola, selesaikan latihan kode Python dan tantangan game edukasi untuk memperkuat ingatan.',
            ],
        ];

        $teamMembers = [
            ['name' => 'Mohammad Fauzi Rahman'],
            ['name' => 'M.Rafly Rafiandy'],
            ['name' => 'Ahmad Shogie Pratama'],
            ['name' => 'Muhammad Yudi Fitriayadi'],
        ];

        return view('welcome', compact(
            'modules',
            'features',
            'learningSteps',
            'teamMembers'
        ));
    }
}

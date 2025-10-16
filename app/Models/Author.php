<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
    ['id' => 1, 'name' => 'Ahmad Fuadi', 'photo' => 'ahmad_fuadi.jpg', 'bio' => 'Penulis novel inspiratif, terkenal dengan trilogi Negeri 5 Menara.'],
    ['id' => 2, 'name' => 'Raditya Dika', 'photo' => 'raditya_dika.jpg', 'bio' => 'Dikenal sebagai penulis, komedian, dan sutradara. Karyanya sering bergenre komedi personal.'],
    ['id' => 3, 'name' => 'Ayu Utami', 'photo' => 'ayu_utami.jpg', 'bio' => 'Salah satu pelopor sastra wangi, dikenal lewat novel Saman yang kontroversial.'],
    ['id' => 4, 'name' => 'Tere Liye', 'photo' => 'tere_liye.jpg', 'bio' => 'Penulis produktif dengan puluhan novel bestseller di berbagai genre, dari roman hingga fantasi.'],
    ['id' => 5, 'name' => 'Pramoedya Ananta Toer', 'photo' => 'pramoedya.jpg', 'bio' => 'Sastrawan besar Indonesia dengan karya monumental seperti Tetralogi Buru.'],
    ['id' => 6, 'name' => 'Dee Lestari', 'photo' => 'dee_lestari.jpg', 'bio' => 'Penulis seri Supernova yang memadukan sains, filsafat, dan spiritualitas dalam fiksi.'],
    ['id' => 7, 'name' => 'Andrea Hirata', 'photo' => 'andrea_hirata.jpg', 'bio' => 'Terkenal dengan novel Laskar Pelangi yang fenomenal dan telah diadaptasi ke layar lebar.'],
    ['id' => 8, 'name' => 'Eka Kurniawan', 'photo' => 'eka_kurniawan.jpg', 'bio' => 'Penulis kontemporer yang karyanya telah diterjemahkan ke berbagai bahasa di dunia.']
];

public function getAuthor(){
        return $this->authors;
    }
}

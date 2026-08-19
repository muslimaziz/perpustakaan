<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            'Fiksi' => [
                ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005],
                ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980],
                ['Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Republika', 2004],
                ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009],
                ['Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009],
                ['Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006],
                ['Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', 2002],
                ['Pulang', 'Tere Liye', 'Republika', 2015],
                ['5 cm', 'Donny Dhirgantoro', 'Grasindo', 2005],
                ['Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Gramedia Pustaka Utama', 1982],
            ],

            'Sains' => [
                ['A Brief History of Time', 'Stephen Hawking', 'Bantam Books', 1988],
                ['Cosmos', 'Carl Sagan', 'Random House', 1980],
                ['The Selfish Gene', 'Richard Dawkins', 'Oxford University Press', 1976],
                ['Silent Spring', 'Rachel Carson', 'Houghton Mifflin', 1962],
                ['The Origin of Species', 'Charles Darwin', 'John Murray', 1990],
                ['Astrophysics for People in a Hurry', 'Neil deGrasse Tyson', 'W. W. Norton & Company', 2017],
                ['The Gene: An Intimate History', 'Siddhartha Mukherjee', 'Scribner', 2016],
                ['A Short History of Nearly Everything', 'Bill Bryson', 'Broadway Books', 2003],
                ['The Elegant Universe', 'Brian Greene', 'W. W. Norton & Company', 1999],
                ['The Double Helix', 'James D. Watson', 'Atheneum', 1968],
            ],

            'Sejarah' => [
                ['Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harper', 2011],
                ['Guns, Germs, and Steel', 'Jared Diamond', 'W. W. Norton & Company', 1997],
                ["A People's History of the United States", 'Howard Zinn', 'Harper & Row', 1980],
                ['The Rise and Fall of the Third Reich', 'William L. Shirer', 'Simon & Schuster', 1960],
                ['Sejarah Indonesia Modern 1200-2008', 'M.C. Ricklefs', 'Serambi', 2008],
                ['Di Bawah Bendera Revolusi', 'Soekarno', 'Panitya Penerbit', 1959],
                ['The Second World War', 'Antony Beevor', 'Weidenfeld & Nicolson', 2012],
                ['1421: The Year China Discovered the World', 'Gavin Menzies', 'Bantam', 2002],
                ['The Diary of a Young Girl', 'Anne Frank', 'Contact Publishing', 1947],
                ['Genghis Khan and the Making of the Modern World', 'Jack Weatherford', 'Crown', 2004],
            ],

            'Agama' => [
                ['Tafsir Al-Misbah', 'M. Quraish Shihab', 'Lentera Hati', 2000],
                ['Fiqih Sunnah', 'Sayyid Sabiq', 'Dar al-Fath', 1990],
                ['Ihya Ulumuddin (Terjemahan)', 'Imam Al-Ghazali', 'Republika Penerbit', 2011],
                ['Riyadhus Shalihin (Terjemahan)', 'Imam An-Nawawi', 'Pustaka Al-Kautsar', 1999],
                ['Sirah Nabawiyah', 'Syaikh Shafiyurrahman Al-Mubarakfuri', 'Darul Haq', 1997],
                ['Bulughul Maram (Terjemahan)', 'Ibnu Hajar Al-Asqalani', 'Pustaka Amani', 1995],
                ['The Case for Christ', 'Lee Strobel', 'Zondervan', 1998],
                ['Bhagavad Gita (Terjemahan)', 'Eknath Easwaran', 'Nilgiri Press', 1985],
                ['Tao Te Ching (Terjemahan)', 'Lao Tzu', 'Penerbit Buku Kompas', 2005],
                ['Fiqih Wanita', "Syaikh Kamil Muhammad 'Uwaidah", 'Pustaka Al-Kautsar', 1996],
            ],

            'Bisnis' => [
                ['Rich Dad Poor Dad', 'Robert Kiyosaki', 'Warner Books', 1997],
                ['Good to Great', 'Jim Collins', 'HarperBusiness', 2001],
                ['The Lean Startup', 'Eric Ries', 'Crown Business', 2011],
                ['Think and Grow Rich', 'Napoleon Hill', 'The Ralston Society', 1937],
                ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 1989],
                ['Zero to One', 'Peter Thiel', 'Crown Business', 2014],
                ["The Innovator's Dilemma", 'Clayton M. Christensen', 'Harvard Business Review Press', 1997],
                ['Blue Ocean Strategy', 'W. Chan Kim & Renée Mauborgne', 'Harvard Business School Press', 2005],
                ['Start with Why', 'Simon Sinek', 'Portfolio', 2009],
                ['The Intelligent Investor', 'Benjamin Graham', 'Harper & Brothers', 1949],
            ],

            'Programming' => [
                ['Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008],
                ['The Pragmatic Programmer', 'Andrew Hunt & David Thomas', 'Addison-Wesley', 1999],
                ['Introduction to Algorithms', 'Thomas H. Cormen dkk', 'MIT Press', 1990],
                ['Design Patterns', 'Erich Gamma dkk', 'Addison-Wesley', 1994],
                ['Code Complete', 'Steve McConnell', 'Microsoft Press', 1993],
                ['Eloquent JavaScript', 'Marijn Haverbeke', 'No Starch Press', 2011],
                ["You Don't Know JS", 'Kyle Simpson', "O'Reilly Media", 2014],
                ['Cracking the Coding Interview', 'Gayle Laakmann McDowell', 'CareerCup', 2008],
                ['Refactoring', 'Martin Fowler', 'Addison-Wesley', 1999],
                ['Structure and Interpretation of Computer Programs', 'Abelson & Sussman', 'MIT Press', 1985],
            ],

            'Database' => [
                ['Database System Concepts', 'Abraham Silberschatz dkk', 'McGraw-Hill', 1997],
                ['SQL Performance Explained', 'Markus Winand', 'Self-published', 2012],
                ['Fundamentals of Database Systems', 'Elmasri & Navathe', 'Addison-Wesley', 1989],
                ['Learning SQL', 'Alan Beaulieu', "O'Reilly Media", 2005],
                ['NoSQL Distilled', 'Sadalage & Fowler', 'Addison-Wesley', 2012],
                ['MySQL Cookbook', 'Paul DuBois', "O'Reilly Media", 2002],
                ['Database Design for Mere Mortals', 'Michael J. Hernandez', 'Addison-Wesley', 1997],
                ['High Performance MySQL', 'Baron Schwartz dkk', "O'Reilly Media", 2004],
                ['Seven Databases in Seven Weeks', 'Redmond & Wilson', 'Pragmatic Bookshelf', 2012],
                ['PostgreSQL: Up and Running', 'Obe & Hsu', "O'Reilly Media", 2012],
            ],

            'Jaringan' => [
                ['Computer Networking: A Top-Down Approach', 'Kurose & Ross', 'Pearson', 1999],
                ['TCP/IP Illustrated', 'W. Richard Stevens', 'Addison-Wesley', 1994],
                ['Computer Networks', 'Andrew S. Tanenbaum', 'Prentice Hall', 1981],
                ['Network Warrior', 'Gary A. Donahue', "O'Reilly Media", 2007],
                ['CCNA Routing and Switching Study Guide', 'Todd Lammle', 'Sybex', 2016],
                ['Networking All-in-One For Dummies', 'Doug Lowe', 'For Dummies', 2004],
                ['Practical Packet Analysis', 'Chris Sanders', 'No Starch Press', 2007],
                ['The Practice of Network Security Monitoring', 'Richard Bejtlich', 'No Starch Press', 2013],
                ['Cisco Networking All-in-One For Dummies', 'Edward Tetz', 'For Dummies', 2011],
                ['Data Communications and Networking', 'Behrouz A. Forouzan', 'McGraw-Hill', 1998],
            ],

            'Kecerdasan Buatan' => [
                ['Artificial Intelligence: A Modern Approach', 'Russell & Norvig', 'Prentice Hall', 1995],
                ['Deep Learning', 'Goodfellow, Bengio & Courville', 'MIT Press', 2016],
                ['Pattern Recognition and Machine Learning', 'Christopher M. Bishop', 'Springer', 2006],
                ['Hands-On Machine Learning with Scikit-Learn, Keras & TensorFlow', 'Aurélien Géron', "O'Reilly Media", 2017],
                ['Superintelligence', 'Nick Bostrom', 'Oxford University Press', 2014],
                ['Life 3.0', 'Max Tegmark', 'Knopf', 2017],
                ['The Hundred-Page Machine Learning Book', 'Andriy Burkov', 'Self-published', 2019],
                ['Machine Learning: A Probabilistic Perspective', 'Kevin P. Murphy', 'MIT Press', 2012],
                ['Reinforcement Learning: An Introduction', 'Sutton & Barto', 'MIT Press', 1998],
                ['AI Superpowers', 'Kai-Fu Lee', 'Houghton Mifflin Harcourt', 2018],
            ],

            'Komik' => [
                ['Watchmen', 'Alan Moore & Dave Gibbons', 'DC Comics', 1987],
                ['Maus', 'Art Spiegelman', 'Pantheon Books', 1991],
                ['The Adventures of Tintin: The Blue Lotus', 'Hergé', 'Casterman', 1936],
                ['One Piece Vol. 1', 'Eiichiro Oda', 'Shueisha', 1997],
                ['Naruto Vol. 1', 'Masashi Kishimoto', 'Shueisha', 1999],
                ['Death Note Vol. 1', 'Ohba & Obata', 'Shueisha', 2003],
                ['Batman: The Killing Joke', 'Alan Moore & Brian Bolland', 'DC Comics', 1988],
                ['Si Buta dari Gua Hantu', 'Ganes TH', 'Penerbit Melodie', 1967],
                ['Gundala Putra Petir', 'Hasmi', 'Penerbit Fantasy', 1969],
                ['V for Vendetta', 'Alan Moore & David Lloyd', 'DC Comics', 1988],
            ],

        ];

        foreach ($data as $namaKategori => $daftarBuku) {

            $category = Category::firstOrCreate(['nama_kategori' => $namaKategori]);

            foreach ($daftarBuku as [$judul, $penulis, $penerbit, $tahun]) {
                Buku::create([
                    'judul' => $judul,
                    'penulis' => $penulis,
                    'penerbit' => $penerbit,
                    'tahun_terbit' => $tahun,
                    'category_id' => $category->id,
                    'stok' => rand(2, 15),
                ]);
            }
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            [
                'name'      => 'Administrator',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        // Staff user
        User::firstOrCreate(
            ['email' => 'staff@perpustakaan.com'],
            [
                'name'      => 'Staff Perpustakaan',
                'password'  => Hash::make('password'),
                'role'      => 'staff',
                'is_active' => true,
            ]
        );

        // Books
        $books = [
            ['title' => 'Laskar Pelangi',           'author' => 'Andrea Hirata',       'isbn' => '978-979-1227-00-1', 'publisher' => 'Bentang Pustaka',    'published_year' => 2005, 'category' => 'Fiksi',       'stock' => 5, 'description' => 'Novel tentang semangat anak-anak Belitung dalam mengejar mimpi.'],
            ['title' => 'Bumi Manusia',              'author' => 'Pramoedya Ananta Toer','isbn' => '978-979-407-481-1','publisher' => 'Lentera Dipantara',  'published_year' => 1980, 'category' => 'Fiksi',       'stock' => 3, 'description' => 'Kisah Minke di era kolonial Belanda.'],
            ['title' => 'Sapiens',                   'author' => 'Yuval Noah Harari',   'isbn' => '978-0-06-231609-7', 'publisher' => 'Harper',             'published_year' => 2011, 'category' => 'Non-Fiksi',   'stock' => 4, 'description' => 'Sejarah singkat umat manusia.'],
            ['title' => 'Atomic Habits',             'author' => 'James Clear',         'isbn' => '978-0-7352-1129-2', 'publisher' => 'Avery',              'published_year' => 2018, 'category' => 'Non-Fiksi',   'stock' => 6, 'description' => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk.'],
            ['title' => 'Clean Code',                'author' => 'Robert C. Martin',    'isbn' => '978-0-13-235088-4', 'publisher' => 'Prentice Hall',      'published_year' => 2008, 'category' => 'Teknologi',   'stock' => 3, 'description' => 'Panduan menulis kode yang bersih dan mudah dipelihara.'],
            ['title' => 'Sejarah Indonesia Modern',  'author' => 'M.C. Ricklefs',       'isbn' => '978-979-672-430-5', 'publisher' => 'Serambi',            'published_year' => 2008, 'category' => 'Sejarah',     'stock' => 2, 'description' => 'Sejarah Indonesia dari abad ke-16 hingga modern.'],
            ['title' => 'Filosofi Teras',            'author' => 'Henry Manampiring',   'isbn' => '978-602-03-9105-3', 'publisher' => 'Kompas',             'published_year' => 2018, 'category' => 'Non-Fiksi',   'stock' => 4, 'description' => 'Filsafat Stoa untuk menghadapi tantangan hidup modern.'],
            ['title' => 'Harry Potter dan Batu Bertuah','author' => 'J.K. Rowling',     'isbn' => '978-979-22-3015-4', 'publisher' => 'Gramedia',           'published_year' => 1997, 'category' => 'Fiksi',       'stock' => 5, 'description' => 'Petualangan Harry Potter di Hogwarts.'],
            ['title' => 'Matematika Diskrit',        'author' => 'Kenneth Rosen',       'isbn' => '978-0-07-338309-5', 'publisher' => 'McGraw-Hill',        'published_year' => 2012, 'category' => 'Pendidikan',  'stock' => 3, 'description' => 'Buku teks matematika diskrit untuk ilmu komputer.'],
            ['title' => 'Negeri 5 Menara',           'author' => 'Ahmad Fuadi',         'isbn' => '978-979-22-5861-5', 'publisher' => 'Gramedia',           'published_year' => 2009, 'category' => 'Fiksi',       'stock' => 4, 'description' => 'Kisah inspiratif santri di pesantren.'],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(['isbn' => $book['isbn']], $book);
        }

        // Members
        $members = [
            ['member_code' => 'MBR-2024-0001', 'name' => 'Budi Santoso',    'email' => 'budi@email.com',    'phone' => '081234567890', 'joined_at' => '2024-01-15', 'status' => 'active'],
            ['member_code' => 'MBR-2024-0002', 'name' => 'Siti Rahayu',     'email' => 'siti@email.com',    'phone' => '082345678901', 'joined_at' => '2024-02-20', 'status' => 'active'],
            ['member_code' => 'MBR-2024-0003', 'name' => 'Ahmad Fauzi',     'email' => 'ahmad@email.com',   'phone' => '083456789012', 'joined_at' => '2024-03-10', 'status' => 'active'],
            ['member_code' => 'MBR-2024-0004', 'name' => 'Dewi Lestari',    'email' => 'dewi@email.com',    'phone' => '084567890123', 'joined_at' => '2024-04-05', 'status' => 'active'],
            ['member_code' => 'MBR-2024-0005', 'name' => 'Rizky Pratama',   'email' => 'rizky@email.com',   'phone' => '085678901234', 'joined_at' => '2024-05-12', 'status' => 'active'],
            ['member_code' => 'MBR-2024-0006', 'name' => 'Nurul Hidayah',   'email' => 'nurul@email.com',   'phone' => '086789012345', 'joined_at' => '2024-06-18', 'status' => 'inactive'],
        ];

        foreach ($members as $memberData) {
            $member = Member::firstOrCreate(['email' => $memberData['email']], $memberData);

            // Buat akun login untuk member jika belum ada
            if (!$member->user_id) {
                $user = User::firstOrCreate(
                    ['email' => $memberData['email']],
                    [
                        'name'      => $memberData['name'],
                        'password'  => Hash::make('password'),
                        'role'      => 'member',
                        'is_active' => true,
                    ]
                );
                $member->update(['user_id' => $user->id]);
            }
        }

        // Sample loans
        $book1   = Book::where('isbn', '978-979-1227-00-1')->first();
        $book2   = Book::where('isbn', '978-0-06-231609-7')->first();
        $book3   = Book::where('isbn', '978-0-7352-1129-2')->first();
        $member1 = Member::where('email', 'budi@email.com')->first();
        $member2 = Member::where('email', 'siti@email.com')->first();
        $member3 = Member::where('email', 'ahmad@email.com')->first();

        if ($book1 && $member1 && !Loan::where('loan_code', 'LNS-20240101-001')->exists()) {
            Loan::create([
                'loan_code'   => 'LNS-20240101-001',
                'book_id'     => $book1->id,
                'member_id'   => $member1->id,
                'loan_date'   => Carbon::now()->subDays(20),
                'due_date'    => Carbon::now()->subDays(13),
                'return_date' => Carbon::now()->subDays(10),
                'status'      => 'returned',
                'fine'        => 3000,
            ]);
        }

        if ($book2 && $member2 && !Loan::where('loan_code', 'LNS-20240102-001')->exists()) {
            Loan::create([
                'loan_code' => 'LNS-20240102-001',
                'book_id'   => $book2->id,
                'member_id' => $member2->id,
                'loan_date' => Carbon::now()->subDays(5),
                'due_date'  => Carbon::now()->addDays(2),
                'status'    => 'borrowed',
                'fine'      => 0,
            ]);
        }

        if ($book3 && $member3 && !Loan::where('loan_code', 'LNS-20240103-001')->exists()) {
            Loan::create([
                'loan_code' => 'LNS-20240103-001',
                'book_id'   => $book3->id,
                'member_id' => $member3->id,
                'loan_date' => Carbon::now()->subDays(15),
                'due_date'  => Carbon::now()->subDays(8),
                'status'    => 'overdue',
                'fine'      => 0,
            ]);
        }
    }
}
